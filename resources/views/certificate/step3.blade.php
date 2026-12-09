<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Certificate Number Settings') }} | ProCert</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    @include('partials.wizard-header', ['currentStep' => 3])
    <main class="number-page number-builder-page">
            <form id="certificateNumberForm" method="POST" action="{{ route('certificate-number.store') }}">
            @csrf
            <input type="hidden" name="fields" id="fieldsPayload">
            <input type="hidden" name="separator" id="separatorPayload" value="/">
            <input
                type="hidden"
                name="format_name"
                id="formatNamePayload"
                value="{{ __('Untitled Format') }}"
            >

            @if ($selectedNumberWasUsed)
                <p class="number-notice is-visible is-warning" role="status">
                    {{ __('Number :number has already been used in :year. You can still reuse it.', [
                        'number' => str_pad((string) $initialStartNumber, 3, '0', STR_PAD_LEFT),
                        'year' => $selectedYear,
                    ]) }}
                </p>
            @endif
            
            {{-- =====================================================
                STAGE 1 — KOLOM FORMAT
            ===================================================== --}}
            <section id="numberFieldsStage" class="number-stage">

                <div class="number-stage-heading number-stage-heading-fields">
                    <div class="number-stage-title">
                        <span class="number-builder-kicker">
                            {{ __('Page :current of :total', ['current' => 1, 'total' => 2]) }}
                        </span>

                        <h2>{{ __('Format Columns') }}</h2>

                        <p>
                            {{ __('Add the components of the certificate number and configure each component.') }}
                        </p>
                    </div>

                    <div class="number-stage-heading-actions">
                        <span
                            class="number-builder-count"
                            id="fieldCount"
                            aria-label="{{ __('Number of format columns') }}"
                        >
                            0/12
                        </span>
                    </div>
                </div>
                   
                {{-- MAIN FORMAT BUILDER --}}
                <div class="number-fields-main">
                    <div class="number-fields-grid" id="builderFields"></div>
                </div>

                {{-- FORMAT LIBRARY SIDEBAR --}}
               <aside
                    class="number-library-sidebar"
                    id="numberLibrarySidebar"
                    aria-label="{{ __('Format Library') }}"
                    aria-hidden="true"
                >
                    <div class="number-library-header">

                        <div class="number-library-heading">
                            <span class="number-library-eyebrow">LIBRARY</span>

                            <h2>{{ __('Choose a Format') }}</h2>

                            <p>
                                {{ __('Find a saved certificate number format.') }}
                            </p>
                        </div>

                        <button
                            type="button"
                            class="number-library-close"
                            id="closeNumberLibrary"
                            aria-label="{{ __('Close sidebar') }}"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                aria-hidden="true"
                            >
                                <path d="m18 6-12 12"></path>
                                <path d="m6 6 12 12"></path>
                            </svg>
                        </button>

                    </div>

                    <label class="number-library-search">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            aria-hidden="true"
                        >
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m16 16 4 4"></path>
                        </svg>

                        <input
                            id="savedFormatSearch"
                            type="search"
                            placeholder="{{ __('Search format name...') }}"
                            autocomplete="off"
                        >
                    </label>

                    <div class="number-library-list-heading">
                        <span>{{ __('Saved Formats') }}</span>

                        <span
                            class="number-saved-count"
                            id="savedFormatCount"
                        >
                            {{ __(':count formats', ['count' => count($savedFormats)]) }}
                        </span>
                    </div>

                    <div
                        class="number-saved-list"
                        id="savedFormatList"
                    ></div>

                </aside>

                {{-- FLOATING FORMAT LIBRARY BUTTON --}}
                <button
                    type="button"
                    class="number-library-toggle"
                    id="openNumberLibrary"
                    aria-label="{{ __('Browse Formats') }}"
                    title="{{ __('Browse Formats') }}"
                    aria-controls="numberLibrarySidebar"
                    aria-expanded="false"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        {{-- Magnifying glass --}}
                        <circle cx="10.8" cy="10.8" r="6.8"></circle>

                        {{-- Handle --}}
                        <path d="m16 16 4.5 4.5"></path>
                    </svg>
                </button>

                <div class="number-stage-actions">
                    <a
                        class="number-button"
                        href="{{ route('recipients.index', ['back' => 1]) }}"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M19 12H5"></path>
                            <path d="m12 19-7-7 7-7"></path>
                        </svg>

                        <span>{{ __('Back') }}</span>
                    </a>

                    <button
                        type="button"
                        class="number-button number-button-primary"
                        id="goArrangeStage"
                        disabled
                    >
                        <span>{{ __('Use Format') }}</span>

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M5 12h14"></path>
                            <path d="m13 6 6 6-6 6"></path>
                        </svg>
                    </button>
                </div>
            </section>

            {{-- =====================================================
                STAGE 2 — SUSUN FORMAT
            ===================================================== --}}
            <section id="numberArrangeStage" class="number-stage" hidden>

                <div class="number-stage-heading">
                    <div>
                        <span class="number-builder-kicker">HALAMAN 2 DARI 2</span>
                        <h2>{{ __('Arrange Format')}}</h2>
                        <p>
                            {{ __('Move each component to set the certificate number order.')}}
                        </p>
                    </div>

                    <span class="number-builder-status">Live Preview</span>
                </div>

                <section class="number-arrange-preview-card">

                    <div class="number-builder-section-heading">
                        <div>
                            <span class="number-builder-kicker">
                                {{ __('Certificate Number Preview') }}
                            </span>
                            <h2>{{	__('Format Result')}}</h2>
                        </div>

                        <label class="number-separator-control">
                            <span>{{ __('Separator')}}</span>

                            <select id="arrangeSeparator">
                                <option value=" ">Spasi</option>
                                <option value="/">/</option>
                                <option value="-">-</option>
                                <option value="|">|</option>
                                <option value=".">.</option>
                            </select>
                        </label>
                    </div>

                    <div class="number-arrange-preview" id="arrangePreview">
                        <span>—</span>
                    </div>

                    <p class="number-builder-preview-hint">
                        {{ __('Preview updates when the component order or values change.') }}
                    </p>
                </section>

                <section class="number-arrange-card">
                    <div class="number-builder-section-heading">
                        <span class="number-builder-kicker">
                            {{ __('Component Order') }}
                        </span>

                        <h2>
                            {{ __('Number Arrangement') }}
                        </h2>
                    </div>

                    <div
                        class="number-sortable-fields"
                        id="sortableFields"
                    ></div>
                </section>

                <section class="number-builder-card number-builder-action-card">
                    <div class="number-builder-action-copy">
                        <span class="number-builder-kicker">
                            {{ __('Format Actions') }}
                        </span>

                        <h2>
                            {{ __('Save Format') }}
                        </h2>

                        <p class="number-builder-description">
                            {{ __('Save this format to reuse it later.') }}
                        </p>
                    </div>

                    <button
                        type="button"
                        class="number-save-format"
                        id="saveFormatButton"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"></path>
                            <path d="M17 21v-8H7v8"></path>
                            <path d="M7 3v5h8"></path>
                        </svg>

                        <span>
                            {{ __('Save Format') }}
                        </span>
                    </button>

                    <p
                        class="number-builder-feedback"
                        id="builderFeedback"
                        role="status"
                        aria-live="polite"
                    ></p>

                </section>

                <div class="number-stage-actions">
                    <button
                        type="button"
                        class="number-button"
                        id="backToFieldsStage"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M19 12H5"></path>
                            <path d="m12 19-7-7 7-7"></path>
                        </svg>

                        <span>{{ __('Edit Format Structure') }}</span>
                    </button>

                    <button
                        class="number-button number-button-primary"
                        id="continueButton"
                        type="submit"
                        disabled
                    >
                        <span>{{ __('Continue') }}</span>

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M5 12h14"></path>
                            <path d="m13 6 6 6-6 6"></path>
                        </svg>
                    </button>
                </div>
            </section>

            {{-- Hidden values retained for the existing sequence system --}}
            <input
                type="hidden"
                id="startNumber"
                name="start_number"
                value="{{ old('start_number', $initialStartNumber) }}"
            >

            <input
                type="hidden"
                id="month"
                name="month"
                value="{{ old('month', $selectedMonth) }}"
            >

            <input
                type="hidden"
                id="year"
                name="year"
                value="{{ old('year', $selectedYear) }}"
            >
        </form>


        {{-- SAVE FORMAT MODAL --}}
        <div
            class="number-save-modal"
            id="saveFormatModal"
            aria-hidden="true"
            hidden
        >
            <div class="number-save-modal-backdrop" data-close-save-modal></div>

            <section
                class="number-save-modal-dialog"
                role="dialog"
                aria-modal="true"
                aria-labelledby="saveFormatModalTitle"
                aria-describedby="saveFormatModalDescription"
            >
                <button
                    type="button"
                    class="number-save-modal-close"
                    id="closeSaveFormatModal"
                    aria-label="{{ __('Close dialog') }}"
                >
                    &times;
                </button>

                <div class="number-save-modal-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                        <path d="M17 21v-8H7v8"/>
                        <path d="M7 3v5h8"/>
                    </svg>
                </div>

                <div class="number-save-modal-heading">
                    <h2 id="saveFormatModalTitle">
                        {{ __('Save Format') }}
                    </h2>

                    <p id="saveFormatModalDescription">
                        {{ __('Give your format a name so you can find and reuse it later.') }}
                    </p>
                </div>

                <form id="saveFormatModalForm" class="number-save-modal-form">
                    <label for="saveFormatName">
                        {{ __('Format Name') }}
                    </label>

                    <input
                        type="text"
                        id="saveFormatName"
                        name="format_name"
                        maxlength="100"
                        placeholder="{{ __('Example: Department Certificate Format') }}"
                        autocomplete="off"
                        required
                    >

                    <p
                        class="number-save-modal-error"
                        id="saveFormatModalError"
                        role="alert"
                        hidden
                    ></p>

                    <div class="number-save-modal-actions">
                        <button
                            type="button"
                            class="number-save-modal-cancel"
                            id="cancelSaveFormat"
                        >
                            {{ __('Cancel') }}
                        </button>

                        <button
                            type="submit"
                            class="number-save-modal-submit"
                            id="confirmSaveFormat"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                                <path d="M17 21v-8H7v8"/>
                                <path d="M7 3v5h8"/>
                            </svg>

                            <span>{{ __('Save Format') }}</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>

@php
    $messages = [
        // Component types
        'freeText' => __('Free Text'),
        'sequentialNumber' => __('Sequential Number'),
        'month' => __('Month'),
        'date' => __('Date'),
        'year' => __('Year'),
        'addFormatColumn' => __('Add Format Column'),

        // Number styles
        'plainNumber' => __('Plain Number'),
        'paddedNumber' => __('Number with Leading Zeros'),
        'romanUpper' => __('Uppercase Roman Numeral'),
        'romanLower' => __('Lowercase Roman Numeral'),

        // General configuration
        'automatic' => __('Automatic'),
        'manual' => __('Manual'),
        'numeric' => __('Numeric'),
        'twoDigits' => __('Two Digits'),
        'ordinal' => __('Ordinal (27th)'),
        'monthName' => __('Month Name'),

        // Text configuration
        'textValue' => __('Text Value'),
        'textPlaceholder' => __('Example: Certificate'),
        'textContentType' => __('Text Content / Type'),

        // Number configuration
        'numberStyle' => __('Number Style'),
        'startingNumber' => __('Starting Number'),
        'digitCount' => __('Digit Count'),

        // Month configuration
        'monthMode' => __('Month Mode'),
        'monthStyle' => __('Month Style'),
        'selectedMonth' => __('Selected Month'),

        // Date configuration
        'dateMode' => __('Date Mode'),
        'dateStyle' => __('Date Style'),
        'selectedDay' => __('Selected Day'),
        'dayPlaceholder' => __('DD'),
        'dayHelp' => __(
            'Enter only the day of the month (1–31). Month and year are not included.'
        ),

        // Year configuration
        'yearMode' => __('Year Mode'),
        'selectedYear' => __('Selected Year'),

        // Dynamic column content
        'columnTitle' => __('Column Title'),
        'columnPlaceholder' => __('Example: Unit Code'),
        'untitledColumn' => __('Column not titled yet'),
        'removeColumn' => __('Remove column'),

        // Saved formats
        'noSavedFormats' => __('No saved formats yet.'),
        'formatCount' => __(':count formats'),
        'savedFormatDetails' => __(':count components · :labels'),

        // Notifications and feedback
        'untitledFormat' => __('Untitled Format'),
        'enterFormatName' => __('Enter a name for this format:'),
        'saveFormatFailed' => __('Unable to save this format.'),
        'formatSaved' => __('Format saved successfully.'),
        'formatSavedTitle' => __('Format saved!'),
        'formatSavedDescription' => __('Format ":name" has been saved and is ready to reuse.'),
        'saveFormatFailedTitle' => __('Format could not be saved'),
        'closeNotification' => __('Close notification'),

        // Custom Code
        'customCode' => __('Custom Code'),
        'codeValue' => __('Code Value'),
        'codePlaceholder' => __('Example: UP-2026'),
        'codeHelp' => __('Enter a campus or activity code.'),

        // Remember Value
        'rememberValue' => __('Remember this value'),
        'rememberValueHelp' => __(
            'Save this component value when reusing the format.'
        ),

        // Saved Format Actions
        'applyFormat' => __('Apply Format'),
        'deleteFormat' => __('Delete Format'),
        'confirmDeleteFormat' => __(
            'Are you sure you want to delete ":name"?'
        ),
        'deleteFormatFailed' => __('Unable to delete this format.'),
        'formatDeleted' => __('Format deleted successfully.'),
        'formatApplied' => __('Format applied successfully.'),
    ];

    $monthNames = [
        __('January'),
        __('February'),
        __('March'),
        __('April'),
        __('May'),
        __('June'),
        __('July'),
        __('August'),
        __('September'),
        __('October'),
        __('November'),
        __('December'),
    ];
@endphp

<script>

(() => {
    const messages = @json($messages);
    const monthNames = @json($monthNames);

    const fieldsContainer = document.getElementById('builderFields');
    const sortableContainer = document.getElementById('sortableFields');

    const fieldsStage = document.getElementById('numberFieldsStage');
    const arrangeStage = document.getElementById('numberArrangeStage');

    const preview = document.getElementById('arrangePreview');
    const separator = document.getElementById('arrangeSeparator');

    const fieldsPayload = document.getElementById('fieldsPayload');
    const separatorPayload = document.getElementById('separatorPayload');
    const formatNamePayload = document.getElementById('formatNamePayload');

    const goArrangeButton = document.getElementById('goArrangeStage');
    const backButton = document.getElementById('backToFieldsStage');
    const continueButton = document.getElementById('continueButton');

    const savedList = document.getElementById('savedFormatList');
    const feedback = document.getElementById('builderFeedback');

    const librarySidebar = document.getElementById('numberLibrarySidebar');
    const openLibraryButton = document.getElementById('openNumberLibrary');
    const closeLibraryButton = document.getElementById('closeNumberLibrary');

    function setLibraryOpen(isOpen) {
        librarySidebar.classList.toggle('is-open', isOpen);

        librarySidebar.setAttribute('aria-hidden', String(!isOpen));
        openLibraryButton.setAttribute('aria-expanded', String(isOpen));
    }

    function showFormatToast(title, message, isError = false) {
        document.querySelectorAll('.number-format-toast').forEach(
            toast => toast.remove()
        );

        const toast = document.createElement('div');

        toast.className = `number-format-toast${isError ? ' is-error' : ''}`;
        toast.setAttribute('role', isError ? 'alert' : 'status');
        toast.setAttribute('aria-live', isError ? 'assertive' : 'polite');

        toast.innerHTML = `
            <span class="number-format-toast-icon" aria-hidden="true">
                ${isError ? '!' : '✓'}
            </span>

            <div class="number-format-toast-content">
                <strong>${escapeHtml(title)}</strong>
                <p>${escapeHtml(message)}</p>
            </div>

            <button
                type="button"
                class="number-format-toast-close"
                aria-label="${escapeHtml(messages.closeNotification)}"
            >
                &times;
            </button>
        `;

        document.body.appendChild(toast);

        const closeButton = toast.querySelector(
            '.number-format-toast-close'
        );

        let timer;

        const dismiss = () => {
            if (!toast.isConnected) return;

            window.clearTimeout(timer);

            toast.classList.add('is-hiding');

            window.setTimeout(() => {
                toast.remove();
            }, 350);
        };

        closeButton.addEventListener('click', dismiss);
        timer = window.setTimeout(dismiss, 5000);
    }

    openLibraryButton.addEventListener('click', () => {
        setLibraryOpen(true);
    });

    closeLibraryButton.addEventListener('click', () => {
        setLibraryOpen(false);
    });

    const startNumberInput = document.getElementById('startNumber');
    const monthInput = document.getElementById('month');
    const yearInput = document.getElementById('year');

    let fields = [];
    let formatName = messages.untitledFormat;
    let draggingId = null;

    const draftStorageKey = 'procert.step3.draft.v1';
    let currentStage = 'fields';

    const roman = {
        1: 'I', 2: 'II', 3: 'III', 4: 'IV',
        5: 'V', 6: 'VI', 7: 'VII', 8: 'VIII',
        9: 'IX', 10: 'X', 11: 'XI', 12: 'XII'
    };

    const numberStyles = [
        ['plain', messages.plainNumber],
        ['padded', messages.paddedNumber],
        ['roman_upper', messages.romanUpper],
        ['roman_lower', messages.romanLower],
    ];

    const types = [
        ['text', messages.freeText],
        ['code', messages.customCode],
        ['number', messages.sequentialNumber],
        ['month', messages.month],
        ['date', messages.date],
        ['year', messages.year],
    ];

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;',
        }[character]));
    }

    function getDateDay(value) {
        const rawValue = String(value ?? '').trim();

        if (!rawValue) {
            return null;
        }

        // Support legacy ISO date: YYYY-MM-DD.
        const legacyDate = rawValue.match(
            /^\d{4}-\d{2}-(\d{2})$/
        );

        const day = legacyDate
            ? Number(legacyDate[1])
            : Number(rawValue);

        if (
            !Number.isInteger(day) ||
            day < 1 ||
            day > 31
        ) {
            return null;
        }

        return day;
    }

    function makeField(source = {}) {
        return {
            id: source.id || `field-${crypto.randomUUID()}`,
            label: source.label || '',
            type: source.type || 'text',

            rememberValue: Boolean(
                source.rememberValue ?? source.remember_value ?? false
            ),

            config: {
                mode: source.config?.mode ?? 'manual',
                style: source.config?.style ?? 'plain',
                value: source.config?.value ?? '',
                start: source.config?.start ?? 1,
                padding: source.config?.padding ?? 3,
                month: source.config?.month ?? new Date().getMonth() + 1,
                date: source.config?.date ?? '',
                year: source.config?.year ?? new Date().getFullYear(),
            },
        };
    }

    function options(items, selected) {
        return items.map(([value, label]) => `
            <option
                value="${escapeHtml(value)}"
                ${String(value) === String(selected) ? 'selected' : ''}
            >
                ${escapeHtml(label)}
            </option>
        `).join('');
    }

    function componentConfiguration(field) {
        const config = field.config;

        // =====================================
        // FREE TEXT
        // =====================================
        if (field.type === 'text') {
            return `
                <label>
                    ${escapeHtml(messages.textValue)}
                </label>

                <input
                    type="text"
                    class="config-value"
                    maxlength="120"
                    value="${escapeHtml(config.value)}"
                    placeholder="${escapeHtml(messages.textPlaceholder)}"
                >
            `;
        }

        // =====================================
        // CUSTOM CODE
        // =====================================
        if (field.type === 'code') {
            return `
                <label>
                    ${escapeHtml(messages.codeValue)}
                </label>

                <input
                    type="text"
                    class="config-value"
                    maxlength="120"
                    value="${escapeHtml(config.value)}"
                    placeholder="${escapeHtml(messages.codePlaceholder)}"
                >

                <small class="field-config-help">
                    ${escapeHtml(messages.codeHelp)}
                </small>
            `;
        }

        // =====================================
        // SEQUENTIAL NUMBER
        // =====================================
        if (field.type === 'number') {
            return `
                <label>
                    ${escapeHtml(messages.numberStyle)}
                </label>

                <select class="config-style">
                    ${options(numberStyles, config.style)}
                </select>

                <label>
                    ${escapeHtml(messages.startingNumber)}
                </label>

                <input
                    type="number"
                    class="config-start"
                    min="1"
                    max="4294967295"
                    value="${escapeHtml(config.start)}"
                >

                <label>
                    ${escapeHtml(messages.digitCount)}
                </label>

                <input
                    type="number"
                    class="config-padding"
                    min="1"
                    max="10"
                    value="${escapeHtml(config.padding)}"
                    ${config.style !== 'padded' ? 'disabled' : ''}
                >
            `;
        }

        // =====================================
        // MONTH
        // =====================================
        if (field.type === 'month') {
            return `
                <label>
                    ${escapeHtml(messages.monthMode)}
                </label>

                <select class="config-mode">
                    <option
                        value="auto"
                        ${config.mode === 'auto' ? 'selected' : ''}
                    >
                        ${escapeHtml(messages.automatic)}
                    </option>

                    <option
                        value="manual"
                        ${config.mode === 'manual' ? 'selected' : ''}
                    >
                        ${escapeHtml(messages.manual)}
                    </option>
                </select>


                <label>
                    ${escapeHtml(messages.monthStyle)}
                </label>

                <select class="config-style">
                    ${options([
                        ['numeric', messages.numeric],
                        ['roman_upper', messages.romanUpper],
                        ['roman_lower', messages.romanLower],
                        ['month_name', messages.monthName],
                    ], config.style)}
                </select>

                <label>
                    ${escapeHtml(messages.selectedMonth)}
                </label>

                <select
                    class="config-month"
                    ${config.mode === 'auto' ? 'disabled' : ''}
                >

                    ${monthNames.map((name, index) => `

                        <option
                            value="${index + 1}"
                            ${Number(config.month) === index + 1 ? 'selected' : ''}
                        >
                            ${escapeHtml(name)}
                        </option>

                    `).join('')}
                </select>
            `;
        }


        // =====================================
        // DATE — DAY ONLY
        // =====================================
        if (field.type === 'date') {
            const currentDay = new Date().getDate();
            const selectedDay = config.mode === 'auto'
                ? currentDay
                : (getDateDay(config.date) ?? '');
            
                return `
                <label>
                    ${escapeHtml(messages.dateMode)}
                </label>

                <select class="config-mode">
                    <option
                        value="auto"
                        ${config.mode === 'auto' ? 'selected' : ''}
                    >
                        ${escapeHtml(messages.automatic)}
                    </option>

                    <option
                        value="manual"
                        ${config.mode === 'manual' ? 'selected' : ''}
                    >
                        ${escapeHtml(messages.manual)}
                    </option>
                </select>

                <label>
                    ${escapeHtml(messages.dateStyle)}
                </label>

                <select class="config-style">
                    ${options([
                        ['numeric', messages.numeric],
                        ['padded', messages.twoDigits],
                        ['ordinal', messages.ordinal],
                    ], config.style)}
                </select>


                <label>
                    ${escapeHtml(messages.selectedDay)}
                </label>

                <input
                    type="number"
                    class="config-date"
                    min="1"
                    max="31"
                    step="1"
                    inputmode="numeric"
                    value="${escapeHtml(selectedDay)}"
                    placeholder="${escapeHtml(messages.dayPlaceholder)}"
                    aria-label="${escapeHtml(messages.selectedDay)}"
                    ${config.mode === 'auto' ? 'disabled' : ''}
                >

                <small class="field-config-help">
                    ${escapeHtml(messages.dayHelp)}
                </small>

            `;
        }


        // =====================================
        // YEAR
        // =====================================
        if (field.type === 'year') {
            return `
                <label>
                    ${escapeHtml(messages.yearMode)}
                </label>

                <select class="config-mode">
                    <option
                        value="auto"
                        ${config.mode === 'auto' ? 'selected' : ''}
                    >
                        ${escapeHtml(messages.automatic)}
                    </option>

                    <option
                        value="manual"
                        ${config.mode === 'manual' ? 'selected' : ''}
                    >
                        ${escapeHtml(messages.manual)}
                    </option>
                </select>

                <label>
                    ${escapeHtml(messages.selectedYear)}
                </label>

                <input
                    type="number"
                    class="config-year"
                    min="2000"
                    max="2100"
                    value="${escapeHtml(config.year)}"
                    ${config.mode === 'auto' ? 'disabled' : ''}
                >
            `;
        }
        return '';
    }

    function bindField(card, field) {
        const label = card.querySelector('.field-label');
        const type = card.querySelector('.field-type');

        // REMEMBER COMPONENT VALUE
        const rememberCheckbox = card.querySelector('.remember-value-checkbox');

        rememberCheckbox.addEventListener('change', () => {
            field.rememberValue = rememberCheckbox.checked;
            saveDraft();
        });

        // COLUMN LABEL
        label.addEventListener('input', () => {
            field.label = label.value;
            renderSortable();
            renderPreview();
            updateButtons();
            saveDraft();
        });

        // COMPONENT TYPE
        type.addEventListener('change', () => {
            field.type = type.value;

            // Reset configuration when component type changes.
            field.config = makeField({
                type: field.type
            }).config;

            renderFields();
            renderPreview();
            renderSortable();
            saveDraft();
        });

        // CONFIGURATION CONTROLS
        card.querySelectorAll(
            '.config-value, .config-style, .config-mode, .config-start, .config-padding, .config-month, .config-date, .config-year'
        ).forEach(control => {
            const eventType = control.tagName === 'SELECT'
                ? 'change'
                : 'input';

            control.addEventListener(eventType, event => {
                updateConfig(field, card, event);
            });
        });

        // REMOVE COLUMN
        card.querySelector('.remove-field').addEventListener('click', () => {
            fields = fields.filter(item => item.id !== field.id);
            renderFields();
            saveDraft();
        });
    }

    function updateConfig(field, card, event) {
        const get = selector => card.querySelector(selector);
        const changedElement = event.target;

        // TEXT VALUE
        const valueInput = get('.config-value');

        if (valueInput) {
            field.config.value = valueInput.value;
        }

        // STYLE
        const styleInput = get('.config-style');

        if (styleInput) {
            field.config.style = styleInput.value;
        }

        // SEQUENTIAL NUMBER
        const startInput = get('.config-start');

        if (startInput) {
            field.config.start = Number(startInput.value || 1);
        }

        const paddingInput = get('.config-padding');

        if (paddingInput) {
            field.config.padding = Number(paddingInput.value || 3);
        }

        // MONTH
        const monthInput = get('.config-month');

        if (monthInput) {
            field.config.month = Number(monthInput.value);
        }

        // DATE
        const dateInput = get('.config-date');

        if (dateInput && !dateInput.disabled) {
            field.config.date = dateInput.value.trim();
        }

        // YEAR
        const yearInput = get('.config-year');

        if (yearInput) {
            field.config.year = Number(yearInput.value);
        }

        // MODE
        const modeInput = get('.config-mode');

        if (modeInput) {
            field.config.mode = modeInput.value;
        }

        // RE-RENDER ONLY WHEN MODE CHANGES
        if (changedElement.matches('.config-mode')) {
            renderFields();
            saveDraft();
            return;
        }

        // UPDATE PREVIEW
        renderPreview();
        renderSortable();
        saveDraft();
    }

    function renderFields() {
        fieldsContainer.innerHTML = '';
        fields.forEach((field, index) => {

            const card = document.createElement('article');
            card.className = 'number-builder-field';
            card.innerHTML = `

                <div class="number-builder-field-top">
                    <span class="number-builder-index">
                        ${String(index + 1).padStart(2, '0')}
                    </span>

                    <button
                        type="button"
                        class="remove-field"
                        aria-label="${escapeHtml(messages.removeColumn)}"
                        title="${escapeHtml(messages.removeColumn)}"
                    >
                        ×
                    </button>
                </div>


                <label>
                    ${escapeHtml(messages.columnTitle)}
                </label>

                <input
                    class="field-label"
                    type="text"
                    maxlength="80"
                    value="${escapeHtml(field.label)}"
                    placeholder="${escapeHtml(messages.columnPlaceholder)}"
                >

                <label>
                    ${escapeHtml(messages.textContentType)}
                </label>

                <select class="field-type">
                    ${options(types, field.type)}
                </select>

                <div class="field-config">
                    ${componentConfiguration(field)}
                </div>

                <label class="remember-value-option">
                    <input
                        type="checkbox"
                        class="remember-value-checkbox"
                        ${field.rememberValue ? 'checked' : ''}
                    >
                    <span class="remember-value-copy">
                        <strong>
                            ${escapeHtml(messages.rememberValue)}
                        </strong>

                        <small>
                            ${escapeHtml(messages.rememberValueHelp)}
                        </small>
                    </span>
                </label>
            `;

            bindField(card, field);
            fieldsContainer.appendChild(card);
        });

         // Update component counter.
        document.getElementById('fieldCount').textContent = `${fields.length}/12`;

        // Render the add-format tile as the final grid item.
        if (fields.length < 12) {
            const addTile = document.createElement('button');

            addTile.type = 'button';
            addTile.id = 'addFieldButton';
            addTile.className = 'number-add-field-tile';

            addTile.innerHTML = `
                <span class="number-add-field-tile-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="M12 5v14"></path>
                        <path d="M5 12h14"></path>
                    </svg>
                </span>

                <span class="number-add-field-tile-label">
                    ${escapeHtml(messages.addFormatColumn)}
                </span>
            `;
            fieldsContainer.appendChild(addTile);
        }
         updateButtons();
        
    }

    function formatNumber(value, style, padding = 3) {
        const number = Math.max(0, Number(value) || 0);

        if (style === 'padded') {
            return String(number).padStart(padding, '0');
        }

        if (style === 'roman_upper' || style === 'roman_lower') {
            const result = toRoman(number);
            return style === 'roman_lower' ? result.toLowerCase() : result;
        }

        return String(number);
    }

    function toRoman(number) {
        if (!Number.isInteger(number) || number < 1 || number > 3999) {
            return String(number);
        }

        const map = [
            [1000, 'M'], [900, 'CM'], [500, 'D'], [400, 'CD'],
            [100, 'C'], [90, 'XC'], [50, 'L'], [40, 'XL'],
            [10, 'X'], [9, 'IX'], [5, 'V'], [4, 'IV'], [1, 'I'],
        ];

        let result = '';

        for (const [value, symbol] of map) {
            while (number >= value) {
                result += symbol;
                number -= value;
            }
        }

        return result;
    }

    function ordinal(value) {
        const number = Number(value);
        const lastTwo = number % 100;

        if (lastTwo >= 11 && lastTwo <= 13) {
            return `${number}th`;
        }

        return `${number}${({1:'st',2:'nd',3:'rd'}[number % 10] || 'th')}`;
    }

    function valueFor(field, recipientIndex = 0) {
        const config = field.config;
        const today = new Date();

        if (field.type === 'text' || field.type === 'code') {
            return config.value || '';
        }

        if (field.type === 'number') {
            const value = Number(config.start || 1) + recipientIndex;
            return formatNumber(value, config.style, config.padding);
        }

        if (field.type === 'month') {
            const month = config.mode === 'auto'
                ? today.getMonth() + 1
                : Number(config.month);

            if (config.style === 'roman_upper') return roman[month] || '';
            if (config.style === 'roman_lower') return (roman[month] || '').toLowerCase();
            if (config.style === 'month_name') return monthNames[month - 1] || '';

            return String(month);
        }

        if (field.type === 'date') {
            const day = config.mode === 'auto'
                ? today.getDate()
                : getDateDay(config.date);

            if (day === null) {
                return '';
            }

            if (config.style === 'ordinal') {
                return ordinal(day);
            }

            if (config.style === 'padded') {
                return String(day).padStart(2, '0');
            }

            return String(day);
        }

        if (field.type === 'year') {
            return String(
                config.mode === 'auto'
                    ? today.getFullYear()
                    : config.year
            );
        }

        return '';
    }

    function renderPreview() {
        const values = fields.map(field => valueFor(field));
        preview.textContent = values.join(separator.value || ' ');
    }

    function renderSortable() {
        sortableContainer.innerHTML = '';
        sortableContainer.style.setProperty(
            '--number-sortable-count',
            String(Math.max(fields.length, 1))
        );
        fields.forEach((field, index) => {
            const item = document.createElement('div');

            item.className = 'number-sortable-item';
            item.draggable = true;
            item.dataset.fieldId = field.id;

            item.innerHTML = `
                <span
                    class="number-sortable-grip"
                    aria-hidden="true"
                >
                    ⠿
                </span>

                <span class="number-sortable-index">
                    ${String(index + 1).padStart(2, '0')}
                </span>

                <span class="number-sortable-copy">
                    <strong>
                        ${escapeHtml(field.label || messages.untitledColumn)}
                    </strong>
                </span>
            `;

            /* START DRAG */
            item.addEventListener('dragstart', event => {
                draggingId = field.id;
                item.classList.add('is-dragging');
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', field.id);
            });

            /* END DRAG */
            item.addEventListener('dragend', () => {
                draggingId = null;
                item.classList.remove('is-dragging');
                sortableContainer
                    .querySelectorAll('.is-drop-target')
                    .forEach(element => {
                        element.classList.remove('is-drop-target');
                    });
            });

            /* DRAG OVER TARGET */
            item.addEventListener('dragover', event => {
                event.preventDefault();
                event.dataTransfer.dropEffect = 'move';
                if (item.dataset.fieldId !== draggingId) {
                    item.classList.add('is-drop-target');
                }
            });

            item.addEventListener('dragleave', () => {
                item.classList.remove('is-drop-target');
            });

            /* DROP AND REORDER */
            item.addEventListener('drop', event => {
                event.preventDefault();
                item.classList.remove('is-drop-target');

                const sourceId =
                    event.dataTransfer.getData('text/plain') || draggingId;

                const fromIndex = fields.findIndex(
                    field => field.id === sourceId
                );

                const toIndex = fields.findIndex(
                    field => field.id === item.dataset.fieldId
                );

                if (
                    fromIndex < 0 ||
                    toIndex < 0 ||
                    fromIndex === toIndex
                ) {
                    return;
                }

                const [moved] = fields.splice(fromIndex, 1);
                fields.splice(toIndex, 0, moved);

                /* Refresh order and preview */
                renderSortable();
                renderPreview();
            });
            sortableContainer.appendChild(item);
        });
    }

    function updateButtons() {
        const valid = fields.length > 0
            && fields.every(field => field.label.trim() !== '');

        // Stage 1: Use Format
        goArrangeButton.disabled = !valid;

        // Stage 2: Continue
        continueButton.disabled = !valid;
    }

    function goToArrange() {
        if (!fields.length || fields.some(field => !field.label.trim())) {
            return;
        }

        fieldsStage.hidden = true;
        arrangeStage.hidden = false;

        renderSortable();
        renderPreview();
        saveDraft();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function goToFields() {
        arrangeStage.hidden = true;
        fieldsStage.hidden = false;

        saveDraft();

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function serializeFields() {
        return fields.map(field => ({
            id: field.id,
            label: field.label,
            type: field.type,

            rememberValue: field.rememberValue === true,

            config: { ...field.config },
        }));
    }

    function saveDraft() {
        try {
            const draft = {
                fields: serializeFields(),
                formatName: formatName,
                separator: separator.value || '/',
                currentStage: currentStage,
                savedAt: Date.now(),
            };

            sessionStorage.setItem(
                draftStorageKey,
                JSON.stringify(draft)
            );

        } catch (error) {
            console.warn('Unable to save Step 3 draft:', error);
        }
    }


    function restoreDraft() {
        try {
            const stored = sessionStorage.getItem(draftStorageKey);

            if (stored) {
                const draft = JSON.parse(stored);

                if (
                    !Array.isArray(draft.fields) ||
                    draft.fields.length > 12
                ) {
                    sessionStorage.removeItem(draftStorageKey);
                    return false;
                }

                fields = draft.fields.map(makeField);
                formatName = draft.formatName || messages.untitledFormat;
                separator.value = draft.separator || '/';
                currentStage = draft.currentStage === 'arrange'
                    ? 'arrange'
                    : 'fields';
                return fields.length > 0;
            }

            // Fallback: restore the last successfully submitted settings.
            const serverSettings = @json($numberSettings ?? []);

            if (
                Array.isArray(serverSettings.fields) &&
                serverSettings.fields.length > 0
            ) {
                fields = serverSettings.fields.map(makeField);
                formatName = serverSettings.format_name
                    || messages.untitledFormat;
                separator.value = serverSettings.separator || '/';
                currentStage = 'arrange';
                return true;
            }

        } catch (error) {
            console.warn('Unable to restore Step 3 draft:', error);

            try {
                sessionStorage.removeItem(draftStorageKey);
            } catch (_) {
                // Storage may be unavailable.
            }
        }

        return false;
    }

    function syncFormPayload() {
        fieldsPayload.value = JSON.stringify(serializeFields());
        separatorPayload.value = separator.value || ' ';
        formatNamePayload.value = formatName;
        startNumberInput.value = fields.find(field => field.type === 'number')
            ?.config.start || 1;

        monthInput.value = new Date().getMonth() + 1;
        yearInput.value = new Date().getFullYear();
    }

    /* ---------------------------------------------------------
    SYNC FORM BEFORE SUBMISSION
    --------------------------------------------------------- */
    const certificateNumberForm = document.getElementById(
        'certificateNumberForm'
    );

    certificateNumberForm.addEventListener('submit', event => {

        const valid = fields.length > 0
            && fields.every(field => field.label.trim() !== '');

        if (!valid) {
            event.preventDefault();
            updateButtons();
            return;
        }

        // Sync the latest component order and configuration.
        syncFormPayload();
    });

    function renderSavedFormats(formats) {
        savedList.innerHTML = '';

        const savedFormatCount = document.getElementById(
            'savedFormatCount'
        );

        if (savedFormatCount) {
            savedFormatCount.textContent = messages.formatCount.replace(
                ':count',
                String(formats.length)
            );
        }

        if (!formats.length) {
            savedList.innerHTML = `
                <div class="number-saved-empty">
                    ${escapeHtml(messages.noSavedFormats)}
                </div>
            `;

            return;
        }

        formats.forEach(format => {
            const item = document.createElement('div');

            item.className = 'number-saved-item';
            item.dataset.formatId = format.id;

            const labels = format.fields
                .map(field => field.label)
                .join(' / ');

            const details = messages.savedFormatDetails
                .replace(':count', String(format.fields.length))
                .replace(':labels', labels);

            item.innerHTML = `
                <button
                    type="button"
                    class="number-saved-item-apply"
                    aria-label="${escapeHtml(messages.applyFormat)}: ${escapeHtml(format.name)}"
                >
                    <span class="number-saved-item-icon">
                        ▤
                    </span>

                    <span class="number-saved-item-copy">
                        <strong>
                            ${escapeHtml(format.name)}
                        </strong>

                        <small>
                            ${escapeHtml(details)}
                        </small>
                    </span>
                </button>

                <button
                    type="button"
                    class="number-saved-item-delete"
                    aria-label="${escapeHtml(messages.deleteFormat)}: ${escapeHtml(format.name)}"
                    title="${escapeHtml(messages.deleteFormat)}"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <path d="M3 6h18"></path>
                        <path d="M8 6V4h8v2"></path>
                        <path d="m19 6-1 14H6L5 6"></path>
                        <path d="M10 11v5"></path>
                        <path d="M14 11v5"></path>
                    </svg>
                </button>
            `;

            // APPLY FORMAT
            item.querySelector('.number-saved-item-apply')
                .addEventListener('click', () => {
                    fields = format.fields.map(makeField);

                    formatName = format.name;
                    separator.value = format.separator || ' ';

                    renderFields();
                    saveDraft();

                    feedback.textContent = messages.formatApplied;
                    feedback.classList.remove('is-error');

                    setLibraryOpen(false);
                });

            // DELETE FORMAT
            item.querySelector('.number-saved-item-delete')
                .addEventListener('click', async () => {
                    const confirmed = window.confirm(
                        messages.confirmDeleteFormat.replace(
                            ':name',
                            format.name
                        )
                    );

                    if (!confirmed) return;

                    try {
                        const deleteUrl = @json(
                            route('certificate-number.formats.destroy', [
                                'format' => '__FORMAT_ID__'
                            ])
                        );

                        const response = await fetch(
                            deleteUrl.replace(
                                '__FORMAT_ID__',
                                encodeURIComponent(format.id)
                            ),
                            {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).content,
                                },
                            }
                        );

                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(
                                result.message || messages.deleteFormatFailed
                            );
                        }

                        savedFormats = savedFormats.filter(
                            saved => String(saved.id) !== String(format.id)
                        );

                        renderSavedFormats(savedFormats);

                        feedback.textContent = messages.formatDeleted;
                        feedback.classList.remove('is-error');

                    } catch (error) {
                        feedback.textContent = error.message;
                        feedback.classList.add('is-error');
                    }
                });

            savedList.appendChild(item);
        });
    }

    fieldsContainer.addEventListener('click', event => {
        const addTile = event.target.closest('#addFieldButton');

        if (!addTile) return;
        if (fields.length >= 12) return;

        fields.push(makeField());

        renderFields();
        saveDraft();
    });

    goArrangeButton.addEventListener('click', goToArrange);
    backButton.addEventListener('click', goToFields);

    separator.addEventListener('change', () => {
        renderPreview();
        renderSortable();
        saveDraft();
    });

    document.getElementById('savedFormatSearch').addEventListener('input', event => {
        const query = event.target.value.toLowerCase();

        [...savedList.children].forEach(item => {
            item.hidden = !item.textContent.toLowerCase().includes(query);
        });
    });


    const saveFormatModal = document.getElementById('saveFormatModal');
    const saveFormatModalForm = document.getElementById('saveFormatModalForm');
    const saveFormatNameInput = document.getElementById('saveFormatName');
    const saveFormatModalError = document.getElementById('saveFormatModalError');
    const confirmSaveFormatButton = document.getElementById('confirmSaveFormat');

    const saveFormatButton = document.getElementById('saveFormatButton');

    function openSaveFormatModal() {
        saveFormatModal.hidden = false;
        saveFormatModal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('number-save-modal-open');

        saveFormatNameInput.value = formatName !== messages.untitledFormat
            ? formatName
            : '';

        saveFormatModalError.hidden = true;
        saveFormatModalError.textContent = '';

        requestAnimationFrame(() => {
            saveFormatNameInput.focus();
        });
    }

    function closeSaveFormatModal(force = false) {
        // Prevent closing while saving, except after successful submission.
        if (confirmSaveFormatButton.disabled && !force) return;

        saveFormatModal.hidden = true;
        saveFormatModal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('number-save-modal-open');

        saveFormatButton.focus();
    }

    saveFormatButton.addEventListener('click', openSaveFormatModal);

    document.getElementById('closeSaveFormatModal')
        .addEventListener('click', closeSaveFormatModal);

    document.getElementById('cancelSaveFormat')
        .addEventListener('click', closeSaveFormatModal);

    saveFormatModal.querySelectorAll('[data-close-save-modal]')
        .forEach(element => {
            element.addEventListener('click', closeSaveFormatModal);
        });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !saveFormatModal.hidden) {
            closeSaveFormatModal();
        }
    });

    saveFormatModalForm.addEventListener('submit', async event => {
        event.preventDefault();

        const name = saveFormatNameInput.value.trim();

        if (!name) {
            saveFormatModalError.textContent = @json(__('Please enter a format name.'));
            saveFormatModalError.hidden = false;
            saveFormatNameInput.focus();
            return;
        }

        const payload = {
            name,
            separator: separator.value || ' ',
            fields: serializeFields(),
        };

        confirmSaveFormatButton.disabled = true;
        confirmSaveFormatButton.querySelector('span').textContent =
            @json(__('Saving...'));

        saveFormatModalError.hidden = true;

        try {
            const response = await fetch(
                @json(route('certificate-number.formats.store')),
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                    },
                    body: JSON.stringify(payload),
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || messages.saveFormatFailed);
            }

            const saved = result.format;
            savedFormats.unshift(saved);
            renderSavedFormats(savedFormats);

            // Close modal after successful save.
            closeSaveFormatModal(true);

            showFormatToast(
                messages.formatSavedTitle,
                messages.formatSavedDescription.replace(':name', saved.name)
            );

            feedback.textContent = '';
            feedback.classList.remove('is-error');

        } catch (error) {
            saveFormatModalError.textContent = error.message;
            saveFormatModalError.hidden = false;

        } finally {
            confirmSaveFormatButton.disabled = false;
            confirmSaveFormatButton.querySelector('span').textContent =
                @json(__('Save Format'));
        }
    });

    let savedFormats = @json($savedFormats->values());
    const hasDraft = restoreDraft();
    renderSavedFormats(savedFormats);
    renderFields();

    if (hasDraft && currentStage === 'arrange') {
        fieldsStage.hidden = true;
        arrangeStage.hidden = false;
        renderSortable();
        renderPreview();
    }
})();
</script>
</body>
</html>


