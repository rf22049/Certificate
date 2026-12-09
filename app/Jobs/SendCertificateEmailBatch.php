<?php

namespace App\Jobs;

use App\Services\CertificatePdfGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Mail\Message;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class SendCertificateEmailBatch implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;

    public int $timeout = 900;

    private const SEND_INTERVAL_SECONDS = 3;

    public function __construct(
        public string $batchDirectory,
        public string $batchId,
    ) {}

    public function handle(
        CertificatePdfGenerator $generator
    ): void {
        $payloadPath = $this->batchDirectory.'/payload.json';
        $sentCount = 0;
        $failedRecipients = [];

        try {
            $this->updateStatus(['status' => 'sending']);

            if (! Storage::disk('local')->exists($payloadPath)) {
                throw new RuntimeException(
                    'Certificate email batch data was not found.'
                );
            }

            $payload = json_decode(
                Storage::disk('local')->get($payloadPath),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $template = $payload['template'] ?? [];
            $editSettings = $payload['editSettings'] ?? [];
            $selectedRecipients = $payload['recipients'] ?? [];

            if (
                ! is_array($template)
                || ! is_array($editSettings)
                || ! is_array($selectedRecipients)
            ) {
                throw new RuntimeException(
                    'Certificate email batch data is invalid.'
                );
            }

            foreach ($selectedRecipients as $position => $selectedRecipient) {
                $deliveryFailed = false;

                try {
                    $recipientIndex = (int) $selectedRecipient['index'];
                    $recipient = $selectedRecipient['recipient'];
                    $email = $selectedRecipient['email'];
                    $certificateNumber = $selectedRecipient['certificateNumber'];

                    $pdfContent = $generator->generateOne(
                        $template,
                        $recipient,
                        $recipientIndex,
                        $editSettings,
                        $certificateNumber,
                    );

                    $safeName = preg_replace(
                        '/[^\pL\pN_-]+/u',
                        '-',
                        $recipient['name'],
                    );

                    $safeName = trim(
                        mb_substr($safeName ?? '', 0, 80),
                        '-_'
                    );

                    $safeName = $safeName !== ''
                        ? $safeName
                        : 'recipient';

                    $filename = 'Certificate-'.$safeName.'.pdf';

                    Mail::send(
                        'emails.certificate-delivery',
                        [
                            'recipientName' => $recipient['name'],
                            'certificateNumber' => $certificateNumber,
                        ],
                        function (Message $message) use (
                            $email,
                            $recipient,
                            $pdfContent,
                            $filename,
                        ): void {
                            $message
                                ->to($email, $recipient['name'])
                                ->subject(__('Your ProCert certificate is ready'))
                                ->attachData(
                                    $pdfContent,
                                    $filename,
                                    [
                                        'mime' => 'application/pdf',
                                    ],
                                );
                        }
                    );
                } catch (Throwable $exception) {
                    $deliveryFailed = true;
                    Log::error('ProCert certificate email failed.', [
                        'recipient_index' => $selectedRecipient['index'] ?? null,
                        'exception' => $exception->getMessage(),
                    ]);

                    $failedRecipients[] = [
                        'index' => $selectedRecipient['index'] ?? null,
                        'name' => (string) ($selectedRecipient['recipient']['name'] ?? ''),
                    ];
                    $this->updateStatus([
                        'failed_recipients' => $failedRecipients,
                    ]);
                }

                if (! $deliveryFailed) {
                    Log::info('ProCert certificate email sent.', [
                        'recipient_index' => $recipientIndex,
                    ]);
                    $sentCount++;
                    $this->updateStatus(['sent_count' => $sentCount]);
                    unset($pdfContent);
                }

                if ($position < count($selectedRecipients) - 1) {
                    sleep(self::SEND_INTERVAL_SECONDS);
                }
            }

            $this->updateStatus([
                'status' => $failedRecipients === []
                    ? 'completed'
                    : 'completed_with_errors',
                'failed_recipients' => $failedRecipients,
            ]);
        } catch (Throwable $exception) {
            $this->updateStatus(['status' => 'failed']);

            throw $exception;
        } finally {
            Storage::disk('local')->deleteDirectory($this->batchDirectory);
        }
    }

    public function failed(?Throwable $exception): void
    {
        Storage::disk('local')->deleteDirectory($this->batchDirectory);
        $this->updateStatus(['status' => 'failed']);

        if ($exception !== null) {
            report($exception);
        }
    }

    /**
     * @param  array<string, mixed>  $changes
     */
    private function updateStatus(array $changes): void
    {
        $statusCacheKey = 'certificate-email-batch:'.$this->batchId;
        $status = Cache::get($statusCacheKey, []);

        if (is_array($status)) {
            Cache::put(
                $statusCacheKey,
                array_merge($status, $changes),
                now()->addDay(),
            );
        }
    }
}
