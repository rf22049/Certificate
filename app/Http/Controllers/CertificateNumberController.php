<?php

namespace App\Http\Controllers;

use App\Models\CertificateNumberFormat;
use App\Models\CertificateNumberSequence;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CertificateNumberController extends Controller
{
    private const MAX_SAVED_FORMATS = 50;

    public function index(Request $request): View|RedirectResponse
    {
        if ($request->boolean('back')) {
            $request->session()->flash('previous_wizard_step', 4);
        }

        $template = $request->session()->get('template');

        if (! is_array($template) || empty($template['path'])) {
            return redirect()
                ->route('home')
                ->with('status', __('Please upload the certificate template first.'));
        }

        $recipients = $request->session()->get('recipients', []);

        if (empty($recipients)) {
            return redirect()
                ->route('recipients.index')
                ->withErrors([
                    'recipients' => __('Add at least one recipient first.'),
                ]);
        }

        $numberSettings = $request->session()->get('certificate_number_settings', []);
        $numberSettings = is_array($numberSettings) ? $numberSettings : [];
        $selectedYear = (int) ($numberSettings['year'] ?? now()->year);

        if ($selectedYear < 2000 || $selectedYear > 2100) {
            $selectedYear = (int) now()->year;
        }

        $selectedMonth = (int) ($numberSettings['month'] ?? now()->month);

        if ($selectedMonth < 1 || $selectedMonth > 12) {
            $selectedMonth = (int) now()->month;
        }

        $lastNumber = CertificateNumberSequence::query()
            ->where('year', $selectedYear)
            ->value('last_number') ?? 0;
        $highestUsedNumber = DB::table('certificate_number_usages')
            ->where('year', $selectedYear)
            ->max('number') ?? 0;
        $lastNumber = max((int) $lastNumber, (int) $highestUsedNumber);
        $savedStartNumber = $numberSettings['start_number'] ?? null;
        $nextNumber = (int) ($numberSettings['year'] ?? 0) === $selectedYear
            && is_numeric($savedStartNumber)
            && (int) $savedStartNumber >= 1
            ? (int) $savedStartNumber
            : min($lastNumber + 1, 4294967295);

        $suggestedNumbersByYear = CertificateNumberSequence::query()
            ->pluck('last_number', 'year')
            ->mapWithKeys(fn (int $number, int $year): array => [$year => $number])
            ->all();

        $usedNumbersByYear = DB::table('certificate_number_usages')
            ->get(['year', 'number'])
            ->groupBy('year')
            ->map(fn ($usages): array => $usages
                ->pluck('number')
                ->map(fn ($number): int => (int) $number)
                ->all())
            ->all();

        foreach (DB::table('certificate_number_usages')
            ->selectRaw('year, MAX(number) as last_number')
            ->groupBy('year')
            ->get() as $usage) {
            $suggestedNumbersByYear[$usage->year] = max(
                (int) ($suggestedNumbersByYear[$usage->year] ?? 0),
                (int) $usage->last_number,
            );
        }

        $initialStartNumber = (int) $request->session()->getOldInput('start_number', $nextNumber);
        $selectedNumberWasUsed = in_array(
            $initialStartNumber,
            $usedNumbersByYear[$selectedYear] ?? [],
            true,
        );

        return view('certificate.step3', [
            'selectedYear' => $selectedYear,
            'lastNumber' => $lastNumber,
            'nextNumber' => $nextNumber,
            'maximumStartNumber' => 4294967295,
            'selectedMonth' => $selectedMonth,
            'suggestedNumbersByYear' => $suggestedNumbersByYear,
            'usedNumbersByYear' => $usedNumbersByYear,
            'selectedNumberWasUsed' => $selectedNumberWasUsed,
            'initialStartNumber' => $initialStartNumber,
            'numberSettings' => $numberSettings,
            'savedFormats' => CertificateNumberFormat::query()
                ->where('session_owner_id', $this->sessionOwnerId($request))
                ->latest()
                ->get(['id', 'name', 'fields', 'separator']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $template = $request->session()->get('template');
        $recipients = $request->session()->get('recipients', []);

        if (! is_array($template) || empty($template['path'])) {
            return redirect()
                ->route('home')
                ->with('status', __('Please upload the certificate template first.'));
        }

        if (empty($recipients)) {
            return redirect()
                ->route('recipients.index')
                ->withErrors([
                    'recipients' => __('Add at least one recipient first.'),
                ]);
        }

        $decodedFields = json_decode((string) $request->input('fields', '[]'), true);
        $decodedFields = is_array($decodedFields) ? $decodedFields : [];

        /*
        |--------------------------------------------------------------------------
        | Normalize Manual Date Configuration
        |--------------------------------------------------------------------------
        |
        | New format:
        | config.date = integer day (1-31)
        |
        | Legacy format:
        | config.date = YYYY-MM-DD
        |
        | Empty values are normalized to null so Laravel's nullable
        | validation can accept automatic date configurations.
        |
        */

        foreach ($decodedFields as &$field) {
            if (! is_array($field)) {
                continue;
            }

            $field['config'] = is_array($field['config'] ?? null)
                ? $field['config']
                : [];
            $dateValue = $field['config']['date'] ?? null;

            // Empty manual date.
            if ($dateValue === '') {
                $field['config']['date'] = null;

                continue;
            }

            // Convert legacy ISO date into day only.
            if (
                is_string($dateValue) &&
                preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateValue) === 1
            ) {
                $field['config']['date'] = (int) substr(
                    $dateValue, 8, 2
                );
            }
        }

        unset($field);

        $request->merge([
            'fields' => $decodedFields,
        ]);

        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'month' => ['required', 'integer', 'between:1,12'],
            'start_number' => ['required', 'integer', 'min:1', 'max:4294967295'],

            'format_name' => ['nullable', 'string', 'max:120'],
            'separator' => ['nullable', 'string', 'max:20'],

            'fields' => ['required', 'array', 'min:1', 'max:12'],
            'fields.*.id' => ['required', 'string', 'max:80'],
            'fields.*.label' => ['required', 'string', 'max:80'],

            'fields.*.type' => [
                'required',
                'in:text,code,number,month,date,year',
            ],

            'fields.*.rememberValue' => [
                'nullable',
                'boolean',
            ],

            'fields.*.config' => ['required', 'array'],

            'fields.*.config.value' => ['nullable', 'string', 'max:120'],
            'fields.*.config.mode' => ['nullable', 'in:auto,manual'],
            'fields.*.config.style' => [
                'nullable',
                'in:plain,padded,roman_upper,roman_lower,ordinal,numeric,month_name',
            ],
            'fields.*.config.start' => ['nullable', 'integer', 'min:1', 'max:4294967295'],
            'fields.*.config.padding' => ['nullable', 'integer', 'between:1,10'],
            'fields.*.config.month' => ['nullable', 'integer', 'between:1,12'],
            'fields.*.config.date' => ['nullable', 'integer', 'between:1,31'],
            'fields.*.config.year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $selectedYear = (int) $validated['year'];
        $startNumber = (int) $validated['start_number'];
        $fields = array_values($validated['fields']);
        $recipientCount = count($recipients);
        $endNumber = $startNumber + $recipientCount - 1;

        abort_unless(
            $endNumber <= 4294967295,
            422,
            __('The certificate number range exceeds the allowed limit.'),
        );

        DB::transaction(function () use (
            $selectedYear,
            $endNumber,
        ): void {
            CertificateNumberSequence::query()->insertOrIgnore([
                'year' => $selectedYear,
                'last_number' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $sequence = CertificateNumberSequence::query()
                ->where('year', $selectedYear)
                ->lockForUpdate()
                ->firstOrFail();

            $sequence->last_number = max(
                (int) $sequence->last_number,
                $endNumber,
            );

            $sequence->save();
        });

        $request->session()->put('certificate_number_settings', [
            'year' => $selectedYear,
            'month' => (int) $validated['month'],
            'start_number' => $startNumber,
            'fields' => $fields,
            'separator' => (string) ($validated['separator'] ?? ' '),
            'format_name' => (string) ($validated['format_name'] ?? __('Untitled Format')),
        ]);

        $request->session()->forget('certificate_numbers');
        $request->session()->flash('previous_wizard_step', 3);

        return redirect()
            ->route('certificate-edit.index')
            ->with('status', __('Certificate number settings saved successfully.'));
    }

    public function saveFormat(Request $request): JsonResponse
    {
        $sessionOwnerId = $this->sessionOwnerId($request);

        if (
            CertificateNumberFormat::query()
                ->where('session_owner_id', $sessionOwnerId)
                ->count() >= self::MAX_SAVED_FORMATS
        ) {
            return response()->json([
                'message' => __('You can save up to :count formats per session.', [
                    'count' => self::MAX_SAVED_FORMATS,
                ]),
            ], 429);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'separator' => ['nullable', 'string', 'max:20'],

            'fields' => ['required', 'array', 'min:1', 'max:12'],
            'fields.*.id' => ['required', 'string', 'max:80'],
            'fields.*.label' => ['required', 'string', 'max:80'],

            'fields.*.type' => [
                'required',
                'in:text,code,number,month,date,year',
            ],

            'fields.*.rememberValue' => [
                'nullable',
                'boolean',
            ],

            'fields.*.config' => ['required', 'array'],

            'fields.*.config.value' => [
                'nullable',
                'string',
                'max:120',
            ],

            'fields.*.config.mode' => [
                'nullable',
                'in:auto,manual',
            ],

            'fields.*.config.style' => [
                'nullable',
                'in:plain,padded,roman_upper,roman_lower,ordinal,numeric,month_name',
            ],

            'fields.*.config.start' => [
                'nullable',
                'integer',
                'min:1',
                'max:4294967295',
            ],

            'fields.*.config.padding' => [
                'nullable',
                'integer',
                'between:1,10',
            ],

            'fields.*.config.month' => [
                'nullable',
                'integer',
                'between:1,12',
            ],

            'fields.*.config.date' => [
                'nullable',
                'integer',
                'between:1,31',
            ],

            'fields.*.config.year' => [
                'nullable',
                'integer',
                'between:2000,2100',
            ],
        ]);

        $fields = collect($validated['fields'])
            ->map(function (array $field): array {
                $config = $field['config'] ?? [];

                $rememberValue = (bool) (
                    $field['rememberValue'] ?? false
                );

                // Only preserve actual values when explicitly selected.
                if (! $rememberValue) {
                    unset(
                        $config['value'],
                        $config['start'],
                        $config['month'],
                        $config['date'],
                        $config['year'],
                    );
                }

                return [
                    'id' => $field['id'],
                    'label' => $field['label'],
                    'type' => $field['type'],
                    'rememberValue' => $rememberValue,
                    'config' => $config,
                ];
            })
            ->values()
            ->all();

        $format = CertificateNumberFormat::query()->create([
            'name' => $validated['name'],
            'fields' => $fields,
            'separator' => (string) ($validated['separator'] ?? ' '),
            'session_owner_id' => $sessionOwnerId,
        ]);

        return response()->json([
            'message' => __('Format saved successfully.'),
            'format' => $format->only([
                'id',
                'name',
                'fields',
                'separator',
            ]),
        ]);
    }

    public function destroyFormat(
        Request $request,
        CertificateNumberFormat $format,
    ): JsonResponse {
        abort_unless(
            $format->session_owner_id === $this->sessionOwnerId($request),
            404,
        );

        $format->delete();

        return response()->json([
            'message' => __('Format deleted successfully.'),
        ]);
    }

    private function sessionOwnerId(Request $request): string
    {
        $ownerId = $request->session()->get('certificate_number_format_owner');

        if (! is_string($ownerId) || ! Str::isUuid($ownerId)) {
            $ownerId = (string) Str::uuid();
            $request->session()->put('certificate_number_format_owner', $ownerId);
        }

        return $ownerId;
    }
}
