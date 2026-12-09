
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Review & Download') }} | ProCert</title>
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

        {{-- HEADER / PROGRESS --}}
        @include('partials.wizard-header', ['currentStep' => 5])
        <main class="review-page">

            {{-- JUDUL DAN TOMBOL --}}
            <div class="review-heading">
                <div class="heading-text">
                    <h1>{{ __('Review & Download') }}</h1>
                    <p>{{ __('Review all certificates before downloading.') }}</p>
                </div>

                {{-- KELOMPOK TOMBOL --}}
                <div class="actions">
                    <form
                        action="{{ route('workflow.reset') }}"
                        method="POST"
                        class="review-home-form"
                    >
                        @csrf

                        <button
                            type="submit"
                            class="review-home-button"
                            title="{{ __('Home') }}"
                            aria-label="{{ __('Home') }}"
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
                                <path d="m3 10 9-7 9 7"/>
                                <path d="M5 9v11h14V9"/>
                                <path d="M9 20v-7h6v7"/>
                            </svg>
                        </button>
                    </form>
                    <a href="{{ route('certificate-edit.index', ['back' => 1]) }}"
                    class="review-back-button"
                    aria-label="{{ __('Back to Certificate Editor') }}">
                        
                    <svg viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M19 12H5"/>
                            <path d="m12 19-7-7 7-7"/>
                        </svg>
                    </a>

                    <button
                        type="button"
                        class="send-email-button"
                        id="sendCertificateButton"
                        disabled
                        data-label="{{ __('Send Certificate') }}"
                        data-sending-label="{{ __('Sending...') }}"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.9"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <rect x="2.5" y="4" width="19" height="16" rx="2.5"/>
                            <path d="m3 6 9 7 9-7"/>
                        </svg>

                        <span id="sendCertificateLabel">
                            {{ __('Send Certificate') }}
                        </span>
                    </button>

                    <a
                        href="{{ route('certificate-export.zip') }}"
                        class="download-button zip"
                        title="{{ __('Download all certificates as ZIP') }}"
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
                            <path d="M4 4h11l5 5v11H4z"/>
                            <path d="M15 4v5h5"/>
                            <path d="M12 12v6"/>
                            <path d="m9 15 3 3 3-3"/>
                        </svg>

                        <span>{{ __('Download (ZIP)') }}</span>
                    </a>

                    <a href="{{ route('certificate-export.pdf') }}" class="download-button pdf">
                        {{ __('Download PDF') }}
                    </a>
                </div>
            </div> 

            <div
                id="emailFeedback"
                class="email-feedback"
                role="status"
                aria-live="polite"
                hidden
            ></div>

            {{-- BULK CERTIFICATE EMAIL MODAL --}}
            <div
                class="review-email-modal"
                id="sendEmailModal"
                aria-hidden="true"
                hidden
            >
                <div
                    class="review-email-modal-backdrop"
                    id="emailModalBackdrop"
                ></div>

                <section
                    class="review-email-modal-dialog"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="emailModalTitle"
                >
                    <header class="review-email-modal-header">
                        <div>
                            <span class="review-email-modal-eyebrow">
                                PROCERT EMAIL DELIVERY
                            </span>

                            <h2 id="emailModalTitle">
                                {{ __('Send certificates') }}
                            </h2>

                            <p>
                                {{ __('Choose recipients who should receive their own certificate by email.') }}
                            </p>
                        </div>

                        <button
                            type="button"
                            class="review-email-modal-close"
                            id="closeEmailModalButton"
                            aria-label="{{ __('Close') }}"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round">
                                <path d="m18 6-12 12"/>
                                <path d="m6 6 12 12"/>
                            </svg>
                        </button>
                    </header>

                    <div class="review-email-modal-counts">
                        <span id="emailEligibleCount"></span>
                        <span id="emailSelectedCount">0 {{ __('selected') }}</span>
                    </div>

                    <div class="review-email-modal-list-heading">
                        <span>{{ __('Recipient email list') }}</span>

                        <div>
                            <button
                                type="button"
                                id="selectAllEmailRecipients"
                            >
                                {{ __('Select all') }}
                            </button>

                            <button
                                type="button"
                                id="clearAllEmailRecipients"
                            >
                                {{ __('Clear selection') }}
                            </button>
                        </div>
                    </div>

                    <p
                        class="review-email-modal-notice"
                        id="emailSelectionNotice"
                    >
                        {{ __('You can select up to 100 recipients per batch.') }}
                    </p>

                    <div
                        class="review-email-recipient-list"
                        id="emailRecipientOptions"
                    ></div>

                    <footer class="review-email-modal-footer">
                        <p>
                            {{ __('Each selected recipient will receive a separate email with their own PDF certificate.') }}
                        </p>

                        <div class="review-email-modal-actions">
                            <button
                                type="button"
                                class="review-email-cancel-button"
                                id="cancelEmailModalButton"
                            >
                                {{ __('Cancel') }}
                            </button>

                            <button
                                type="button"
                                class="review-email-submit-button"
                                id="sendSelectedCertificatesButton"
                                disabled
                            >
                                {{ __('Send selected') }} (0)
                            </button>
                        </div>
                    </footer>
                </section>
            </div>
                
            {{-- KONTEN REVIEW --}}
            <div class="review-layout">

                {{-- KOLOM KIRI: DAFTAR PENERIMA --}}
                <div class="recipient-panel">
                    <div class="recipient-header">
                        <div>
                            <h3>{{ __('Recipient List') }}</h3>
                                <p>{{ __('Select a name to preview the certificate') }}</p>
                        </div>

                        <span class="recipient-count">
                            {{ count($recipients) }}
                        </span>
                    </div>

                    <div class="search-wrapper">
                        <span class="search-icon">⌕</span>

                        <input
                            type="text"
                            class="search-input"
                            id="searchName"
                            placeholder="{{ __('Search recipient names...') }}"
                        >
                    </div>

                    <div class="recipient-list" id="recipientList">

                        @foreach($recipients as $index => $recipient)
                            <button
                                type="button"
                                class="recipient-item {{ $index === 0 ? 'active' : '' }}"
                                data-index="{{ $index }}"
                        >
                                <span class="recipient-number">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <span class="recipient-name">
                                    {{ $recipient['name'] }}
                                </span>

                                @if (!empty($recipient['email']))
                                    <span
                                        class="recipient-email-indicator"
                                        title="{{ $recipient['email'] }}"
                                        aria-label="{{ __('Email available') }}"
                                    >
                                        <svg viewBox="0 0 20 20" fill="none"
                                            stroke="currentColor" stroke-width="1.6"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <rect x="2.5" y="4" width="15" height="12" rx="2"/>
                                            <path d="m3 5 7 5 7-5"/>
                                        </svg>
                                    </span>
                                @endif
                                <span class="recipient-arrow">›</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- KOLOM KANAN: PREVIEW SERTIFIKAT --}}
                <div class="preview-section">
                    <div class="certificate-area">
                        <div class="certificate-stage" id="certificateStage">
                            
                            @if(str_starts_with($template['mime'], 'image/'))
                                <img
                                    src="{{ route('templates.preview') }}"
                                    alt="{{ __('Certificate Template') }}"
                                >
                                @elseif($template['mime'] === 'application/pdf')
                                <iframe
                                    src="{{ route('templates.preview') }}"
                                    title="{{ __('Certificate Template') }}"
                                ></iframe>
                            @endif

                    <div class="certificate-text" id="nameElement"></div>
                    <div class="certificate-text" id="numberElement"></div>
                    <div id="textBoxLayer"></div>
                    <div id="imageLayer"></div>
                </div>
            </div>

                    <div class="pagination">
                        <button type="button" id="previousPage" aria-label="{{ __('Previous certificate') }}">‹</button>
                        <span>
                            <span id="currentPage">1</span>
                            /
                            <span id="totalPage">{{ count($recipients) }}</span>
                        </span>
                        
                        <button type="button" id="nextPage" aria-label="{{ __('Next certificate') }}">›</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const recipients = @json($recipients);
        const certificateNumbers = @json($certificateNumbers);
        const editSettings = @json($editSettings);

        let currentIndex = 0;

        const nameElement = document.getElementById('nameElement');
        const numberElement = document.getElementById('numberElement');
        const textBoxLayer = document.getElementById('textBoxLayer');
        const imageLayer = document.getElementById('imageLayer');

        // =====================================================
        // BULK CERTIFICATE EMAIL DELIVERY
        // =====================================================

        const sendCertificateButton = document.getElementById(
            'sendCertificateButton'
        );

        const sendCertificateLabel = document.getElementById(
            'sendCertificateLabel'
        );

        const emailFeedback = document.getElementById(
            'emailFeedback'
        );

        const sendEmailModal = document.getElementById(
            'sendEmailModal'
        );

        const emailRecipientOptions = document.getElementById(
            'emailRecipientOptions'
        );

        const emailEligibleCount = document.getElementById(
            'emailEligibleCount'
        );

        const emailSelectedCount = document.getElementById(
            'emailSelectedCount'
        );

        const emailSelectionNotice = document.getElementById(
            'emailSelectionNotice'
        );

        const closeEmailModalButton = document.getElementById(
            'closeEmailModalButton'
        );

        const cancelEmailModalButton = document.getElementById(
            'cancelEmailModalButton'
        );

        const emailModalBackdrop = document.getElementById(
            'emailModalBackdrop'
        );

        const selectAllEmailRecipients = document.getElementById(
            'selectAllEmailRecipients'
        );

        const clearAllEmailRecipients = document.getElementById(
            'clearAllEmailRecipients'
        );

        const sendSelectedCertificatesButton = document.getElementById(
            'sendSelectedCertificatesButton'
        );

        const sendCertificateUrl = @json(
            route('certificate-email.send')
        );
        const emailStatusUrlTemplate = @json(
            route('certificate-email.status', ['batchId' => '__BATCH_ID__'])
        );

        const MAX_EMAIL_BATCH_SIZE = 100;

        function recipientEmailIsValid(recipient) {
            const email = String(recipient?.email ?? '').trim();

            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        function getSelectedRecipientIndexes() {
            return Array.from(
                emailRecipientOptions.querySelectorAll(
                    'input[type="checkbox"]:checked'
                )
            ).map(checkbox => Number(checkbox.value));
        }

        function updateSendCertificateButton() {
            const availableCount = recipients.filter(
                recipientEmailIsValid
            ).length;

            const isSending =
                sendCertificateButton.dataset.sending === 'true';

            sendCertificateButton.disabled =
                availableCount === 0 || isSending;

            sendCertificateButton.title = availableCount > 0
                ? @json(__('Select recipients to send certificates.'))
                : @json(__('No valid email is available for this recipient.'));
        }

        function updateEmailSelectionState() {
            const selectedIndexes = getSelectedRecipientIndexes();
            const selectedCount = selectedIndexes.length;

            emailSelectedCount.textContent =
                `${selectedCount} ${@json(__('selected'))}`;

            sendSelectedCertificatesButton.textContent =
                `${@json(__('Send selected'))} (${selectedCount})`;

            sendSelectedCertificatesButton.disabled =
                selectedCount === 0 ||
                selectedCount > MAX_EMAIL_BATCH_SIZE ||
                sendCertificateButton.dataset.sending === 'true';
        }

        function renderEmailRecipientOptions() {
            const fragment = document.createDocumentFragment();

            let availableCount = 0;

            recipients.forEach((recipient, index) => {
                const email = String(recipient.email ?? '').trim();
                const emailIsValid = recipientEmailIsValid(recipient);

                if (emailIsValid) {
                    availableCount++;
                }

                const label = document.createElement('label');

                label.className = 'review-email-recipient-option';

                if (!emailIsValid) {
                    label.classList.add('is-disabled');
                }

                const checkbox = document.createElement('input');

                checkbox.type = 'checkbox';
                checkbox.value = String(index);
                checkbox.disabled = !emailIsValid;

                checkbox.addEventListener('change', () => {
                    const selectedCount = getSelectedRecipientIndexes().length;

                    if (selectedCount > MAX_EMAIL_BATCH_SIZE) {
                        checkbox.checked = false;

                        emailSelectionNotice.textContent =
                            @json(__('Maximum 100 recipients per batch.'));
                    } else {
                        emailSelectionNotice.textContent =
                            @json(__('You can select up to 100 recipients per batch.'));
                    }

                    updateEmailSelectionState();
                });

                const details = document.createElement('span');

                details.className = 'review-email-recipient-details';

                const name = document.createElement('span');

                name.className = 'review-email-recipient-name';
                name.textContent = recipient.name || `Recipient ${index + 1}`;

                const address = document.createElement('span');

                address.className = 'review-email-recipient-address';
                address.textContent = emailIsValid
                    ? email
                    : @json(__('No email address available'));

                details.append(name, address);
                label.append(checkbox, details);
                fragment.appendChild(label);
            });

            emailRecipientOptions.replaceChildren(fragment);

            emailEligibleCount.textContent =
                `${availableCount} ${@json(__('valid email recipients'))}`;

            emailSelectionNotice.textContent =
                @json(__('You can select up to 100 recipients per batch.'));

            updateEmailSelectionState();
        }

        function showEmailFeedback(message, type) {
            emailFeedback.hidden = false;
            emailFeedback.textContent = message;

            emailFeedback.classList.remove(
                'is-success',
                'is-error'
            );

            emailFeedback.classList.add(
                type === 'success'
                    ? 'is-success'
                    : 'is-error'
            );
        }

        async function monitorEmailBatch(statusUrl) {
            for (let attempt = 0; attempt < 180; attempt++) {
                await new Promise(resolve => setTimeout(resolve, 5000));

                try {
                    const response = await fetch(statusUrl, {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store',
                    });
                    const result = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        throw new Error(
                            result.message ||
                            @json(__('Unable to check email delivery status.'))
                        );
                    }

                    if ([
                        'completed',
                        'completed_with_errors',
                        'failed',
                    ].includes(result.status)) {
                        const message = result.status === 'failed'
                            ? @json(__('Certificate email delivery failed.'))
                            : @json(__('Email delivery completed: :sent sent, :failed failed.'))
                                .replace(':sent', String(result.sentCount))
                                .replace(':failed', String(result.failedCount));
                        const failedNames = result.failedRecipientNames ?? [];
                        const details = failedNames.length > 0
                            ? ` ${@json(__('Failed recipients:'))} ${failedNames.join(', ')}`
                            : '';

                        showEmailFeedback(
                            message + details,
                            result.status === 'completed' ? 'success' : 'error'
                        );

                        return;
                    }
                } catch (error) {
                    showEmailFeedback(error.message, 'error');

                    return;
                }
            }

            showEmailFeedback(
                @json(__('Email delivery is still processing.')),
                'error'
            );
        }

        function openEmailModal() {
            renderEmailRecipientOptions();

            sendEmailModal.hidden = false;

            sendEmailModal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.classList.add(
                'review-email-modal-open'
            );

            closeEmailModalButton.focus();
        }

        function closeEmailModal() {
            sendEmailModal.hidden = true;

            sendEmailModal.setAttribute(
                'aria-hidden',
                'true'
            );

            document.body.classList.remove(
                'review-email-modal-open'
            );
        }

        sendCertificateButton.addEventListener('click', () => {
            if (sendCertificateButton.dataset.sending === 'true') {
                return;
            }

            emailFeedback.hidden = true;

            openEmailModal();
        });

        closeEmailModalButton.addEventListener(
            'click',
            closeEmailModal
        );

        cancelEmailModalButton.addEventListener(
            'click',
            closeEmailModal
        );

        emailModalBackdrop.addEventListener(
            'click',
            closeEmailModal
        );

        document.addEventListener('keydown', event => {
            if (
                event.key === 'Escape' &&
                !sendEmailModal.hidden
            ) {
                closeEmailModal();
            }
        });

        selectAllEmailRecipients.addEventListener('click', () => {
            const availableCheckboxes = Array.from(
                emailRecipientOptions.querySelectorAll(
                    'input[type="checkbox"]:not(:disabled)'
                )
            );

            availableCheckboxes
                .slice(0, MAX_EMAIL_BATCH_SIZE)
                .forEach(checkbox => {
                    checkbox.checked = true;
                });

            emailSelectionNotice.textContent =
                availableCheckboxes.length > MAX_EMAIL_BATCH_SIZE
                    ? @json(__('Only the first 100 eligible recipients were selected.'))
                    : @json(__('You can select up to 100 recipients per batch.'));

            updateEmailSelectionState();
        });

        clearAllEmailRecipients.addEventListener('click', () => {
            emailRecipientOptions
                .querySelectorAll('input[type="checkbox"]')
                .forEach(checkbox => {
                    checkbox.checked = false;
                });

            emailSelectionNotice.textContent =
                @json(__('You can select up to 100 recipients per batch.'));

            updateEmailSelectionState();
        });

        sendSelectedCertificatesButton.addEventListener('click', async () => {
            const selectedIndexes = getSelectedRecipientIndexes();

            if (selectedIndexes.length === 0) {
                return;
            }

            if (selectedIndexes.length > MAX_EMAIL_BATCH_SIZE) {
                emailSelectionNotice.textContent =
                    @json(__('Maximum 100 recipients per batch.'));

                return;
            }

            if (sendCertificateButton.dataset.sending === 'true') {
                return;
            }

            sendCertificateButton.dataset.sending = 'true';

            sendCertificateLabel.textContent =
                sendCertificateButton.dataset.sendingLabel;

            sendCertificateButton.disabled = true;
            sendSelectedCertificatesButton.disabled = true;
            sendSelectedCertificatesButton.textContent =
                @json(__('Preparing...'));

            emailFeedback.hidden = true;

            try {
                const response = await fetch(sendCertificateUrl, {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',

                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },

                    body: JSON.stringify({
                        recipientIndices: selectedIndexes
                    })
                });

                const result = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(
                        result.message ||
                        @json(__('Unable to queue certificate emails. Please try again.'))
                    );
                }

                closeEmailModal();

                showEmailFeedback(
                    result.message,
                    'success'
                );
                void monitorEmailBatch(
                    emailStatusUrlTemplate.replace(
                        '__BATCH_ID__',
                        encodeURIComponent(result.batchId)
                    )
                );

            } catch (error) {
                showEmailFeedback(
                    error.message,
                    'error'
                );

            } finally {
                delete sendCertificateButton.dataset.sending;

                sendCertificateLabel.textContent =
                    sendCertificateButton.dataset.label;

                updateSendCertificateButton();
                updateEmailSelectionState();
            }
        });

        // MENGAMBIL STYLE DARI STEP 4
        function getStyle(element) {
            const individual =
                editSettings.individual?.[currentIndex]?.[element];

            return {
                ...(editSettings.global?.[element] ?? {}),
                ...(individual ?? {})
            };
        }

        // MENAMPILKAN STYLE SERTIFIKAT
        function renderElement(element, style, content) {
            element.textContent = content;

            element.style.left = style.x + '%';
            element.style.top = style.y + '%';

            element.style.fontFamily =
                `"${style.font_family}", sans-serif`;

            element.style.fontSize = style.font_size + 'px';
            element.style.color = style.color;

            element.style.fontWeight = style.bold ? '700' : '400';
            element.style.fontStyle = style.italic ? 'italic' : 'normal';

            element.style.textDecoration =
                style.underline ? 'underline' : 'none';

            element.style.textAlign = style.alignment;
            element.style.textTransform = style.text_transform || 'none';
        }

        // =====================================================
        // RENDER STEP 4 IMAGE OBJECTS
        // =====================================================

        function renderImageBoxes() {
            imageLayer.replaceChildren();

            const imageBoxes = Array.isArray(editSettings.global?.imageBoxes)
                ? editSettings.global.imageBoxes
                : [];

            imageBoxes.forEach(box => {
                if (!box.src) return;

                const image = document.createElement('img');

                image.className = 'review-image-object';

                image.src = box.src;
                image.alt = box.name || 'Certificate image';

                image.draggable = false;

                image.style.position = 'absolute';
                image.style.left = `${Number(box.x)}%`;
                image.style.top = `${Number(box.y)}%`;
                image.style.width = `${Number(box.width)}%`;
                image.style.height = `${Number(box.height)}%`;

                image.style.objectFit = 'contain';

                imageLayer.appendChild(image);
            });
        }

        // RENDER PREVIEW
        function render() {
            const recipient = recipients[currentIndex];
            renderElement(
                nameElement,
                getStyle('name'),
                recipient.name
            );

            renderElement(
                numberElement,
                getStyle('number'),
                certificateNumbers[currentIndex] ?? ''
            );

            textBoxLayer.replaceChildren();
            const recipientTextBoxes =
                editSettings.individual?.[currentIndex]?.textBoxes;

            const sourceTextBoxes = editSettings.syncTextBoxes
                ? (editSettings.global?.textBoxes ?? [])
                : (recipientTextBoxes ?? editSettings.global?.textBoxes ?? []);

            const textBoxes = [...sourceTextBoxes];

            const legacyTextBox = editSettings.global?.customText;

            if (textBoxes.length === 0 && legacyTextBox?.content) {
                textBoxes.push(legacyTextBox);
            }

            textBoxes.forEach(textBox => {
                const element = document.createElement('div');
                element.className = 'certificate-text';
                renderElement(element, textBox, textBox.content);
                textBoxLayer.append(element);
            }); renderImageBoxes();


            document.getElementById('currentPage').textContent =
                currentIndex + 1;

            document.getElementById('previousPage').disabled =
                currentIndex === 0;

            document.getElementById('nextPage').disabled =
                currentIndex === recipients.length - 1;

            document.querySelectorAll('.recipient-item').forEach((item, index) => {
                item.classList.toggle('active', index === currentIndex);
            });

            updateSendCertificateButton();
        }

        // PILIH NAMA
        document.querySelectorAll('.recipient-item').forEach(item => {
            item.addEventListener('click', () => {
                currentIndex = Number(item.dataset.index);
                render();
            });
        });

        // HALAMAN SEBELUMNYA
        document.getElementById('previousPage').addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                render();
            }
        });

        // HALAMAN SELANJUTNYA
        document.getElementById('nextPage').addEventListener('click', () => {
            if (currentIndex < recipients.length - 1) {
                currentIndex++;
                render();
            }
        });

        // PENCARIAN NAMA
        document.getElementById('searchName').addEventListener('input', function() {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('.recipient-item').forEach(item => {
                item.style.display =
                    item.textContent.toLowerCase().includes(keyword)
                    ? 'flex'
                    : 'none';
            });

        });

        // TAMPILKAN SERTIFIKAT PERTAMA
        render();
    </script>
</body>
</html>
