<?php

namespace App\Http\Controllers;

use App\Jobs\SendCertificateEmailBatch;
use App\Models\CertificateNumberSequence;
use App\Services\CertificatePdfGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;
use ZipArchive;

class CertificateExportController extends Controller
{
    public function pdf(
        Request $request,
        CertificatePdfGenerator $generator
    ): StreamedResponse {
        $export = $this->exportData($request);

        $startNumber = (int) $export['numberSettings']['start_number'];
        $recipientCount = count($export['recipients']);

        $maximumNumber = 4294967295;

        abort_unless(
            $startNumber + $recipientCount - 1 <= $maximumNumber,
            422,
            __('The certificate number range exceeds the allowed limit.'),
        );

        $content = $generator->generateAll(
            $export['template'],
            $export['recipients'],
            $export['editSettings'],
            $export['certificateNumbers'],
        );

        $this->recordNumberUsage(
            $export['numberSettings'],
            $recipientCount,
        );

        return response()->streamDownload(
            static function () use ($content): void {
                echo $content;
            },
            'certificates.pdf',
            [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'private, no-store',
            ],
        );
    }

    public function zip(Request $request, CertificatePdfGenerator $generator): BinaryFileResponse
    {
        $export = $this->exportData($request);
        $archivePath = tempnam(sys_get_temp_dir(), 'procert-export-');

        if ($archivePath === false) {
            throw new RuntimeException(__('Unable to create the certificate archive.'));
        }

        $archive = null;

        try {
            $archive = new ZipArchive;
            $result = $archive->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

            if ($result !== true) {
                throw new RuntimeException(
                    __('Unable to open the certificate archive.')
                );
            }

            $usedDirectoryNames = [];

            foreach ($export['recipients'] as $index => $recipient) {
                $content = $generator->generateOne(
                    $export['template'],
                    $recipient,
                    $index,
                    $export['editSettings'],
                    $export['certificateNumbers'][$index],
                );
                $recipientName = preg_replace(
                    '/[\/\\\\:*?"<>|\x00-\x1F]/u',
                    '-',
                    $recipient['name'],
                );
                $directoryName = trim(mb_substr($recipientName ?? '', 0, 80), ' .-_');
                $directoryName = $directoryName !== '' ? $directoryName : 'Recipient';
                $directoryKey = $directoryName;
                $suffix = 2;

                while (isset($usedDirectoryNames[mb_strtolower($directoryKey)])) {
                    $directoryKey = $directoryName.' ('.$suffix.')';
                    $suffix++;
                }

                $usedDirectoryNames[mb_strtolower($directoryKey)] = true;

                if (! $archive->addEmptyDir($directoryKey) || ! $archive->addFromString($directoryKey.'/certificate.pdf', $content)) {
                    throw new RuntimeException(
                        __('Unable to add a certificate to the archive.')
                    );
                }
            }

            if (! $archive->close()) {
                throw new RuntimeException(
                    __('Unable to save the certificate archive.')
                );
            }

            $this->recordNumberUsage(
                $export['numberSettings'],
                count($export['recipients']),
            );
        } catch (Throwable $exception) {
            if ($archive instanceof ZipArchive) {
                $archive->close();
            }

            if (is_file($archivePath)) {
                unlink($archivePath);
            }

            throw $exception;
        }

        return response()
            ->download($archivePath, 'certificates.zip', ['Cache-Control' => 'private, no-store'])
            ->deleteFileAfterSend(true);
    }

    // =====================================================
    // QUEUE SELECTED RECIPIENT CERTIFICATES BY EMAIL
    // =====================================================
    public function email(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'recipientIndices' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'recipientIndices.*' => [
                'required',
                'integer',
                'distinct',
                'min:0',
                'max:999',
            ],
        ]);

        $export = $this->exportData($request);

        $selectedRecipients = [];

        foreach (array_values($validated['recipientIndices']) as $recipientIndex) {
            $recipientIndex = (int) $recipientIndex;
            $recipient = $export['recipients'][$recipientIndex] ?? null;

            if (! is_array($recipient)) {
                return response()->json([
                    'message' => __('The selected recipient was not found.'),
                ], 404);
            }

            $email = trim((string) ($recipient['email'] ?? ''));

            if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                return response()->json([
                    'message' => __('The selected recipient does not have a valid email address.'),
                ], 422);
            }

            $selectedRecipients[] = [
                'index' => $recipientIndex,
                'recipient' => $recipient,
                'email' => $email,
                'certificateNumber' => $export['certificateNumbers'][$recipientIndex],
            ];
        }

        $batchId = Str::uuid()->toString();
        $batchDirectory = 'certificate-email-batches/'.$batchId;
        $statusCacheKey = 'certificate-email-batch:'.$batchId;

        $templateExtension = match ($export['template']['mime']) {
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            default => throw new RuntimeException(
                __('The template format is not supported for email delivery.')
            ),
        };

        $templateSnapshotPath = $batchDirectory.'/template.'.$templateExtension;
        $payloadPath = $batchDirectory.'/payload.json';

        try {
            Cache::put($statusCacheKey, [
                'status' => 'queued',
                'total' => count($selectedRecipients),
                'sent_count' => 0,
                'failed_recipients' => [],
            ], now()->addDay());
            $batchIds = $request->session()->get('certificate_email_batches', []);
            $batchIds = is_array($batchIds) ? $batchIds : [];
            $batchIds[] = $batchId;
            $request->session()->put(
                'certificate_email_batches',
                array_slice(array_values(array_unique($batchIds)), -20),
            );

            Storage::disk('local')->makeDirectory($batchDirectory);

            // Keep a private copy so changing or resetting the active template
            // cannot break an email batch that is still waiting in the queue.
            $templateContents = file_get_contents($export['template']['path']);

            if ($templateContents === false) {
                throw new RuntimeException(
                    __('Unable to read the certificate template for email delivery.')
                );
            }

            $templateStored = Storage::disk('local')->put(
                $templateSnapshotPath,
                $templateContents
            );

            if (! $templateStored) {
                throw new RuntimeException(
                    __('Unable to prepare the certificate template for email delivery.')
                );
            }

            $payload = [
                'template' => [
                    'path' => Storage::disk('local')->path($templateSnapshotPath),
                    'mime' => $export['template']['mime'],
                ],
                'editSettings' => $export['editSettings'],
                'recipients' => $selectedRecipients,
            ];

            $stored = Storage::disk('local')->put(
                $payloadPath,
                json_encode(
                    $payload,
                    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                )
            );

            if (! $stored) {
                throw new RuntimeException(
                    __('Unable to prepare certificate email delivery.')
                );
            }

            SendCertificateEmailBatch::dispatch($batchDirectory, $batchId);

        } catch (Throwable $exception) {
            Cache::forget($statusCacheKey);
            Storage::disk('local')->deleteDirectory($batchDirectory);

            report($exception);

            return response()->json([
                'message' => __('Unable to queue certificate emails. Please try again.'),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'batchId' => $batchId,
            'status' => 'queued',
            'statusUrl' => route('certificate-email.status', $batchId),
            'queuedCount' => count($selectedRecipients),
            'message' => __('Queued :count certificate email(s). They will be sent one by one.', [
                'count' => count($selectedRecipients),
            ]),
        ]);
    }

    public function emailStatus(Request $request, string $batchId): JsonResponse
    {
        abort_unless(Str::isUuid($batchId), 404);

        $batchStatus = Cache::get('certificate-email-batch:'.$batchId);
        $sessionBatchIds = $request->session()->get(
            'certificate_email_batches',
            [],
        );

        abort_unless(
            is_array($batchStatus)
                && is_array($sessionBatchIds)
                && in_array($batchId, $sessionBatchIds, true),
            404,
        );

        return response()->json([
            'status' => $batchStatus['status'],
            'total' => $batchStatus['total'],
            'sentCount' => $batchStatus['sent_count'],
            'failedCount' => count($batchStatus['failed_recipients']),
            'failedRecipientNames' => array_column(
                $batchStatus['failed_recipients'],
                'name',
            ),
        ]);
    }

    /**
     * @return array{
     *     template: array{path: string, mime: string},
     *     recipients: list<array{name: string, note?: string}>,
     *     numberSettings: array{year: int, month: int, start_number: int},
     *     editSettings: array{global?: array, individual?: array}
     * }
     */
    private function exportData(Request $request): array
    {
        $template = $request->session()->get('template');
        $recipients = $request->session()->get('recipients', []);
        $certificateNumbers = $request->session()->get(
            'certificate_numbers'
        );

        $numberSettings = $request->session()->get(
            'certificate_number_settings'
        );

        // Validate the template session data.
        abort_unless(
            is_array($template)
                && is_string($template['path'] ?? null)
                && trim($template['path']) !== '',
            404,
            __('Template file not found.'),
        );

        // Resolve the actual template file location.
        $templatePath = ($template['source'] ?? 'upload') === 'builtin'
            ? public_path($template['path'])
            : Storage::disk('local')->path($template['path']);

        // Verify that the resolved file actually exists.
        abort_unless(
            is_file($templatePath),
            404,
            __('Template file not found.'),
        );

        $mime = mime_content_type($templatePath);
        abort_unless(
            in_array($mime, ['application/pdf', 'image/jpeg', 'image/png'], true),
            422,
            __('The template format is not supported for export.'),
        );

        abort_unless(
            is_array($recipients)
                && array_is_list($recipients)
                && count($recipients) > 0
                && count($recipients) <= 1000
                && collect($recipients)->every(
                    fn (mixed $recipient): bool => is_array($recipient)
                        && is_string($recipient['name'] ?? null)
                        && trim($recipient['name']) !== '',
                ),
            422,
            __('Recipient data is invalid.'),
        );

        abort_unless(
            is_array($certificateNumbers)
                && array_is_list($certificateNumbers)
                && count($certificateNumbers) === count($recipients)
                && collect($certificateNumbers)->every(
                    fn ($number) => is_string($number)
                        && trim($number) !== ''
                        && mb_strlen($number) <= 500
                ),
            422,
            __('Certificate numbers are missing. Please save Step 4 again.'),
        );

        abort_unless(
            is_array($numberSettings)
                && is_numeric($numberSettings['year'] ?? null)
                && (int) $numberSettings['year'] >= 2000
                && (int) $numberSettings['year'] <= 2100
                && is_numeric($numberSettings['month'] ?? null)
                && (int) $numberSettings['month'] >= 1
                && (int) $numberSettings['month'] <= 12
                && is_numeric($numberSettings['start_number'] ?? null)
                && (int) $numberSettings['start_number'] >= 1
                && (int) $numberSettings['start_number'] <= 4294967295,
            422,
            __('Certificate number settings are invalid.'),
        );

        $editSettings = $request->session()->get('certificate_edit_settings', []);

        return [
            'template' => [
                'path' => $templatePath,
                'mime' => $mime,
            ],
            'recipients' => $recipients,
            'numberSettings' => [
                'year' => (int) $numberSettings['year'],
                'month' => (int) $numberSettings['month'],
                'start_number' => (int) $numberSettings['start_number'],
            ],
            'editSettings' => is_array($editSettings) ? $editSettings : [],
            'certificateNumbers' => array_values($certificateNumbers),
        ];
    }

    /**
     * Record every certificate number used in the exported batch.
     *
     * @param  array{year: int, start_number: int}  $numberSettings
     */
    private function recordNumberUsage(
        array $numberSettings,
        int $recipientCount,
    ): void {
        $year = (int) $numberSettings['year'];
        $startNumber = (int) $numberSettings['start_number'];
        $endNumber = $startNumber + $recipientCount - 1;

        DB::transaction(function () use (
            $year,
            $startNumber,
            $endNumber,
        ): void {
            $usedAt = now();

            $usages = [];

            for ($number = $startNumber; $number <= $endNumber; $number++) {
                $usages[] = [
                    'year' => $year,
                    'number' => $number,
                    'used_at' => $usedAt,
                ];
            }

            DB::table('certificate_number_usages')->insertOrIgnore(
                $usages,
            );

            CertificateNumberSequence::query()->insertOrIgnore([
                'year' => $year,
                'last_number' => 0,
                'created_at' => $usedAt,
                'updated_at' => $usedAt,
            ]);

            $sequence = CertificateNumberSequence::query()
                ->where('year', $year)
                ->lockForUpdate()
                ->firstOrFail();

            $sequence->last_number = max(
                (int) $sequence->last_number,
                $endNumber,
            );
            $sequence->updated_at = $usedAt;
            $sequence->save();
        });
    }
}
