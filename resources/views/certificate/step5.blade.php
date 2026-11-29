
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

                    <a href="{{ route('certificate-export.zip') }}" class="download-button zip">
                        {{ __('Download (ZIP)') }}
                    </a>

                    <a href="{{ route('certificate-export.pdf') }}" class="download-button pdf">
                        {{ __('Download PDF') }}
                    </a>
                </div>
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
        const numberSettings = @json($numberSettings);
        const editSettings = @json($editSettings);

        let currentIndex = 0;

        const nameElement = document.getElementById('nameElement');
        const numberElement = document.getElementById('numberElement');
        const textBoxLayer = document.getElementById('textBoxLayer');
        const imageLayer = document.getElementById('imageLayer');

        const romanMonths = {
            1: 'I', 2: 'II', 3: 'III', 4: 'IV',
            5: 'V', 6: 'VI', 7: 'VII', 8: 'VIII',
            9: 'IX', 10: 'X', 11: 'XI', 12: 'XII'
        };

        // MENGHASILKAN NOMOR SERTIFIKAT
        function buildNumber() {
            const fields = Array.isArray(numberSettings.fields)
                ? numberSettings.fields
                : [];

            if (fields.length === 0) return '';

            const today = new Date();

            const globalMonth = Number(numberSettings.month);
            const globalYear = Number(numberSettings.year);

            function toRoman(number) {
                const map = [
                    [1000, 'M'],
                    [900, 'CM'],
                    [500, 'D'],
                    [400, 'CD'],
                    [100, 'C'],
                    [90, 'XC'],
                    [50, 'L'],
                    [40, 'XL'],
                    [10, 'X'],
                    [9, 'IX'],
                    [5, 'V'],
                    [4, 'IV'],
                    [1, 'I']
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

                return `${value}${({ 1: 'st', 2: 'nd', 3: 'rd' }[value % 10] || 'th')}`;
            }

            function localizedMonthName(month) {
                return new Intl.DateTimeFormat(
                    document.documentElement.lang || undefined,
                    { month: 'long' }
                ).format(new Date(globalYear, month - 1, 1));
            }

            const values = fields.map(field => {
                const config = field.config || {};

                switch (field.type) {
                    case 'text':
                    case 'code':
                        return String(config.value ?? field.value ?? '');

                    case 'number': {
                        const number =
                            Number(config.start || 1) + currentIndex;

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
                            return toRoman(month);
                        }

                        if (config.style === 'roman_lower') {
                            return toRoman(month).toLowerCase();
                        }

                        if (config.style === 'month_name') {
                            return localizedMonthName(month);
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

                    default:
                        return String(config.value ?? field.value ?? '');
                }
            });

            return values.join(numberSettings.separator || '/');
        }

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
                buildNumber()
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
