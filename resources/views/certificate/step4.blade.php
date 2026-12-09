
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Edit Certificate') }} | ProCert</title>
    @include('partials.favicon')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&family=Lato:ital,wght@0,400;0,700;1,400;1,700&family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Roboto:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Merriweather:ital,wght@0,400;0,700;1,400;1,700&family=Nunito:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&family=Raleway:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700;1,800&family=Oswald:wght@400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Roboto+Slab:wght@400;500;600;700&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Bebas+Neue&family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=Figtree:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&family=Libre+Baskerville:wght@400;700&family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Quicksand:wght@400;500;600;700&family=Rubik:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;500;600;700;800&family=Source+Serif+4:wght@400;500;600;700&family=Urbanist:wght@400;500;600;700;800&family=Work+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="app-shell">
        @include('partials.wizard-header', ['currentStep' => 4])

        <main class="edit-page" id="certificate-editor">
            <section class="editor-layout">

                {{-- =====================================================
                    APPLY TO ALL — GLOBAL EDITOR ACTION
                ===================================================== --}}
                <div
                    class="editor-global-actions"
                    id="applyAllContainer"
                    hidden
                >
                    <button
                        type="button"
                        class="editor-apply-button"
                        id="applyAllButton"
                        disabled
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
                            <path d="M16 3h5v5"/>
                            <path d="M21 3 13 11"/>
                            <path d="M8 7H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3"/>
                        </svg>

                        <span>{{ __('Apply to All') }}</span>
                    </button>
                </div>

                {{-- =====================================================
                    STEP 4 — UNIFIED EDITOR TOOLBAR
                ===================================================== --}}
                <div class="editor-toolbar" id="editorToolbar" role="toolbar">
                    <div class="editor-toolbar-group editor-toolbar-primary">
                        <button
                            type="button"
                            class="editor-toolbar-button"
                            id="addTextBox"
                            title="{{ __('Add Text Box') }}"
                        >
                            <span class="toolbar-icon">T</span>
                        </button>

                        <button
                            type="button"
                            class="editor-toolbar-button"
                            id="addImageButton"
                            title="{{ __('Add Image') }}"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="m21 15-5-5L5 21"/>
                                <path d="M12 13v6M9 16h6"/>
                            </svg>
                        </button>

                        <input
                            type="file"
                            id="imageUploadInput"
                            accept="image/png,image/jpeg,image/webp"
                            hidden
                        >
                    </div>

                    <span class="editor-toolbar-divider"></span>

                    <div class="editor-toolbar-group">
                        <button
                            type="button"
                            class="editor-toolbar-button"
                            id="undoButton"
                            title="{{ __('Undo') }}"
                            disabled
                        >
                            ↶
                        </button>

                        <button
                            type="button"
                            class="editor-toolbar-button"
                            id="redoButton"
                            title="{{ __('Redo') }}"
                            disabled
                        >
                            ↷
                        </button>
                    </div>

                    <span class="editor-toolbar-divider"></span>

                    {{-- CONTEXTUAL TEXT TOOLS --}}
                    <div id="textContextToolbar" class="editor-context-toolbar" hidden>
                        <div class="font-picker" id="fontPickerControl">
                            <input
                                type="text"
                                id="fontFamilySearch"
                                class="toolbar-font-search"
                                placeholder="{{ __('Search font') }}"
                                autocomplete="off"
                                role="combobox"
                                aria-expanded="false"
                                aria-controls="fontFamilyDropdown"
                            >

                            <button
                                type="button"
                                class="font-picker-toggle"
                                id="fontDropdownToggle"
                                aria-label="{{ __('Show font list') }}"
                                aria-expanded="false"
                            >
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>

                            <div
                                id="fontFamilyDropdown"
                                class="font-dropdown"
                                role="listbox"
                                hidden
                            ></div>
                        </div>

                        <span class="editor-toolbar-divider"></span>

                        <input
                            type="number"
                            id="fontSize"
                            class="toolbar-font-size"
                            min="8"
                            max="150"
                        >

                        <span class="editor-toolbar-divider"></span>

                        <div class="toolbar-color-control">
                            <input
                                type="color"
                                id="fontColorPicker"
                                value="#4042A4"
                                aria-label="{{ __('Text color') }}"
                            >
                            <input
                                type="text"
                                id="fontColor"
                                value="#4042A4"
                                maxlength="7"
                                placeholder="#4042A4"
                            >
                        </div>

                        <span class="editor-toolbar-divider"></span>

                        <button
                            type="button"
                            class="editor-toolbar-button style-toggle"
                            id="boldButton"
                            title="{{ __('Bold') }}"
                        >
                            <b>B</b>
                        </button>

                        <button
                            type="button"
                            class="editor-toolbar-button style-toggle"
                            id="italicButton"
                            title="{{ __('Italic') }}"
                        >
                            <i>I</i>
                        </button>

                        <button
                            type="button"
                            class="editor-toolbar-button style-toggle"
                            id="underlineButton"
                            title="{{ __('Underline') }}"
                        >
                            <u>U</u>
                        </button>

                        <button
                            type="button"
                            class="editor-toolbar-button"
                            id="caseToggleButton"
                            title="{{ __('Change letter case') }}"
                        >
                            Aa
                        </button>

                        <span class="editor-toolbar-divider"></span>

                        <button
                            type="button"
                            class="editor-toolbar-button alignment-button"
                            data-align="left"
                            title="{{ __('Align left') }}"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M4 6h16M4 10h10M4 14h16M4 18h10"/>
                            </svg>
                        </button>

                        <button
                            type="button"
                            class="editor-toolbar-button alignment-button"
                            data-align="center"
                            title="{{ __('Align center') }}"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M4 6h16M7 10h10M4 14h16M7 18h10"/>
                            </svg>
                        </button>

                        <button
                            type="button"
                            class="editor-toolbar-button alignment-button"
                            data-align="right"
                            title="{{ __('Align right') }}"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path d="M4 6h16M10 10h10M4 14h16M10 18h10"/>
                            </svg>
                        </button>

                        <button
                            type="button"
                            class="editor-danger-button"
                            id="deleteTextButton"
                            title="{{ __('Delete text') }}"
                            hidden
                        >
                            {{ __('Delete') }}
                        </button>
                    </div>

                    {{-- IMAGE CONTEXT TOOLS --}}
                    <div id="imageContextToolbar" class="editor-context-toolbar" hidden>
                        <button
                            type="button"
                            class="editor-toolbar-button image-tool-button"
                            id="cropImageButton"
                            title="{{ __('Crop') }}"
                            aria-label="{{ __('Crop image') }}"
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
                                <path d="M6 3v12a3 3 0 0 0 3 3h12"/>
                                <path d="M18 21V9a3 3 0 0 0-3-3H3"/>
                            </svg>
                        </button>

                        {{-- ROTATE LEFT --}}
                        <button
                            type="button"
                            class="editor-toolbar-button image-tool-button"
                            id="rotateImageLeftButton"
                            title="{{ __('Rotate left') }}"
                            aria-label="{{ __('Rotate image left') }}"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                {{-- Image object --}}
                                <rect x="9" y="10.5" width="8.5" height="8.5" rx="1.6"/>

                                {{-- Open rotation arrow --}}
                                <path d="M17.5 6.2A7.8 7.8 0 0 0 5.8 8.8"/>
                                <path d="M5.8 5.5v3.3h3.3"/>
                            </svg>
                        </button>

                        {{-- ROTATE RIGHT --}}
                        <button
                            type="button"
                            class="editor-toolbar-button image-tool-button"
                            id="rotateImageRightButton"
                            title="{{ __('Rotate right') }}"
                            aria-label="{{ __('Rotate image right') }}"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                {{-- Image object --}}
                                <rect x="6.5" y="10.5" width="8.5" height="8.5" rx="1.6"/>

                                {{-- Open rotation arrow --}}
                                <path d="M6.5 6.2A7.8 7.8 0 0 1 18.2 8.8"/>
                                <path d="M18.2 5.5v3.3h-3.3"/>
                            </svg>
                        </button>

                        <button
                            type="button"
                            class="editor-danger-button"
                            id="deleteImageButton"
                        >
                            {{ __('Delete') }}
                        </button>
                    </div>

                    <span class="editor-toolbar-spacer"></span>

                    <div class="editor-toolbar-group editor-zoom-controls">
                        <button
                            type="button"
                            class="editor-toolbar-button"
                            id="zoomOut"
                            aria-label="{{ __('Zoom out') }}"
                        >
                            −
                        </button>

                        <span class="editor-zoom-label" id="zoomLabel">100%</span>

                        <button
                            type="button"
                            class="editor-toolbar-button"
                            id="zoomIn"
                            aria-label="{{ __('Zoom in') }}"
                        >
                            ＋
                        </button>
                    </div>
                </div>

                {{-- PREVIEW --}}
                <div class="preview-panel">
                    <div class="preview-canvas" id="previewCanvas">
                        <div class="editor-ruler editor-ruler-horizontal" id="horizontalRuler"></div>
                        <div class="editor-ruler editor-ruler-vertical" id="verticalRuler"></div>

                        <div class="certificate-stage" id="certificateStage">
                            @if (str_starts_with($template['mime'], 'image/'))
                                <img
                                    src="{{ route('templates.preview') }}"
                                    alt="{{ __('Certificate Template') }}"
                                    id="templateImage"
                                >
                            @elseif ($template['mime'] === 'application/pdf')
                                <iframe
                                    src="{{ route('templates.preview') }}"
                                    title="{{ __('Certificate Template') }}"
                                ></iframe>
                            @endif

                            <div class="certificate-text recipient-name" id="nameElement"></div>
                            <div class="certificate-text certificate-number" id="numberElement"></div>
                            <div id="textBoxLayer"></div>
                            <div id="imageLayer"></div>
                        </div>

                        <div class="alignment-guides" id="alignmentGuides" aria-hidden="true">
                            <span class="alignment-guide alignment-guide-vertical" id="verticalGuide" hidden></span>
                            <span class="alignment-guide alignment-guide-horizontal" id="horizontalGuide" hidden></span>
                        </div>
                    </div>
                </div>

                {{-- RECIPIENT NAVIGATION --}}
                <div class="preview-navigation">
                    <button
                        type="button"
                        class="nav-button"
                        id="previousRecipient"
                        aria-label="{{ __('Previous recipient') }}"
                    >
                        ←
                    </button>

                    <strong id="pageIndicator">1 / {{ count($recipients) }}</strong>

                    <button
                        type="button"
                        class="nav-button"
                        id="nextRecipient"
                        aria-label="{{ __('Next recipient') }}"
                    >
                        →
                    </button>
                </div>

                {{-- EDITOR TOOLS --}}
                <aside class="editor-panel" id="editorPanel" aria-hidden="true">
                    <div class="editor-empty" hidden></div>
                </aside>

                <div class="status-message" id="statusMessage" role="status" aria-live="polite"></div>
            </section>

            {{-- =====================================================
                IMAGE CROP DIALOG
            ===================================================== --}}
            <div
                id="cropOverlay"
                class="crop-overlay"
                hidden
                role="presentation"
            >
                <section
                    class="crop-dialog"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="cropDialogTitle"
                >
                    <header class="crop-dialog-header">
                        <div>
                            <span class="crop-dialog-eyebrow">
                                {{ __('Image editing') }}
                            </span>

                            <h2 id="cropDialogTitle">
                                {{ __('Crop image') }}
                            </h2>
                        </div>

                        <button
                            type="button"
                            id="cancelCropButton"
                            class="crop-close-button"
                            aria-label="{{ __('Close crop editor') }}"
                        >
                            ×
                        </button>
                    </header>

                    <div class="crop-preview-viewport">
                        <div
                            class="crop-preview-stage"
                            id="cropPreviewStage"
                        >
                            <img
                                id="cropPreviewImage"
                                class="crop-preview-image"
                                alt="{{ __('Image crop preview') }}"
                                draggable="false"
                            >

                            <div
                                class="crop-selection"
                                id="cropSelection"
                            >
                                <span class="crop-handle nw" data-crop-handle="nw"></span>
                                <span class="crop-handle n" data-crop-handle="n"></span>
                                <span class="crop-handle ne" data-crop-handle="ne"></span>
                                <span class="crop-handle e" data-crop-handle="e"></span>
                                <span class="crop-handle se" data-crop-handle="se"></span>
                                <span class="crop-handle s" data-crop-handle="s"></span>
                                <span class="crop-handle sw" data-crop-handle="sw"></span>
                                <span class="crop-handle w" data-crop-handle="w"></span>
                            </div>
                        </div>
                    </div>

                    <footer class="crop-dialog-footer">
                        <button
                            type="button"
                            id="cancelCropFooterButton"
                            class="crop-cancel-button"
                        >
                            {{ __('Cancel') }}
                        </button>

                        <button
                            type="button"
                            id="applyCropButton"
                            class="crop-confirm-button"
                        >
                            {{ __('Apply') }}
                        </button>
                    </footer>
                </section>
            </div>

            {{-- =====================================================
                APPLY ALL CONFIRMATION DIALOG
            ===================================================== --}}
            <div
                class="apply-all-modal"
                id="applyAllModal"
                hidden
            >
                <section
                    class="apply-all-dialog"
                    role="alertdialog"
                    aria-modal="true"
                    aria-labelledby="applyAllDialogTitle"
                    aria-describedby="applyAllDialogDescription"
                >
                    <button
                        type="button"
                        class="apply-all-close"
                        id="closeApplyAllModal"
                        aria-label="{{ __('Close') }}"
                    >
                        ×
                    </button>

                    <div class="apply-all-dialog-icon">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M16 3h5v5"/>
                            <path d="M21 3 13 11"/>
                            <path d="M8 7H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-3"/>
                        </svg>
                    </div>

                    <div class="apply-all-dialog-content">
                        <span class="apply-all-eyebrow">
                            ProCert Editor
                        </span>

                        <h2 id="applyAllDialogTitle">
                            {{ __('Apply to all certificates?') }}
                        </h2>

                        <p id="applyAllDialogDescription">
                            {{ __('Your text formatting, custom text layout, and image changes will be shared across all recipient certificates. Recipient names and certificate numbers will remain individual.') }}
                        </p>

                        <div class="apply-all-recipient-count">
                            <span>{{ __('Total recipients') }}</span>
                            <strong id="applyAllRecipientCount">0</strong>
                        </div>
                    </div>

                    <div class="apply-all-dialog-actions">
                        <button
                            type="button"
                            class="apply-all-cancel"
                            id="cancelApplyAllButton"
                        >
                            {{ __('Cancel') }}
                        </button>

                        <button
                            type="button"
                            class="apply-all-confirm"
                            id="confirmApplyAllButton"
                        >
                            {{ __('Apply changes') }}
                        </button>
                    </div>
                </section>
            </div>

            <div class="editor-page-navigation">
                <div class="editor-navigation">
                    {{-- BACK --}}
                    <a
                        href="{{ route('certificate-number.index', ['back' => 1]) }}"
                        class="action-button editor-nav-button editor-nav-back"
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
                            <path d="M19 12H5"></path>
                            <path d="m12 19-7-7 7-7"></path>
                        </svg>

                        <span>{{ __('Back') }}</span>
                    </a>

                    {{-- CONTINUE --}}
                    <button
                        type="button"
                        class="action-button primary-button editor-nav-button editor-nav-continue"
                        id="saveButton"
                    >
                        <span class="editor-nav-label">
                            {{ __('Continue') }}
                        </span>

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M5 12h14"></path>
                            <path d="m13 6 6 6-6 6"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <form id="saveForm" method="POST" action="{{ route('certificate-edit.save') }}" hidden>
                @csrf
            </form>
        </main>
    </div>

    @php
        $editorMessages = [
            // General editor
            'text' => __('Text'),
            'fontNotFound' => __('No fonts found'),
            'limit' => __('You can add up to 50 text boxes.'),
            'newText' => __('Type text here'),

            // Image
            'imageAlt' => __('Certificate image'),
            'resizeImage' => __('Drag to resize'),

            // Text interaction
            'resizeText' => __('Drag to resize text'),

            'invalidImageFormat' => __('Image format must be PNG, JPG, or WebP.'),
            'imageTooLarge' => __('Maximum image size is 3 MB.'),
            'imageReadFailed' => __('Failed to read the image file. Please try again.'),
            'confirmDeleteImage' => __('Delete this image?'),

            // Apply settings
            'applied' => __('Settings applied to all certificates.'),
            'confirmApplyAll' => __('Apply this element settings to all certificates?'),
            'synced' => __('Text boxes synced across all certificates.'),
            'separate' => __('Text boxes can be edited separately for each certificate.'),

            // Save
            'saving' => __('Saving...'),
            'continue' => __('Continue'),
            'failed' => __('Failed to save changes.'),
            'saveSuccess' => __('Certificate changes saved successfully.'),
        ];

        $monthNames = [
            1 => __('January'),
            2 => __('February'),
            3 => __('March'),
            4 => __('April'),
            5 => __('May'),
            6 => __('June'),
            7 => __('July'),
            8 => __('August'),
            9 => __('September'),
            10 => __('October'),
            11 => __('November'),
            12 => __('December'),
        ];
    @endphp

    <script>
        const recipients = @json($recipients);
        const numberSettings = @json($numberSettings);
        const rawSavedSettings = @json($editSettings);

        const savedSettings = rawSavedSettings && typeof rawSavedSettings === 'object'
            && !Array.isArray(rawSavedSettings)
            ? rawSavedSettings
            : {};

        const editorMessages = {{ \Illuminate\Support\Js::from($editorMessages) }};

        const romanMonths = {
            1: 'I', 2: 'II', 3: 'III', 4: 'IV',
            5: 'V', 6: 'VI', 7: 'VII', 8: 'VIII',
            9: 'IX', 10: 'X', 11: 'XI', 12: 'XII'
        };

        const defaultNameStyle = {
            font_family: 'Manrope',
            font_size: 24,
            color: '#4042A4',
            alignment: 'center',
            bold: true,
            italic: false,
            underline: false,
            x: 50,
            y: 50,
            text_transform: 'none'
        };

        const defaultNumberStyle = {
            ...defaultNameStyle,
            font_size: 14,
            bold: false,
            y: 70
        };

        const defaultTextBoxStyle = {
            ...defaultNameStyle,
            bold: false,
            y: 80,
            text_transform: 'none'
        };

        const defaultGlobalSettings = {
            name: { ...defaultNameStyle },
            number: { ...defaultNumberStyle },
            textBoxes: [],
            imageBoxes: []
        };

        const savedGlobalSettings = savedSettings.global;

        const normalizedGlobalSettings = savedGlobalSettings
            && typeof savedGlobalSettings === 'object'
            && !Array.isArray(savedGlobalSettings)
            ? savedGlobalSettings
            : {};

        const savedIndividualSettings = savedSettings.individual;

        const normalizedIndividualSettings = savedIndividualSettings
            && typeof savedIndividualSettings === 'object'
            && !Array.isArray(savedIndividualSettings)
            ? savedIndividualSettings
            : {};

        const settings = {
            global: {
                ...defaultGlobalSettings,
                ...normalizedGlobalSettings,
                name: {
                    ...defaultNameStyle,
                    ...(normalizedGlobalSettings.name && typeof normalizedGlobalSettings.name === 'object'
                        ? normalizedGlobalSettings.name
                        : {})
                },
                number: {
                    ...defaultNumberStyle,
                    ...(normalizedGlobalSettings.number && typeof normalizedGlobalSettings.number === 'object'
                        ? normalizedGlobalSettings.number
                        : {})
                },
                textBoxes: Array.isArray(normalizedGlobalSettings.textBoxes)
                    ? normalizedGlobalSettings.textBoxes
                    : [],
                imageBoxes: Array.isArray(normalizedGlobalSettings.imageBoxes)
                    ? normalizedGlobalSettings.imageBoxes
                    : []
            },
            individual: { ...normalizedIndividualSettings },
            syncTextBoxes: savedSettings.syncTextBoxes === true
        };

        settings.global.textBoxes = Array.isArray(settings.global.textBoxes)
            ? settings.global.textBoxes
            : [];

        settings.global.imageBoxes = Array.isArray(settings.global.imageBoxes)
            ? settings.global.imageBoxes
            : [];

        recipients.forEach((_, index) => {
            settings.individual[index] ??= {};

            if (!Array.isArray(settings.individual[index].textBoxes)) {
                settings.individual[index].textBoxes = JSON.parse(
                    JSON.stringify(settings.global.textBoxes)
                );
            }
        });

        // =====================================================
        // EDITOR STATE
        // =====================================================

        let currentIndex = 0;
        let selectedElement = null;
        let selectedImageId = null;

        /*
         * Stores selected objects using these keys:
         * text:name
         * text:number
         * text:text-xxxx
         * image:image-xxxx
         */
        let selectedObjects = [];

        // =====================================================
        // PENDING APPLY-ALL CHANGES
        // =====================================================

        const pendingApplyAllChanges = new Set();

        // =====================================================
        // TRACK APPLY-ALL CHANGES
        // =====================================================

        function markApplyAllChange(change) {
            pendingApplyAllChanges.add(change);

            const applyAllButton = document.getElementById('applyAllButton');
            const applyAllContainer = document.getElementById('applyAllContainer');

            if (applyAllContainer) {
                applyAllContainer.hidden = recipients.length <= 1;
            }

            if (applyAllButton) {
                applyAllButton.disabled =
                    recipients.length <= 1 ||
                    pendingApplyAllChanges.size === 0;
            }
        }

        // =====================================================
        // EDITOR ZOOM STATE
        // =====================================================

        let zoom = 1;

        // Object interaction: move, text resize, or image resize.
        let objectInteraction = null;

        // Canvas interaction: marquee selection or pan.
        let canvasGesture = null;

        let selectionMarquee = null;
        let spacePressed = false;
        let suppressNextCanvasClick = false;

        let undoStack = [];
        let redoStack = [];

        const nameElement = document.getElementById('nameElement');
        const numberElement = document.getElementById('numberElement');

        nameElement.addEventListener('dblclick', () => {
            beginInlineTextEditing(nameElement, 'name');
        });

        nameElement.addEventListener('blur', () => {
            finishInlineTextEditing(nameElement, 'name');
        });

        nameElement.addEventListener('keydown', event => {
            if (!nameElement.isContentEditable) return;

            if (event.key === 'Enter') {
                event.preventDefault();
                event.stopImmediatePropagation();
                nameElement.blur();
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                event.stopImmediatePropagation();
                nameElement.blur();
            }
        });

        const stage = document.getElementById('certificateStage');
        const textBoxLayer = document.getElementById('textBoxLayer');
        const imageLayer = document.getElementById('imageLayer');

        const previewCanvas = document.getElementById('previewCanvas');
        const verticalGuide = document.getElementById('verticalGuide');
        const horizontalGuide = document.getElementById('horizontalGuide');

        const emptySelection = document.querySelector('.editor-empty');
        const applyAllButton = document.getElementById('applyAllButton');

        const applyAllContainer = document.getElementById(
            'applyAllContainer'
        );

        const editorPanel = document.getElementById('editorPanel');

        // =====================================================
        // CANVAS ZOOM + FIT TO WORKSPACE
        // =====================================================

        const zoomInButton = document.getElementById('zoomIn');
        const zoomOutButton = document.getElementById('zoomOut');
        const zoomLabel = document.getElementById('zoomLabel');

        const MIN_EDITOR_ZOOM = 0.5;
        const MAX_EDITOR_ZOOM = 2;
        const EDITOR_ZOOM_STEP = 0.1;

        function updateZoomControls() {
            zoomLabel.textContent = `${Math.round(zoom * 100)}%`;

            zoomOutButton.disabled = zoom <= MIN_EDITOR_ZOOM;
            zoomInButton.disabled = zoom >= MAX_EDITOR_ZOOM;
        }

        function fitCertificateToWorkspace(resetZoom = false) {
            const canvasStyle = getComputedStyle(previewCanvas);

            const horizontalPadding =
                parseFloat(canvasStyle.paddingLeft) +
                parseFloat(canvasStyle.paddingRight);

            const verticalPadding =
                parseFloat(canvasStyle.paddingTop) +
                parseFloat(canvasStyle.paddingBottom);

            const availableWidth =
                previewCanvas.clientWidth - horizontalPadding - 16;

            const availableHeight =
                previewCanvas.clientHeight - verticalPadding - 16;

            const templateImage = stage.querySelector('#templateImage');

            let aspectRatio = 1.414;

            if (templateImage) {
                if (!templateImage.complete || !templateImage.naturalWidth) {
                    return;
                }

                aspectRatio =
                    templateImage.naturalWidth / templateImage.naturalHeight;
            }

            const fittedWidth = Math.min(
                1200,
                availableWidth,
                availableHeight * aspectRatio
            );

            if (fittedWidth <= 0) return;

            stage.style.width = `${fittedWidth}px`;

            if (resetZoom) {
                zoom = 1;
            }

            stage.style.zoom = String(zoom);

            updateZoomControls();
        }

        function setEditorZoom(nextZoom) {
            zoom = Math.min(
                MAX_EDITOR_ZOOM,
                Math.max(
                    MIN_EDITOR_ZOOM,
                    Math.round(nextZoom * 10) / 10
                )
            );

            stage.style.zoom = String(zoom);

            updateZoomControls();
        }

        zoomInButton.addEventListener('click', () => {
            setEditorZoom(zoom + EDITOR_ZOOM_STEP);
        });

        zoomOutButton.addEventListener('click', () => {
            setEditorZoom(zoom - EDITOR_ZOOM_STEP);
        });

        const initialTemplateImage = stage.querySelector('#templateImage');

        if (initialTemplateImage) {
            if (
                initialTemplateImage.complete &&
                initialTemplateImage.naturalWidth > 0
            ) {
                fitCertificateToWorkspace(true);
            } else {
                initialTemplateImage.addEventListener(
                    'load',
                    () => fitCertificateToWorkspace(true),
                    { once: true }
                );
            }
        } else {
            const pdfFrame = stage.querySelector('iframe');

            if (pdfFrame) {
                pdfFrame.addEventListener(
                    'load',
                    () => fitCertificateToWorkspace(true),
                    { once: true }
                );
            }

            requestAnimationFrame(() => {
                fitCertificateToWorkspace(true);
            });
        }

        window.addEventListener('resize', () => {
            fitCertificateToWorkspace(false);
        });

        updateZoomControls();

    // =====================================================
    // TEXT TOOLBAR ELEMENTS
    // =====================================================

    const fontFamilySearch = document.getElementById('fontFamilySearch');
    const fontSize = document.getElementById('fontSize');

    const fontColor = document.getElementById('fontColor');
    const fontColorPicker = document.getElementById('fontColorPicker');

    const fontPickerControl = document.getElementById('fontPickerControl');
    const fontDropdownToggle = document.getElementById('fontDropdownToggle');
    const fontFamilyDropdown = document.getElementById('fontFamilyDropdown');

    const FONT_OPTIONS = [
        'Manrope',
        'Poppins',
        'Montserrat',
        'Lato',
        'Open Sans',
        'Roboto',
        'Nunito',
        'Raleway',
        'Oswald',
        'Playfair Display',
        'Merriweather',
        'Lora',
        'Roboto Slab',
        'DM Sans',
        'Inter',
        'Work Sans',
        'Figtree',
        'Plus Jakarta Sans',
        'Rubik',
        'Quicksand',
        'Source Sans 3',
        'Source Serif 4',
        'Libre Baskerville',
        'Cormorant Garamond',
        'Cinzel',
        'Bebas Neue',
        'Archivo',
        'Outfit',
        'Urbanist',
        'Georgia',
        'Arial',
        'Times New Roman'
    ];

    // Keep the dropdown outside the horizontally scrollable toolbar.
    document.body.appendChild(fontFamilyDropdown);

    function positionFontDropdown() {
        const rect = fontPickerControl.getBoundingClientRect();

        const width = Math.max(220, rect.width);
        const left = Math.max(
            8,
            Math.min(rect.left, window.innerWidth - width - 8)
        );

        const spaceBelow = window.innerHeight - rect.bottom - 12;
        const spaceAbove = rect.top - 12;

        const maxHeight = Math.min(
            360,
            Math.max(spaceBelow, spaceAbove)
        );

        const openAbove = spaceBelow < 180 && spaceAbove > spaceBelow;

        const top = openAbove
            ? Math.max(8, rect.top - maxHeight - 6)
            : rect.bottom + 6;

        fontFamilyDropdown.style.position = 'fixed';
        fontFamilyDropdown.style.left = `${left}px`;
        fontFamilyDropdown.style.top = `${top}px`;
        fontFamilyDropdown.style.width = `${width}px`;
        fontFamilyDropdown.style.maxHeight = `${Math.max(120, maxHeight)}px`;
    }

    function closeFontDropdown() {
        fontFamilyDropdown.hidden = true;

        fontFamilySearch.setAttribute('aria-expanded', 'false');
        fontDropdownToggle.setAttribute('aria-expanded', 'false');
    }

    function selectFont(fontName) {
        if (!selectedElement || !fontName) return;

        fontFamilySearch.value = fontName;

        updateCurrentStyle('font_family', fontName);

        closeFontDropdown();
    }

    function renderFontOptions(query = '') {
        const normalizedQuery = query.trim().toLowerCase();

        const filteredFonts = FONT_OPTIONS.filter(font =>
            font.toLowerCase().includes(normalizedQuery)
        );

        fontFamilyDropdown.replaceChildren();

        if (filteredFonts.length === 0) {
            const empty = document.createElement('div');

            empty.className = 'font-dropdown-empty';
            empty.textContent = editorMessages.fontNotFound;

            fontFamilyDropdown.appendChild(empty);
            return;
        }

        filteredFonts.forEach(font => {
            const option = document.createElement('button');

            option.type = 'button';
            option.className = 'font-dropdown-option';
            option.setAttribute('role', 'option');
            option.textContent = font;

            option.style.fontFamily = `"${font}", sans-serif`;

            option.addEventListener('pointerdown', event => {
                event.preventDefault();
            });

            option.addEventListener('click', () => {
                selectFont(font);
            });

            fontFamilyDropdown.appendChild(option);
        });
    }

    function openFontDropdown(showAll = true) {
        renderFontOptions(showAll ? '' : fontFamilySearch.value);

        fontFamilyDropdown.hidden = false;

        fontFamilySearch.setAttribute('aria-expanded', 'true');
        fontDropdownToggle.setAttribute('aria-expanded', 'true');

        positionFontDropdown();
    }

    fontFamilySearch.addEventListener('focus', () => {
        openFontDropdown(true);
    });

    fontFamilySearch.addEventListener('input', () => {
        openFontDropdown(false);
    });

    fontFamilySearch.addEventListener('change', () => {
        const value = fontFamilySearch.value.trim();

        if (!value || !selectedElement) return;

        const currentFont = getStyle(selectedElement).font_family;

        if (value !== currentFont && FONT_OPTIONS.includes(value)) {
            updateCurrentStyle('font_family', value);
        }
    });

    fontFamilySearch.addEventListener('keydown', event => {
        if (event.key === 'ArrowDown') {
            event.preventDefault();

            if (fontFamilyDropdown.hidden) {
                openFontDropdown(true);
            }

            fontFamilyDropdown
                .querySelector('.font-dropdown-option')
                ?.focus();
        }

        if (event.key === 'Enter') {
            const firstOption = fontFamilyDropdown.querySelector(
                '.font-dropdown-option'
            );

            if (firstOption && !fontFamilyDropdown.hidden) {
                event.preventDefault();
                firstOption.click();
            }
        }

        if (event.key === 'Escape') {
            closeFontDropdown();
        }
    });

    fontDropdownToggle.addEventListener('click', () => {
        if (fontFamilyDropdown.hidden) {
            openFontDropdown(true);
        } else {
            closeFontDropdown();
        }
    });

    document.addEventListener('pointerdown', event => {
        if (
            fontPickerControl.contains(event.target) ||
            fontFamilyDropdown.contains(event.target)
        ) {
            return;
        }

        closeFontDropdown();
    });

    window.addEventListener('resize', () => {
        if (!fontFamilyDropdown.hidden) {
            positionFontDropdown();
        }
    });

    window.addEventListener('scroll', () => {
        if (!fontFamilyDropdown.hidden) {
            positionFontDropdown();
        }
    }, true);

    // =====================================================
    // HEX COLOR CONTROL
    // =====================================================

    function normalizeHexColor(value) {
        const hex = value.trim();

        return /^#[0-9A-Fa-f]{6}$/.test(hex)
            ? hex.toUpperCase()
            : null;
    }

    fontColor.addEventListener('change', event => {
        if (!selectedElement) return;

        const color = normalizeHexColor(event.target.value);

        if (!color) {
            fontColor.value = getStyle(selectedElement).color;
            return;
        }

        fontColor.value = color;
        fontColorPicker.value = color;

        updateCurrentStyle('color', color);
    });

    fontColorPicker.addEventListener('change', event => {
        if (!selectedElement) return;

        const color = event.target.value.toUpperCase();

        fontColor.value = color;

        updateCurrentStyle('color', color);
    });

    function getTextBoxes(index = currentIndex) {
        return settings.syncTextBoxes
            ? settings.global.textBoxes
            : (settings.individual[index]?.textBoxes ?? []);
    }

    function setCurrentTextBoxes(textBoxes) {
        if (settings.syncTextBoxes) {
            settings.global.textBoxes = textBoxes;
        } else {
            settings.individual[currentIndex] ??= {};
            settings.individual[currentIndex].textBoxes = textBoxes;
        }

        markApplyAllChange('textBoxes');
    }

    // NOMOR SERTIFIKAT
    function buildNumber(recipientIndex = currentIndex) {
        const fields = Array.isArray(numberSettings.fields)
            ? numberSettings.fields
            : [];

        if (!fields.length) return '';

        const today = new Date();
        const globalMonth = Number(numberSettings.month);
        const globalYear = Number(numberSettings.year);

        function toRoman(number) {
            const map = [
                [1000, 'M'], [900, 'CM'], [500, 'D'], [400, 'CD'],
                [100, 'C'], [90, 'XC'], [50, 'L'], [40, 'XL'],
                [10, 'X'], [9, 'IX'], [5, 'V'], [4, 'IV'], [1, 'I'],
            ];

            if (!Number.isInteger(number) || number < 1 || number > 3999) {
                return String(number);
            }

            let result = '';

            for (const [value, symbol] of map) {
                while (number >= value) {
                    result += symbol;
                    number -= value;
                }
            }

            return result;
        }

        function formatNumber(value, style, padding = 3) {
            if (style === 'padded') {
                return String(value).padStart(padding, '0');
            }

            if (style === 'roman_upper' || style === 'roman_lower') {
                const roman = toRoman(value);

                return style === 'roman_lower'
                    ? roman.toLowerCase()
                    : roman;
            }

            return String(value);
        }

        function ordinal(value) {
            const lastTwo = value % 100;

            if (lastTwo >= 11 && lastTwo <= 13) {
                return `${value}th`;
            }

            return `${value}${({1:'st',2:'nd',3:'rd'}[value % 10] || 'th')}`;
        }

        const values = fields.map(field => {
            const config = field.config || {};

            switch (field.type) {
                case 'text':
                case 'code':
                    return String(config.value ?? field.value ?? '');

                case 'number': {
                    const number = Number(config.start || 1) + recipientIndex;

                    return formatNumber(
                        number,
                        config.style || 'plain',
                        Number(config.padding || 3)
                    );
                }

                case 'month': {
                    const month = config.mode === 'auto'
                        ? globalMonth
                        : Number(config.month);

                    if (config.style === 'roman_upper') {
                        return romanMonths[month] || '';
                    }

                    if (config.style === 'roman_lower') {
                        return (romanMonths[month] || '').toLowerCase();
                    }

                    if (config.style === 'month_name') {
                        return monthNames[month - 1] || '';
                    }

                    return String(month);
                }

                case 'date': {
                    const day = config.mode === 'auto'
                        ? today.getDate()
                        : Number(config.date);

                    if (!day) return '';

                    if (config.style === 'ordinal') {
                        return ordinal(day);
                    }

                    if (config.style === 'padded') {
                        return String(day).padStart(2, '0');
                    }

                    return String(day);
                }

                case 'year':
                    return String(
                        config.mode === 'auto'
                            ? globalYear
                            : config.year
                    );

                // Legacy compatibility
                case 'roman_month':
                    return romanMonths[globalMonth] || '';

                case 'month_name':
                    return monthNames[globalMonth - 1] || '';

                default:
                    return String(config.value ?? field.value ?? '');
            }
        });

        return values.join(numberSettings.separator || '/');
    }

    // STYLE ELEMENT
    function getStyle(element) {
        const textBox = getTextBoxes().find(item => item.id === element);
        const style = textBox
            ?? settings.individual[currentIndex]?.[element]
            ?? settings.global[element];

        return {
            ...style,
            bold: style.bold === true || style.bold === 1 || style.bold === '1' || style.bold === 'true',
            italic: style.italic === true || style.italic === 1 || style.italic === '1' || style.italic === 'true',
            underline: style.underline === true || style.underline === 1 || style.underline === '1' || style.underline === 'true'
        };
    }

    function setStyle(element, style) {
        const textBox = getTextBoxes().find(
            item => item.id === element
        );

        if (textBox) {
            Object.assign(textBox, style);

            markApplyAllChange('textBoxes');

            return;
        }

        settings.individual[currentIndex] ??= {};

        settings.individual[currentIndex][element] = {
            ...style
        };

        markApplyAllChange(`style:${element}`);
    }

    function renderElement(element, style, content) {
        if (!element) return;

        if (!element.isContentEditable) {
            element.textContent = content ?? '';
        }

        element.style.left = `${style.x}%`;
        element.style.top = `${style.y}%`;
        element.style.fontFamily = `"${style.font_family}", sans-serif`;
        element.style.fontSize = `${style.font_size}px`;
        element.style.color = style.color;
        element.style.fontWeight = style.bold ? '700' : '400';
        element.style.fontStyle = style.italic ? 'italic' : 'normal';
        element.style.textDecoration = style.underline ? 'underline' : 'none';
        element.style.textAlign = style.alignment;
        element.style.textTransform = style.text_transform || 'none';
        element.style.fontSynthesis = 'style';
    }

    // =====================================================
    // SELECTION HELPERS
    // =====================================================

    function textSelectionKey(id) {
        return `text:${id}`;
    }

    function imageSelectionKey(id) {
        return `image:${id}`;
    }

    function isTextSelected(id) {
        return selectedObjects.includes(textSelectionKey(id))
            || selectedElement === id;
    }

    function isImageSelected(id) {
        return selectedObjects.includes(imageSelectionKey(id))
            || selectedImageId === id;
    }

    function syncPrimarySelection() {
        selectedElement = null;
        selectedImageId = null;

        // A property panel is only available for a single selection.
        if (selectedObjects.length !== 1) {
            return;
        }

        const [kind, ...idParts] = selectedObjects[0].split(':');
        const id = idParts.join(':');

        if (kind === 'text') {
            selectedElement = id;
        }

        if (kind === 'image') {
            selectedImageId = id;
        }
    }

    function selectSingleObject(kind, id) {
        selectedObjects = [
            kind === 'image'
                ? imageSelectionKey(id)
                : textSelectionKey(id)
        ];

        syncPrimarySelection();
    }

    function toggleSelectedObject(key) {
        const index = selectedObjects.indexOf(key);

        if (index >= 0) {
            selectedObjects.splice(index, 1);
        } else {
            selectedObjects.push(key);
        }

        syncPrimarySelection();

        return selectedObjects.includes(key);
    }

    // =====================================================
    // TEXT SELECTION ELEMENTS
    // =====================================================

    const textResizeDirections = [
        'nw',
        'ne',
        'se',
        'sw'
    ];

    function getTextElementById(id) {
        if (id === 'name') {
            return nameElement;
        }

        if (id === 'number') {
            return numberElement;
        }

        return [...textBoxLayer.children].find(
            element => element.dataset.textBoxId === id
        ) || null;
    }

    function renderTextSelectionHandles() {
        const textElements = [
            nameElement,
            numberElement,
            ...textBoxLayer.querySelectorAll('.certificate-text')
        ];

        textElements.forEach(element => {
            if (!element) return;
            if (element.isContentEditable) return;

            element.querySelectorAll('.text-resize-handle')
                .forEach(handle => handle.remove());

            const id = element.dataset.elementKey;

            if (
                selectedObjects.length !== 1 ||
                !id ||
                selectedElement !== id
            ) {
                return;
            }

            textResizeDirections.forEach(direction => {
                const handle = document.createElement('span');

                handle.className =
                    `text-resize-handle handle-${direction}`;

                handle.dataset.direction = direction;

                handle.title = editorMessages.resizeText;
                handle.setAttribute(
                    'aria-label',
                    editorMessages.resizeText
                );

                handle.setAttribute('role', 'button');
                handle.tabIndex = 0;

                element.appendChild(handle);
            });
        });
    }

    // =====================================================
    // DIRECT CANVAS TEXT EDITING
    // =====================================================

    function beginInlineTextEditing(element, id, recordHistory = true) {
        if (!element || id === 'number') return;

        const textBox = getTextBoxes().find(
            item => item.id === id
        );

        if (id !== 'name' && !textBox) return;

        if (selectedElement !== id) {
            selectSingleObject('text', id);
            render();

            element = getTextElementById(id) || element;
        }

        if (recordHistory) {
            saveHistory();
        }

        // Remove resize handles before entering content-edit mode.
        element.querySelectorAll('.text-resize-handle')
            .forEach(handle => handle.remove());

        element.contentEditable = 'true';
        element.classList.add('is-editing');
        element.setAttribute('role', 'textbox');

        element.focus();

        const selection = window.getSelection();
        const range = document.createRange();

        range.selectNodeContents(element);

        selection.removeAllRanges();
        selection.addRange(range);
    }

    function finishInlineTextEditing(element, id, refresh = true) {
        if (!element || !element.isContentEditable) return;

        const value = element.innerText.replace(/\r\n/g, '\n');

        element.contentEditable = 'false';
        element.classList.remove('is-editing');
        element.setAttribute('role', 'button');

        if (id === 'name') {
            recipients[currentIndex].name = value;
        } else {
            const textBoxes = getTextBoxes();

            const textBox = textBoxes.find(
                item => item.id === id
            );

            if (textBox) {
                textBox.content = value;
                setCurrentTextBoxes(textBoxes);
            }
        }

        if (refresh) {
            render();
        } else {
            element.blur();
        }
    }

    // =====================================================
    // FINISH INLINE EDITING ON OUTSIDE CLICK
    // =====================================================

    document.addEventListener('pointerdown', event => {
        const editingElement = document.querySelector(
            '#certificate-editor .certificate-text[contenteditable="true"]'
        );

        if (!editingElement) return;

        // Keep editing active when interacting with the same text.
        if (editingElement.contains(event.target)) {
            return;
        }

        editingElement.blur();
    }, true);

    function renderTextBoxes() {
        const textBoxes = getTextBoxes();
        const textBoxIds = textBoxes.map(textBox => textBox.id);

        // Remove elements that no longer exist.
        [...textBoxLayer.children].forEach(element => {
            if (!textBoxIds.includes(element.dataset.textBoxId)) {
                element.remove();
            }
        });

        textBoxes.forEach((textBox, index) => {
            let element = [...textBoxLayer.children].find(
                child => child.dataset.textBoxId === textBox.id
            );

            if (!element) {
                element = document.createElement('div');

                element.className = 'certificate-text';
                element.dataset.textBoxId = textBox.id;
                element.dataset.elementKey = textBox.id;

                element.tabIndex = 0;
                element.setAttribute('role', 'button');

                // Finish inline editing and start dragging the selected text.
                element.addEventListener('pointerdown', event => {
                    if (element.isContentEditable) {
                        finishInlineTextEditing(
                            element,
                            textBox.id,
                            false
                        );
                    }

                    startDrag(event);
                });

                // Double-click starts inline editing.
                element.addEventListener('dblclick', () => {
                    beginInlineTextEditing(element, textBox.id);
                });

                // Save edits when focus leaves the text.
                element.addEventListener('blur', () => {
                    finishInlineTextEditing(element, textBox.id);
                });

                // Keyboard behavior.
                element.addEventListener('keydown', event => {
                    if (element.isContentEditable) {
                        if (event.key === 'Enter' && !event.shiftKey) {
                            event.preventDefault();
                            event.stopImmediatePropagation();

                            element.blur();
                        }

                        if (event.key === 'Escape') {
                            event.preventDefault();
                            event.stopImmediatePropagation();

                            element.blur();
                        }

                        return;
                    }

                    if (event.key !== 'Enter' && event.key !== ' ') {
                        return;
                    }

                    event.preventDefault();

                    selectSingleObject('text', textBox.id);
                    render();
                });

                element.addEventListener('pointermove', moveDrag);
                element.addEventListener('pointerup', endDrag);
                element.addEventListener('pointercancel', endDrag);

                textBoxLayer.appendChild(element);
            }

            renderElement(
                element,
                getStyle(textBox.id),
                textBox.content
            );

            element.classList.toggle(
                'selected',
                isTextSelected(textBox.id)
            );

            element.classList.toggle(
                'multi-selected',
                selectedObjects.length > 1 &&
                isTextSelected(textBox.id)
            );
        });
    }

    function renderImageBoxes() {
        const boxes = settings.global.imageBoxes;

        const validIds = boxes.map(box => box.id);

        // Remove deleted image elements.
        [...imageLayer.children].forEach(node => {
            if (!validIds.includes(node.dataset.imageBoxId)) {
                node.remove();
            }
        });

        boxes.forEach(box => {
            let wrapper = [...imageLayer.children].find(
                node => node.dataset.imageBoxId === box.id
            );

            if (!wrapper) {
                wrapper = document.createElement('div');

                wrapper.className = 'image-box-wrapper';
                wrapper.dataset.imageBoxId = box.id;

                wrapper.tabIndex = 0;
                wrapper.setAttribute('role', 'button');

                const img = document.createElement('img');

                img.alt = box.name || editorMessages.imageAlt;

                const handle = document.createElement('span');

                handle.className = 'image-resize-handle';
                handle.title = editorMessages.resizeImage;

                handle.setAttribute(
                    'aria-label',
                    editorMessages.resizeImage
                );

                wrapper.append(img, handle);

                wrapper.addEventListener(
                    'pointerdown',
                    startImageInteraction
                );

                wrapper.addEventListener(
                    'pointermove',
                    moveImageInteraction
                );

                wrapper.addEventListener(
                    'pointerup',
                    endImageInteraction
                );

                wrapper.addEventListener(
                    'pointercancel',
                    endImageInteraction
                );

                wrapper.addEventListener('keydown', event => {
                    if (
                        event.key !== 'Enter' &&
                        event.key !== ' '
                    ) {
                        return;
                    }

                    event.preventDefault();

                    selectSingleObject('image', box.id);
                    render();
                });

                imageLayer.appendChild(wrapper);
            }

            const img = wrapper.querySelector('img');

            if (img.src !== box.src) {
                img.src = box.src;
            }

            wrapper.style.left = `${box.x}%`;
            wrapper.style.top = `${box.y}%`;
            wrapper.style.width = `${box.width}%`;
            wrapper.style.height = `${box.height}%`;

            wrapper.classList.toggle(
                'selected',
                isImageSelected(box.id)
            );

            wrapper.classList.toggle(
                'multi-selected',
                selectedObjects.length > 1 &&
                isImageSelected(box.id)
            );
        });
    }

    function loadImageFile(file) {
        if (!file) return;

        if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
            alert(editorMessages.invalidImageFormat);
            return;
        }

        if (file.size > 3 * 1024 * 1024) {
            alert(editorMessages.imageTooLarge);
            return;
        }

        const reader = new FileReader();

        reader.onload = () => {
            saveHistory();

            const box = {
                id: `image-${crypto.randomUUID()}`,
                name: file.name,
                src: reader.result,
                x: 8,
                y: 8,
                width: 16,
                height: 16
            };

            settings.global.imageBoxes.push(box);

            markApplyAllChange('imageBoxes');

            selectSingleObject('image', box.id);

            render();
        };

        reader.onerror = () => {
            alert(editorMessages.imageReadFailed);
        };

        reader.readAsDataURL(file);
    }

    // =====================================================
    // IMAGE CROP
    // =====================================================

    // =====================================================
    // IMAGE CROP — SELECTED IMAGE ONLY
    // =====================================================

    let cropState = null;

    const cropOverlay = document.getElementById('cropOverlay');
    const cropPreviewImage = document.getElementById('cropPreviewImage');
    const cropPreviewStage = document.getElementById('cropPreviewStage');
    const cropSelection = document.getElementById('cropSelection');

    const cropHandles = document.querySelectorAll(
        '[data-crop-handle]'
    );

    function updateCropSelection() {
        if (!cropState) return;

        const { left, top, right, bottom } = cropState.rect;

        cropSelection.style.left = `${left * 100}%`;
        cropSelection.style.top = `${top * 100}%`;

        cropSelection.style.width =
            `${(right - left) * 100}%`;

        cropSelection.style.height =
            `${(bottom - top) * 100}%`;
    }

    function openImageCrop() {
        const box = settings.global.imageBoxes.find(
            item => item.id === selectedImageId
        );

        if (!box) return;

        const image = new Image();

        image.onload = () => {
            cropState = {
                box,
                image,

                // Normalized coordinates relative to the original image.
                rect: {
                    left: 0,
                    top: 0,
                    right: 1,
                    bottom: 1
                }
            };

            cropPreviewImage.src = box.src;
            cropPreviewImage.alt =
                box.name || editorMessages.imageAlt;

            cropOverlay.hidden = false;

            document.body.classList.add('crop-modal-open');

            requestAnimationFrame(updateCropSelection);
        };

        image.onerror = () => {
            alert(editorMessages.imageReadFailed);
        };

        image.src = box.src;
    }

    function closeImageCrop() {
        cropState = null;

        cropOverlay.hidden = true;

        document.body.classList.remove('crop-modal-open');

        cropPreviewImage.removeAttribute('src');
    }

    function applyImageCrop() {
        if (!cropState) return;

        const { image, box, rect } = cropState;

        const sourceX = Math.round(
            rect.left * image.naturalWidth
        );

        const sourceY = Math.round(
            rect.top * image.naturalHeight
        );

        const sourceWidth = Math.max(
            1,
            Math.round(
                (rect.right - rect.left) * image.naturalWidth
            )
        );

        const sourceHeight = Math.max(
            1,
            Math.round(
                (rect.bottom - rect.top) * image.naturalHeight
            )
        );

        const canvas = document.createElement('canvas');

        canvas.width = sourceWidth;
        canvas.height = sourceHeight;

        const context = canvas.getContext('2d');

        if (!context) return;

        context.drawImage(
            image,
            sourceX,
            sourceY,
            sourceWidth,
            sourceHeight,
            0,
            0,
            sourceWidth,
            sourceHeight
        );

        saveHistory();

        // Replace the selected image with the actual cropped result.
        box.src = canvas.toDataURL('image/png');
        markApplyAllChange('imageBoxes');

        closeImageCrop();

        render();
    }

    document.getElementById('cropImageButton').addEventListener(
        'click',
        openImageCrop
    );

    document.getElementById('cancelCropButton').addEventListener(
        'click',
        closeImageCrop
    );

    document.getElementById('cancelCropFooterButton').addEventListener(
        'click',
        closeImageCrop
    );

    document.getElementById('applyCropButton').addEventListener(
        'click',
        applyImageCrop
    );

    // =====================================================
    // CROP HANDLE RESIZING
    // =====================================================

    cropHandles.forEach(handle => {
        handle.addEventListener('pointerdown', event => {
            if (!cropState) return;

            event.preventDefault();
            event.stopPropagation();

            const imageRect =
                cropPreviewImage.getBoundingClientRect();

            const startX = event.clientX;
            const startY = event.clientY;

            const start = { ...cropState.rect };
            const direction = handle.dataset.cropHandle;

            const minWidth = Math.min(
                0.08,
                24 / imageRect.width
            );

            const minHeight = Math.min(
                0.08,
                24 / imageRect.height
            );

            handle.setPointerCapture(event.pointerId);

            const move = moveEvent => {
                const dx =
                    (moveEvent.clientX - startX) / imageRect.width;

                const dy =
                    (moveEvent.clientY - startY) / imageRect.height;

                let left = start.left;
                let top = start.top;
                let right = start.right;
                let bottom = start.bottom;

                if (direction.includes('w')) {
                    left = clamp(
                        start.left + dx,
                        0,
                        start.right - minWidth
                    );
                }

                if (direction.includes('e')) {
                    right = clamp(
                        start.right + dx,
                        start.left + minWidth,
                        1
                    );
                }

                if (direction.includes('n')) {
                    top = clamp(
                        start.top + dy,
                        0,
                        start.bottom - minHeight
                    );
                }

                if (direction.includes('s')) {
                    bottom = clamp(
                        start.bottom + dy,
                        start.top + minHeight,
                        1
                    );
                }

                cropState.rect = {
                    left,
                    top,
                    right,
                    bottom
                };

                updateCropSelection();
            };

            const end = () => {
                handle.removeEventListener('pointermove', move);
                handle.removeEventListener('pointerup', end);
                handle.removeEventListener('pointercancel', end);
            };

            handle.addEventListener('pointermove', move);
            handle.addEventListener('pointerup', end);
            handle.addEventListener('pointercancel', end);
        });
    });

    // =====================================================
    // MOVE CROP FRAME
    // =====================================================

    cropSelection.addEventListener('pointerdown', event => {
        if (
            !cropState ||
            event.target.closest('[data-crop-handle]')
        ) {
            return;
        }

        event.preventDefault();

        const imageRect =
            cropPreviewImage.getBoundingClientRect();

        const startX = event.clientX;
        const startY = event.clientY;

        const start = { ...cropState.rect };

        cropSelection.setPointerCapture(event.pointerId);

        const move = moveEvent => {
            const dx =
                (moveEvent.clientX - startX) / imageRect.width;

            const dy =
                (moveEvent.clientY - startY) / imageRect.height;

            const width = start.right - start.left;
            const height = start.bottom - start.top;

            const left = clamp(
                start.left + dx,
                0,
                1 - width
            );

            const top = clamp(
                start.top + dy,
                0,
                1 - height
            );

            cropState.rect = {
                left,
                top,
                right: left + width,
                bottom: top + height
            };

            updateCropSelection();
        };

        const end = () => {
            cropSelection.removeEventListener('pointermove', move);
            cropSelection.removeEventListener('pointerup', end);
            cropSelection.removeEventListener('pointercancel', end);
        };

        cropSelection.addEventListener('pointermove', move);
        cropSelection.addEventListener('pointerup', end);
        cropSelection.addEventListener('pointercancel', end);
    });

    // =====================================================
    // IMAGE ROTATION — LEFT / RIGHT
    // =====================================================

    function rotateSelectedImage(direction) {
        const box = settings.global.imageBoxes.find(
            item => item.id === selectedImageId
        );

        if (!box || !box.src) return;

        const image = new Image();

        image.onload = () => {
            const canvas = document.createElement('canvas');

            canvas.width = image.naturalHeight;
            canvas.height = image.naturalWidth;

            const context = canvas.getContext('2d');

            if (!context) return;

            context.translate(
                canvas.width / 2,
                canvas.height / 2
            );

            context.rotate(
                direction === 'left'
                    ? -Math.PI / 2
                    : Math.PI / 2
            );

            context.drawImage(
                image,
                -image.naturalWidth / 2,
                -image.naturalHeight / 2
            );

            const rotatedImage = canvas.toDataURL('image/png');

            const oldWidth = Number(box.width);
            const oldHeight = Number(box.height);

            if (
                !Number.isFinite(oldWidth) ||
                !Number.isFinite(oldHeight)
            ) {
                return;
            }

            saveHistory();

            // Replace the image source with the rotated result.
            box.src = rotatedImage;

            // Swap dimensions to match the new orientation.
            box.width = oldHeight;
            box.height = oldWidth;

            // Preserve the image center after rotation.
            box.x = Number(box.x) + (oldWidth - oldHeight) / 2;
            box.y = Number(box.y) + (oldHeight - oldWidth) / 2;

            markApplyAllChange('imageBoxes');

            render();
        };

        image.onerror = () => {
            document.getElementById('statusMessage').textContent =
                editorMessages.imageReadFailed;
        };

        image.src = box.src;
    }

    document.getElementById('rotateImageLeftButton').addEventListener('click', () => {
        rotateSelectedImage('left');
    });

    document.getElementById('rotateImageRightButton').addEventListener('click', () => {
        rotateSelectedImage('right');
    });

    // =====================================================
    // ADD / REPLACE IMAGE
    // =====================================================

    const imageUploadInput = document.getElementById('imageUploadInput');

    document.getElementById('addImageButton').addEventListener('click', () => {
        imageUploadInput.dataset.replaceId = '';
        imageUploadInput.click();
    });

    document.getElementById('imageUploadInput').addEventListener('change', event => {
        const input = event.target;
        const file = input.files[0];
        const replaceId = input.dataset.replaceId;

        input.dataset.replaceId = '';

        if (!file) return;

        if (!replaceId) {
            loadImageFile(file);
            input.value = '';
            return;
        }

        if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
            alert(editorMessages.invalidImageFormat);
            input.value = '';
            return;
        }

        if (file.size > 3 * 1024 * 1024) {
            alert(editorMessages.imageTooLarge);
            input.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = () => {
            const box = settings.global.imageBoxes.find(
                item => item.id === replaceId
            );

            if (!box) return;

            saveHistory();

            box.src = reader.result;
            box.name = file.name;

            markApplyAllChange('imageBoxes');

            render();
        };

        reader.onerror = () => {
            alert(editorMessages.imageReadFailed);
        };

        reader.readAsDataURL(file);

        input.value = '';
    });

    // =====================================================
    // DELETE SELECTED IMAGE
    // =====================================================

    document.getElementById('deleteImageButton').addEventListener('click', () => {
        if (!selectedImageId) return;

        const confirmation = confirm(
            editorMessages.confirmDeleteImage
        );

        if (!confirmation) return;

        saveHistory();

        settings.global.imageBoxes = settings.global.imageBoxes.filter(
            box => box.id !== selectedImageId
        );

        markApplyAllChange('imageBoxes');

        selectedObjects = [];
        syncPrimarySelection();

        render();

        document.getElementById('statusMessage').textContent =
            editorMessages.applied;
    });

    // =====================================================
    // RECIPIENT NAVIGATION
    // =====================================================

    document.getElementById('previousRecipient').addEventListener('click', () => {
        if (currentIndex <= 0) return;

        currentIndex--;

        selectedObjects = [];
        syncPrimarySelection();

        render();
    });

    document.getElementById('nextRecipient').addEventListener('click', () => {
        if (currentIndex >= recipients.length - 1) return;

        currentIndex++;

        selectedObjects = [];
        syncPrimarySelection();

        render();
    });

    // =====================================================
    // UNDO / REDO
    // =====================================================

    function createSnapshot() {
        return JSON.stringify({
            recipients,
            settings,
            currentIndex,
            selectedElement,
            selectedImageId,
            selectedObjects: [...selectedObjects],
            pendingApplyAllChanges: [...pendingApplyAllChanges]
        });
    }

    function updateHistoryButtons() {
        document.getElementById('undoButton').disabled = undoStack.length === 0;
        document.getElementById('redoButton').disabled = redoStack.length === 0;
    }

    function saveHistory() {
        undoStack.push(createSnapshot());

        if (undoStack.length > 100) {
            undoStack.shift();
        }

        redoStack = [];

        updateHistoryButtons();
    }

    function restoreSnapshot(snapshot) {
        const data = JSON.parse(snapshot);

        recipients.splice(0, recipients.length, ...data.recipients);

        settings.global = data.settings.global;
        settings.individual = data.settings.individual;
        settings.syncTextBoxes = data.settings.syncTextBoxes;

        pendingApplyAllChanges.clear();

        (data.pendingApplyAllChanges || []).forEach(change => {
            pendingApplyAllChanges.add(change);
        });

        currentIndex = data.currentIndex;

        if (Array.isArray(data.selectedObjects)) {
            selectedObjects = [...data.selectedObjects];
        } else {
            // Compatibility with older snapshots.
            selectedObjects = [];

            if (data.selectedElement) {
                selectedObjects.push(
                    textSelectionKey(data.selectedElement)
                );
            }

            if (data.selectedImageId) {
                selectedObjects.push(
                    imageSelectionKey(data.selectedImageId)
                );
            }
        }

        syncPrimarySelection();

        render();
        updateHistoryButtons();
    }

    document.getElementById('undoButton').addEventListener('click', () => {
        if (undoStack.length === 0) return;

        redoStack.push(createSnapshot());

        restoreSnapshot(undoStack.pop());
    });

    document.getElementById('redoButton').addEventListener('click', () => {
        if (redoStack.length === 0) return;

        undoStack.push(createSnapshot());

        restoreSnapshot(redoStack.pop());
    });

    // =====================================================
    // UPDATE CURRENT SELECTED TEXT STYLE
    // =====================================================

    function updateCurrentStyle(field, value) {
        if (!selectedElement) return;

        saveHistory();

        const style = { ...getStyle(selectedElement) };
        style[field] = value;

        setStyle(selectedElement, style);

        render();
    }

    // RENDER PREVIEW
    function render() {
        const recipient = recipients[currentIndex];
        const textBoxes = getTextBoxes();

        // Remove selections that do not exist for the current recipient.
        selectedObjects = selectedObjects.filter(key => {
            const [kind, ...idParts] = key.split(':');
            const id = idParts.join(':');

            if (kind === 'text') {
                return (
                    id === 'name' ||
                    id === 'number' ||
                    textBoxes.some(item => item.id === id)
                );
            }

            if (kind === 'image') {
                return settings.global.imageBoxes.some(
                    item => item.id === id
                );
            }

            return false;
        });

        syncPrimarySelection();

        if (
            typeof selectedElement === 'string'
            && selectedElement.startsWith('text-')
            && !textBoxes.some(textBox => textBox.id === selectedElement)
        ) {
            selectedElement = 'name';
        }

        const certificateNumber = buildNumber();

        renderElement(
            numberElement,
            getStyle('number'),
            certificateNumber
        );

        renderElement(nameElement, getStyle('name'), recipient.name);

        // Render all existing certificate elements.
        renderTextBoxes();
        renderImageBoxes();

        // =====================================================
        // SELECTION VISUAL STATE
        // =====================================================

        nameElement.classList.toggle(
            'selected',
            isTextSelected('name')
        );

        numberElement.classList.toggle(
            'selected',
            isTextSelected('number')
        );

        nameElement.classList.toggle(
            'multi-selected',
            selectedObjects.length > 1 &&
            isTextSelected('name')
        );

        numberElement.classList.toggle(
            'multi-selected',
            selectedObjects.length > 1 &&
            isTextSelected('number')
        );

        const selectedTextBox = textBoxes.find(
            textBox => textBox.id === selectedElement
        );

        document.getElementById('deleteTextButton').hidden =
            !selectedTextBox;

        document.getElementById('addTextBox').disabled =
            textBoxes.length >= 50;

        // =====================================================
        // RECIPIENT NAVIGATION
        // =====================================================

        document.getElementById('pageIndicator').textContent =
            `${currentIndex + 1} / ${recipients.length}`;

        document.getElementById('previousRecipient').disabled =
            currentIndex === 0;

        document.getElementById('nextRecipient').disabled =
            currentIndex === recipients.length - 1;

        // =====================================================
        // CONTEXTUAL TOOLBAR VISIBILITY
        // =====================================================

        const hasSingleSelection = selectedObjects.length === 1;

        const hasTextSelection =
            hasSingleSelection &&
            selectedElement !== null;

        const hasImageSelection =
            hasSingleSelection &&
            selectedImageId !== null;

        const textContextToolbar =
            document.getElementById('textContextToolbar');

        const imageContextToolbar =
            document.getElementById('imageContextToolbar');

        textContextToolbar.hidden = !hasTextSelection;
        imageContextToolbar.hidden = !hasImageSelection;

        // Show Apply All only when multiple recipients exist.
        applyAllContainer.hidden = recipients.length <= 1;

        applyAllButton.disabled =
            recipients.length <= 1 ||
            pendingApplyAllChanges.size === 0;

        // Refresh typography controls only for a single text selection.
        if (hasTextSelection) {
            updateControls();
        }

        // Draw resize handles around the one selected text object.
        renderTextSelectionHandles();

        // PANEL PENGATURAN
        function updateControls() {
            const style = getStyle(selectedElement);

            fontFamilySearch.value = style.font_family;
            fontSize.value = style.font_size;
            fontColor.value = style.color;
            fontColorPicker.value = style.color;

            document.getElementById('boldButton')
                .classList.toggle('active', style.bold);

            document.getElementById('italicButton')
                .classList.toggle('active', style.italic);

            document.getElementById('underlineButton')
                .classList.toggle('active', style.underline);

            document.querySelectorAll('[data-align]').forEach(button => {
                button.classList.toggle(
                    'active',
                    button.dataset.align === style.alignment
                );
            });
        }
    }

    document.getElementById('addTextBox').addEventListener('click', () => {
        const textBoxes = getTextBoxes();

        if (textBoxes.length >= 50) {
            document.getElementById('statusMessage').textContent =
                editorMessages.limit;

            return;
        }

        saveHistory();

        const textBox = {
            ...defaultTextBoxStyle,
            id: `text-${crypto.randomUUID()}`,
            content: editorMessages.newText
        };

        textBoxes.push(textBox);
        setCurrentTextBoxes(textBoxes);

        selectSingleObject('text', textBox.id);
        render();

        const element = getTextElementById(textBox.id);

        if (element) {
            beginInlineTextEditing(element, textBox.id, false);
        }
    });

    // =====================================================
    // DELETE SELECTED TEXT BOX
    // =====================================================

    document.getElementById('deleteTextButton').addEventListener('click', () => {
        if (!selectedElement || selectedElement === 'name' || selectedElement === 'number') {
            return;
        }

        const textBoxes = getTextBoxes();

        const index = textBoxes.findIndex(
            item => item.id === selectedElement
        );

        if (index === -1) return;

        saveHistory();

        textBoxes.splice(index, 1);

        setCurrentTextBoxes(textBoxes);

        selectedObjects = [];
        syncPrimarySelection();

        render();
    });

    // =====================================================
    // EDIT CUSTOM TEXT BOX CONTENT
    // =====================================================

    // FONT, WARNA, DAN STYLE
    fontSize.addEventListener('change', event => {
        const value = Math.max(8, Math.min(150, Number(event.target.value)));

        updateCurrentStyle('font_size', value);
    });

    document.getElementById('boldButton').addEventListener('click', () => {
        if (!selectedElement) return;

        updateCurrentStyle('bold', !getStyle(selectedElement).bold);
    });

    document.getElementById('italicButton').addEventListener('click', () => {
        if (!selectedElement) return;

        updateCurrentStyle('italic', !getStyle(selectedElement).italic);
    });

    document.getElementById('underlineButton').addEventListener('click', () => {
        if (!selectedElement) return;

        updateCurrentStyle('underline', !getStyle(selectedElement).underline);
    });

    document.getElementById('caseToggleButton').addEventListener('click', () => {
        if (!selectedElement || selectedElement === 'number') return;

        const style = getStyle(selectedElement);

        const nextTransform = style.text_transform === 'uppercase'
            ? 'lowercase'
            : style.text_transform === 'lowercase'
                ? 'none'
                : 'uppercase';

        updateCurrentStyle('text_transform', nextTransform);
    });

    document.querySelectorAll('[data-align]').forEach(button => {
        button.addEventListener('click', () => {
            updateCurrentStyle('alignment', button.dataset.align);
        });
    });

    // =====================================================
    // SMART ALIGNMENT GUIDES
    // =====================================================

    function updateAlignmentGuides(showVertical, showHorizontal) {
        if (verticalGuide) {
            verticalGuide.hidden = !showVertical;
        }

        if (horizontalGuide) {
            horizontalGuide.hidden = !showHorizontal;
        }
    }

    function snapToStageCenter(
        x,
        y,
        width = 0,
        height = 0,
        useTopLeft = false
    ) {
        const threshold = 1.15;

        let showVertical = false;
        let showHorizontal = false;

        const centerX = useTopLeft
            ? x + width / 2
            : x;

        const centerY = useTopLeft
            ? y + height / 2
            : y;

        if (Math.abs(centerX - 50) <= threshold) {
            x = useTopLeft
                ? 50 - width / 2
                : 50;

            showVertical = true;
        }

        if (Math.abs(centerY - 50) <= threshold) {
            y = useTopLeft
                ? 50 - height / 2
                : 50;

            showHorizontal = true;
        }

        updateAlignmentGuides(
            showVertical,
            showHorizontal
        );

        return { x, y };
    }

    function clearAlignmentGuides() {
        updateAlignmentGuides(false, false);
    }

    // =====================================================
    // DOM LOOKUPS
    // =====================================================

    function getImageElementById(id) {
        return [...imageLayer.children].find(
            element => element.dataset.imageBoxId === id
        ) || null;
    }

    function clamp(value, min, max) {
        return Math.max(min, Math.min(max, value));
    }

    // =====================================================
    // OBJECT POSITION SNAPSHOT
    // =====================================================

    function getObjectSnapshot(key) {
        const [kind, ...idParts] = key.split(':');
        const id = idParts.join(':');

        if (kind === 'text') {
            const style = getStyle(id);

            return {
                key,
                kind,
                id,
                x: Number(style.x),
                y: Number(style.y)
            };
        }

        if (kind === 'image') {
            const box = settings.global.imageBoxes.find(
                item => item.id === id
            );

            if (!box) return null;

            return {
                key,
                kind,
                id,
                x: Number(box.x),
                y: Number(box.y),
                width: Number(box.width),
                height: Number(box.height)
            };
        }

        return null;
    }

    // =====================================================
    // UPDATE ONE OBJECT POSITION WITHOUT FULL RENDER
    // =====================================================

    function updateObjectPositionInDOM(record) {
        if (record.kind === 'text') {
            const element = getTextElementById(record.id);

            if (!element) return;

            element.style.left = `${record.x}%`;
            element.style.top = `${record.y}%`;

            return;
        }

        if (record.kind === 'image') {
            const element = getImageElementById(record.id);

            if (!element) return;

            element.style.left = `${record.x}%`;
            element.style.top = `${record.y}%`;
            element.style.width = `${record.width}%`;
            element.style.height = `${record.height}%`;
        }
    }

    // =====================================================
    // MOVE ONE OR MULTIPLE SELECTED OBJECTS
    // =====================================================

    function applySelectedObjectsMovement(
        snapshots,
        deltaX,
        deltaY
    ) {
        const allowSnapping = snapshots.length === 1;

        if (!allowSnapping) {
            clearAlignmentGuides();
        }

        snapshots.forEach(record => {
            if (record.kind === 'text') {
                let nextX = clamp(
                    record.x + deltaX,
                    0,
                    100
                );

                let nextY = clamp(
                    record.y + deltaY,
                    0,
                    100
                );

                if (allowSnapping) {
                    const snapped = snapToStageCenter(
                        nextX,
                        nextY
                    );

                    nextX = snapped.x;
                    nextY = snapped.y;
                }

                const style = {
                    ...getStyle(record.id),
                    x: nextX,
                    y: nextY
                };

                setStyle(record.id, style);

                updateObjectPositionInDOM({
                    ...record,
                    x: nextX,
                    y: nextY
                });

                return;
            }

            if (record.kind === 'image') {
                const maxX = 100 - record.width;
                const maxY = 100 - record.height;

                let nextX = clamp(
                    record.x + deltaX,
                    0,
                    maxX
                );

                let nextY = clamp(
                    record.y + deltaY,
                    0,
                    maxY
                );

                if (allowSnapping) {
                    const snapped = snapToStageCenter(
                        nextX,
                        nextY,
                        record.width,
                        record.height,
                        true
                    );

                    nextX = clamp(
                        snapped.x,
                        0,
                        maxX
                    );

                    nextY = clamp(
                        snapped.y,
                        0,
                        maxY
                    );
                }

                const box = settings.global.imageBoxes.find(
                    item => item.id === record.id
                );

                if (!box) return;

                box.x = nextX;
                box.y = nextY;

                markApplyAllChange('imageBoxes');

                updateObjectPositionInDOM({
                    ...record,
                    x: nextX,
                    y: nextY
                });
            }
        });
    }

    // =====================================================
    // BEGIN OBJECT INTERACTION
    // =====================================================

    function beginObjectInteraction(
        event,
        kind,
        id,
        element
    ) {
        if (event.button !== 0) return;

        const key = kind === 'image'
            ? imageSelectionKey(id)
            : textSelectionKey(id);

        const textHandle = kind === 'text'
            ? event.target.closest('.text-resize-handle')
            : null;

        const imageHandle = kind === 'image'
            ? event.target.closest('.image-resize-handle')
            : null;

        const resizeHandle = textHandle || imageHandle;

        event.stopPropagation();
        event.preventDefault();

        // -------------------------------------------------
        // RESIZE INTERACTION
        // -------------------------------------------------

        if (resizeHandle) {
            selectSingleObject(kind, id);

            render();

            if (kind === 'text') {
                const style = getStyle(id);
                const rect = element.getBoundingClientRect();

                objectInteraction = {
                    mode: 'resize-text',
                    pointerId: event.pointerId,
                    id,
                    direction: textHandle.dataset.direction,
                    startX: event.clientX,
                    startY: event.clientY,
                    startFontSize: Number(style.font_size),
                    referenceSize: Math.max(
                        rect.width,
                        rect.height,
                        40
                    ),
                    moved: false,
                    historySaved: false
                };
            } else {
                const box = settings.global.imageBoxes.find(
                    item => item.id === id
                );

                if (!box) return;

                const stageRect = stage.getBoundingClientRect();

                objectInteraction = {
                    mode: 'resize-image',
                    pointerId: event.pointerId,
                    id,
                    startX: event.clientX,
                    startY: event.clientY,
                    stageWidth: stageRect.width,
                    stageHeight: stageRect.height,
                    originalWidth: Number(box.width),
                    originalHeight: Number(box.height),
                    moved: false,
                    historySaved: false
                };
            }
        } else {
            // -------------------------------------------------
            // NORMAL SELECTION / GROUP SELECTION
            // -------------------------------------------------

            const wasSelected = selectedObjects.includes(key);

            let additive = false;

            if (event.shiftKey) {
                additive = true;

                const isNowSelected = toggleSelectedObject(key);

                render();

                // Shift-click can remove an object from the group.
                if (!isNowSelected) {
                    return;
                }
            } else if (!wasSelected) {
                selectSingleObject(kind, id);

                render();
            }

            if (!selectedObjects.includes(key)) {
                return;
            }

            const stageRect = stage.getBoundingClientRect();

            const snapshots = selectedObjects
                .map(getObjectSnapshot)
                .filter(Boolean);

            objectInteraction = {
                mode: 'move',
                pointerId: event.pointerId,
                anchorKey: key,
                additive,
                startX: event.clientX,
                startY: event.clientY,
                stageWidth: stageRect.width,
                stageHeight: stageRect.height,
                snapshots,
                moved: false,
                historySaved: false
            };
        }

        try {
            element.setPointerCapture(event.pointerId);
        } catch (error) {
            console.warn(
                'Unable to capture object pointer:',
                error
            );
        }
    }

    // =====================================================
    // MOVE / RESIZE OBJECT
    // =====================================================

    function moveObjectInteraction(event) {
        if (
            !objectInteraction ||
            event.pointerId !== objectInteraction.pointerId
        ) {
            return;
        }

        const interaction = objectInteraction;

        const dx = event.clientX - interaction.startX;
        const dy = event.clientY - interaction.startY;

        // Ignore tiny pointer movements.
        if (!interaction.moved && Math.hypot(dx, dy) < 2) {
            return;
        }

        interaction.moved = true;

        if (!interaction.historySaved) {
            saveHistory();
            interaction.historySaved = true;
        }

        // -------------------------------------------------
        // MOVE SELECTED OBJECTS
        // -------------------------------------------------

        if (interaction.mode === 'move') {
            const deltaX =
                dx / interaction.stageWidth * 100;

            const deltaY =
                dy / interaction.stageHeight * 100;

            applySelectedObjectsMovement(
                interaction.snapshots,
                deltaX,
                deltaY
            );

            return;
        }

        // -------------------------------------------------
        // RESIZE TEXT — SCALE FONT SIZE
        // -------------------------------------------------

        if (interaction.mode === 'resize-text') {
            const direction = interaction.direction;

            const signX = direction.includes('e')
                ? 1
                : -1;

            const signY = direction.includes('s')
                ? 1
                : -1;

            // Both axes contribute to one uniform scale factor.
            const growth = (
                dx * signX +
                dy * signY
            ) / Math.SQRT2;

            const factor = Math.max(
                0.2,
                1 + growth / interaction.referenceSize
            );

            const nextFontSize = Math.round(
                clamp(
                    interaction.startFontSize * factor,
                    8,
                    150
                ) * 10
            ) / 10;

            const style = {
                ...getStyle(interaction.id),
                font_size: nextFontSize
            };

            setStyle(interaction.id, style);

            const element = getTextElementById(interaction.id);

            if (element) {
                element.style.fontSize =
                    `${nextFontSize}px`;
            }

            if (fontSize && selectedElement === interaction.id) {
                fontSize.value = nextFontSize;
            }

            return;
        }

        // -------------------------------------------------
        // RESIZE IMAGE
        // -------------------------------------------------

        if (interaction.mode === 'resize-image') {
            const box = settings.global.imageBoxes.find(
                item => item.id === interaction.id
            );

            if (!box) return;

            const deltaWidth =
                dx / interaction.stageWidth * 100;

            const deltaHeight =
                dy / interaction.stageHeight * 100;

            box.width = clamp(
                interaction.originalWidth + deltaWidth,
                2,
                100 - box.x
            );

            box.height = clamp(
                interaction.originalHeight + deltaHeight,
                2,
                100 - box.y
            );

            markApplyAllChange('imageBoxes');

            updateObjectPositionInDOM({
                kind: 'image',
                id: box.id,
                x: box.x,
                y: box.y,
                width: box.width,
                height: box.height
            });
        }
    }

    // =====================================================
    // END OBJECT INTERACTION
    // =====================================================

    function endObjectInteraction(event) {
        if (
            !objectInteraction ||
            event.pointerId !== objectInteraction.pointerId
        ) {
            return;
        }

        const interaction = objectInteraction;

        // Clicking one item in a multi-selection without dragging
        // collapses the group to that single item.
        if (
            interaction.mode === 'move' &&
            !interaction.moved &&
            !interaction.additive &&
            selectedObjects.length > 1
        ) {
            selectedObjects = [interaction.anchorKey];
            syncPrimarySelection();
        }

        objectInteraction = null;

        clearAlignmentGuides();

        // Full UI refresh happens once, after the gesture ends.
        render();
    }

    // =====================================================
    // TEXT POINTER EVENTS
    // =====================================================

    function startDrag(event) {
        beginObjectInteraction(
            event,
            'text',
            event.currentTarget.dataset.elementKey,
            event.currentTarget
        );
    }

    function moveDrag(event) {
        moveObjectInteraction(event);
    }

    function endDrag(event) {
        endObjectInteraction(event);
    }

    function startImageInteraction(event) {
        beginObjectInteraction(
            event,
            'image',
            event.currentTarget.dataset.imageBoxId,
            event.currentTarget
        );
    }

    function moveImageInteraction(event) {
        moveObjectInteraction(event);
    }

    function endImageInteraction(event) {
        endObjectInteraction(event);
    }

    // =====================================================
    // CANVAS MARQUEE SELECTION
    // =====================================================

    function getCanvasContentPoint(clientX, clientY) {
        const rect = previewCanvas.getBoundingClientRect();

        return {
            x:
                clientX -
                rect.left -
                previewCanvas.clientLeft +
                previewCanvas.scrollLeft,

            y:
                clientY -
                rect.top -
                previewCanvas.clientTop +
                previewCanvas.scrollTop
        };
    }

    function createSelectionMarquee() {
        if (selectionMarquee) return selectionMarquee;

        selectionMarquee = document.createElement('div');

        selectionMarquee.className = 'selection-marquee';
        selectionMarquee.setAttribute('aria-hidden', 'true');

        previewCanvas.appendChild(selectionMarquee);

        return selectionMarquee;
    }

    function drawSelectionMarquee(start, current) {
        const marquee = createSelectionMarquee();

        const left = Math.min(start.x, current.x);
        const top = Math.min(start.y, current.y);

        const width = Math.abs(current.x - start.x);
        const height = Math.abs(current.y - start.y);

        marquee.style.left = `${left}px`;
        marquee.style.top = `${top}px`;
        marquee.style.width = `${width}px`;
        marquee.style.height = `${height}px`;
        marquee.style.display = 'block';
    }

    function rectanglesIntersect(first, second) {
        return (
            first.left < second.right &&
            first.right > second.left &&
            first.top < second.bottom &&
            first.bottom > second.top
        );
    }

    function collectObjectsInsideRectangle(rectangle) {
        const found = [];

        const textElements = [
            nameElement,
            numberElement,
            ...textBoxLayer.querySelectorAll('.certificate-text')
        ];

        textElements.forEach(element => {
            const bounds = element.getBoundingClientRect();

            if (!rectanglesIntersect(bounds, rectangle)) {
                return;
            }

            const id = element.dataset.elementKey;

            if (id) {
                found.push(textSelectionKey(id));
            }
        });

        [...imageLayer.querySelectorAll('.image-box-wrapper')]
            .forEach(element => {
                const bounds = element.getBoundingClientRect();

                if (!rectanglesIntersect(bounds, rectangle)) {
                    return;
                }

                found.push(
                    imageSelectionKey(element.dataset.imageBoxId)
                );
            });

        return found;
    }

    // =====================================================
    // CANVAS PAN / MARQUEE GESTURE
    // =====================================================

    function isEditableTarget(target) {
        return target instanceof Element &&
            Boolean(target.closest(
                'input, textarea, select, button, ' +
                '[contenteditable="true"], [role="button"]'
            ));
    }

    // =====================================================
    // DELETE SELECTED CANVAS OBJECTS
    // =====================================================

    function deleteSelectedCanvasObjects() {
        if (selectedObjects.length === 0) return false;

        const textIds = selectedObjects
            .filter(key => key.startsWith('text:'))
            .map(key => key.slice(5));

        const imageIds = selectedObjects
            .filter(key => key.startsWith('image:'))
            .map(key => key.slice(6));

        const customTextIds = textIds.filter(
            id => id !== 'name' && id !== 'number'
        );

        const deleteRecipientName = textIds.includes('name');

        const hasCustomText = customTextIds.length > 0;
        const hasImages = imageIds.length > 0;

        if (!deleteRecipientName && !hasCustomText && !hasImages) {
            return false;
        }

        saveHistory();

        // Recipient Name is cleared for the current recipient.
        if (deleteRecipientName) {
            recipients[currentIndex].name = '';
        }

        // Remove custom text objects.
        if (hasCustomText) {
            const remainingTextBoxes = getTextBoxes().filter(
                item => !customTextIds.includes(item.id)
            );

            setCurrentTextBoxes(remainingTextBoxes);
        }

        // Remove selected images.
        if (hasImages) {
            settings.global.imageBoxes =
                settings.global.imageBoxes.filter(
                    item => !imageIds.includes(item.id)
                );

            markApplyAllChange('imageBoxes');
        }

        selectedObjects = [];
        syncPrimarySelection();

        render();

        return true;
    }

    // =====================================================
    // GLOBAL CANVAS KEYBOARD HANDLERS
    // =====================================================

    document.addEventListener('keydown', event => {
        const target = event.target instanceof Element
            ? event.target
            : null;

        const isTypingOrControlTarget = target?.closest(
            'input, textarea, select, button, a, [contenteditable="true"]'
        );

        // Space = temporary canvas pan.
        if (
            event.code === 'Space' &&
            !isEditableTarget(event.target)
        ) {
            spacePressed = true;
            event.preventDefault();
        }

        // Escape closes the crop dialog before clearing selection.
        if (event.key === 'Escape') {
            if (!cropOverlay.hidden) {
                closeImageCrop();
                return;
            }

            if (selectedObjects.length > 0) {
                selectedObjects = [];
                syncPrimarySelection();
                render();
            }

            return;
        }

        // Delete / Backspace removes selected objects.
        if (
            (event.key === 'Delete' || event.key === 'Backspace') &&
            !isTypingOrControlTarget
        ) {
            const deleted = deleteSelectedCanvasObjects();

            if (deleted) {
                event.preventDefault();
            }
        }
    });

    document.addEventListener('keyup', event => {
        if (event.code === 'Space') {
            spacePressed = false;
        }
    });

    window.addEventListener('blur', () => {
        spacePressed = false;
    });

    previewCanvas.addEventListener('pointerdown', event => {
        if (
            event.button !== 0 &&
            event.button !== 1
        ) {
            return;
        }

        // Text and image elements handle their own pointer events.
        if (
            event.target.closest?.(
                '.certificate-text, .image-box-wrapper'
            )
        ) {
            return;
        }

        // Let mobile browsers handle natural touch scrolling.
        if (event.pointerType === 'touch') {
            return;
        }

        // Left drag on empty canvas = pan.
        // Shift + left drag = marquee selection.
        // Middle mouse or Space + drag = pan.

        const shouldSelect =
            event.button === 0 &&
            event.shiftKey &&
            !spacePressed;

        const shouldPan =
            event.button === 1 ||
            (event.button === 0 && !shouldSelect);

        const startPoint = getCanvasContentPoint(
            event.clientX,
            event.clientY
        );

        canvasGesture = {
            mode: shouldPan ? 'pan' : 'select',
            pointerId: event.pointerId,

            startClientX: event.clientX,
            startClientY: event.clientY,

            startPoint,

            startScrollX: previewCanvas.scrollLeft,
            startScrollY: previewCanvas.scrollTop,

            additive: event.shiftKey,
            baseSelection: event.shiftKey
                ? [...selectedObjects]
                : [],

            moved: false
        };

        if (shouldPan) {
            previewCanvas.classList.add('is-panning');
        } else {
            previewCanvas.classList.add('is-selecting');

            const marquee = createSelectionMarquee();
            marquee.style.display = 'none';
        }

        try {
            previewCanvas.setPointerCapture(event.pointerId);
        } catch (error) {
            console.warn(
                'Unable to capture canvas pointer:',
                error
            );
        }

        event.preventDefault();
    });

    previewCanvas.addEventListener('pointermove', event => {
        if (
            !canvasGesture ||
            event.pointerId !== canvasGesture.pointerId
        ) {
            return;
        }

        const gesture = canvasGesture;

        const dx = event.clientX - gesture.startClientX;
        const dy = event.clientY - gesture.startClientY;

        if (!gesture.moved && Math.hypot(dx, dy) < 4) {
            return;
        }

        gesture.moved = true;

        if (gesture.mode === 'pan') {
            previewCanvas.scrollLeft =
                gesture.startScrollX - dx;

            previewCanvas.scrollTop =
                gesture.startScrollY - dy;

            return;
        }

        const currentPoint = getCanvasContentPoint(
            event.clientX,
            event.clientY
        );

        drawSelectionMarquee(
            gesture.startPoint,
            currentPoint
        );
    });

    function finishCanvasGesture(event) {
        if (
            !canvasGesture ||
            event.pointerId !== canvasGesture.pointerId
        ) {
            return;
        }

        const gesture = canvasGesture;

        if (
            gesture.mode === 'select' &&
            gesture.moved
        ) {
            const left = Math.min(
                gesture.startClientX,
                event.clientX
            );

            const right = Math.max(
                gesture.startClientX,
                event.clientX
            );

            const top = Math.min(
                gesture.startClientY,
                event.clientY
            );

            const bottom = Math.max(
                gesture.startClientY,
                event.clientY
            );

            const selectedByMarquee = collectObjectsInsideRectangle({
                left,
                right,
                top,
                bottom
            });

            selectedObjects = gesture.additive
                ? [
                    ...new Set([
                        ...gesture.baseSelection,
                        ...selectedByMarquee
                    ])
                ]
                : selectedByMarquee;

            syncPrimarySelection();

            // Prevent the following click event from clearing
            // the selection created by the rectangle.
            suppressNextCanvasClick = true;

            render();
        }

        if (
            gesture.mode === 'pan' &&
            gesture.moved
        ) {
            suppressNextCanvasClick = true;
        }

        canvasGesture = null;

        previewCanvas.classList.remove(
            'is-panning',
            'is-selecting'
        );

        if (selectionMarquee) {
            selectionMarquee.remove();
            selectionMarquee = null;
        }
    }

    previewCanvas.addEventListener(
        'pointerup',
        finishCanvasGesture
    );

    previewCanvas.addEventListener(
        'pointercancel',
        finishCanvasGesture
    );

    // =====================================================
    // CLEAR SELECTION WHEN CLICKING EMPTY CANVAS
    // =====================================================

    previewCanvas.addEventListener('click', event => {
        if (suppressNextCanvasClick) {
            suppressNextCanvasClick = false;
            return;
        }

        if (
            event.target.closest?.(
                '.certificate-text, .image-box-wrapper'
            )
        ) {
            return;
        }

        const clickedEmptyArea =
            event.target === previewCanvas ||
            event.target === stage ||
            event.target.id === 'templateImage';

        if (clickedEmptyArea && !event.shiftKey) {
            selectedObjects = [];

            syncPrimarySelection();

            render();
        }
    });

    // =====================================================
    // KEYBOARD ACCESS FOR PRIMARY TEXT ELEMENTS
    // =====================================================

    nameElement.dataset.elementKey = 'name';
    numberElement.dataset.elementKey = 'number';

    [nameElement, numberElement].forEach(element => {
        element.tabIndex = 0;
        element.setAttribute('role', 'button');

        element.addEventListener('keydown', event => {
            if (
                event.key !== 'Enter' &&
                event.key !== ' '
            ) {
                return;
            }

            event.preventDefault();

            selectSingleObject(
                'text',
                element.dataset.elementKey
            );

            render();
        });

        element.addEventListener('pointerdown', event => {
            if (element === nameElement && element.isContentEditable) {
                finishInlineTextEditing(
                    element,
                    'name',
                    false
                );
            }

            startDrag(event);
        });

        element.addEventListener('pointermove', moveDrag);
        element.addEventListener('pointerup', endDrag);
        element.addEventListener('pointercancel', endDrag);
    });

    // =====================================================
    // APPLY ALL CONFIRMATION DIALOG
    // =====================================================

    const applyAllModal = document.getElementById('applyAllModal');

    const applyAllCancelButton = document.getElementById(
        'cancelApplyAllButton'
    );

    const applyAllCloseButton = document.getElementById(
        'closeApplyAllModal'
    );

    const applyAllConfirmButton = document.getElementById(
        'confirmApplyAllButton'
    );

    const applyAllRecipientCount = document.getElementById(
        'applyAllRecipientCount'
    );

    let applyAllModalResolver = null;
    let previousApplyAllFocus = null;

    function closeApplyAllDialog(confirmed) {
        if (applyAllModal.hidden) return;

        applyAllModal.hidden = true;

        document.body.classList.remove('apply-all-modal-open');

        const resolver = applyAllModalResolver;

        applyAllModalResolver = null;

        if (resolver) {
            resolver(confirmed);
        }

        previousApplyAllFocus?.focus?.();
    }

    function openApplyAllDialog() {
        return new Promise(resolve => {
            previousApplyAllFocus = document.activeElement;

            applyAllModalResolver = resolve;

            applyAllRecipientCount.textContent =
                recipients.length.toLocaleString();

            applyAllModal.hidden = false;

            document.body.classList.add('apply-all-modal-open');

            requestAnimationFrame(() => {
                applyAllCancelButton.focus();
            });
        });
    }

    applyAllCancelButton.addEventListener('click', () => {
        closeApplyAllDialog(false);
    });

    applyAllCloseButton.addEventListener('click', () => {
        closeApplyAllDialog(false);
    });

    applyAllConfirmButton.addEventListener('click', () => {
        closeApplyAllDialog(true);
    });

    applyAllModal.addEventListener('click', event => {
        if (event.target === applyAllModal) {
            closeApplyAllDialog(false);
        }
    });

    document.addEventListener('keydown', event => {
        if (
            !applyAllModal.hidden &&
            event.key === 'Escape'
        ) {
            event.preventDefault();
            closeApplyAllDialog(false);
        }
    });

    // =====================================================
    // APPLY ALL PENDING DESIGN CHANGES
    // =====================================================

    applyAllButton.addEventListener('click', async () => {
        if (
            recipients.length <= 1 ||
            pendingApplyAllChanges.size === 0
        ) {
            return;
        }

        // Ask for confirmation before propagating the changes.
        const confirmation = await openApplyAllDialog();

        if (!confirmation) return;

        saveHistory();

        const changes = [...pendingApplyAllChanges];

        // -------------------------------------------------
        // APPLY NAME / NUMBER FORMATTING TO ALL RECIPIENTS
        // -------------------------------------------------

        changes
            .filter(change => change.startsWith('style:'))
            .forEach(change => {
                const elementId = change.slice(6);

                settings.global[elementId] = {
                    ...getStyle(elementId)
                };

                Object.keys(settings.individual).forEach(index => {
                    const individual = settings.individual[index];

                    if (!individual) return;

                    delete individual[elementId];

                    if (Object.keys(individual).length === 0) {
                        delete settings.individual[index];
                    }
                });
            });

        // -------------------------------------------------
        // APPLY CUSTOM TEXT BOXES TO ALL RECIPIENTS
        // -------------------------------------------------

        if (changes.includes('textBoxes')) {
            settings.global.textBoxes = JSON.parse(
                JSON.stringify(getTextBoxes(currentIndex))
            );

            settings.syncTextBoxes = true;

            Object.keys(settings.individual).forEach(index => {
                const individual = settings.individual[index];

                if (!individual) return;

                delete individual.textBoxes;

                if (Object.keys(individual).length === 0) {
                    delete settings.individual[index];
                }
            });
        }

        // -------------------------------------------------
        // IMAGE BOXES ARE ALREADY GLOBAL
        // -------------------------------------------------

        // Image objects are stored in settings.global.imageBoxes.
        // They are therefore shared by every recipient already.
        // The imageBoxes pending flag ensures the Apply All action
        // is available after image changes and is cleared below.

        // -------------------------------------------------
        // CLEAR PENDING CHANGES
        // -------------------------------------------------

        pendingApplyAllChanges.clear();

        selectedObjects = [];
        syncPrimarySelection();

        render();

        document.getElementById('statusMessage').textContent =
            editorMessages.applied;
    });

    // =====================================================
    // SIMPAN PERUBAHAN
    // =====================================================

    document.getElementById('saveButton').addEventListener('click', async () => {
        const button = document.getElementById('saveButton');

        if (button.disabled) {
            return;
        }

        const buttonLabel = button.querySelector('.editor-nav-label');
        const status = document.getElementById('statusMessage');

        button.disabled = true;
        buttonLabel.textContent = editorMessages.saving;

        status.textContent = '';
        status.classList.remove('is-error', 'is-success');

        const payload = {
            recipients,

            // Store the exact certificate number displayed in Step 4.
            certificateNumbers: recipients.map((_, index) => {
                return buildNumber(index);
            }),

            settings: {
                global: {
                    name: settings.global.name,
                    number: settings.global.number,
                    textBoxes: settings.global.textBoxes,
                    imageBoxes: settings.global.imageBoxes
                },
                individual: settings.individual,
                syncTextBoxes: settings.syncTextBoxes
            }
        };

        try {
            const response = await fetch(
                '{{ route('certificate-edit.save') }}',
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },
                    body: JSON.stringify(payload)
                }
            );

            if (!response.ok) {
                const result = await response.json().catch(() => ({}));

                const validationErrors = Object.values(result.errors ?? {}).flat();

                const message = validationErrors.length > 0
                    ? validationErrors.join(' ')
                    : (result.message || editorMessages.failed);

                status.classList.remove('is-success');
                status.classList.add('is-error');

                throw new Error(message);
            }

            window.location.href = "{{ route('certificate-review.index') }}";
        } catch (error) {
            status.textContent = error.message;

            status.classList.remove('is-success');
            status.classList.add('is-error');
        } finally {
            button.disabled = false;
            buttonLabel.textContent = editorMessages.continue;
        }
    });

    // =====================================================
    // MULAI EDITOR
    // =====================================================

    updateHistoryButtons();
    render();

</script>
</body>
</html>