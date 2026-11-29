<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Your ProCert certificate is ready') }}</title>
</head>

<body style="
    margin: 0;
    padding: 32px 16px;
    background: #f4f6fb;
    font-family: Arial, sans-serif;
    color: #202a3b;
">

    <div style="
        max-width: 560px;
        margin: 0 auto;
        padding: 32px;
        border: 1px solid #e4e9f2;
        border-radius: 14px;
        background: #ffffff;
    ">

        <div style="
            margin-bottom: 24px;
            color: #315efb;
            font-size: 22px;
            font-weight: 800;
        ">
            ProCert
        </div>

        <h1 style="
            margin: 0 0 16px;
            font-size: 22px;
            line-height: 1.4;
        ">
            {{ __('Your ProCert certificate is ready') }}
        </h1>

        <p style="
            margin: 0 0 12px;
            font-size: 14px;
            line-height: 1.7;
        ">
            {{ __('Hello :name,', ['name' => $recipientName]) }}
        </p>

        <p style="
            margin: 0 0 18px;
            color: #65738a;
            font-size: 13px;
            line-height: 1.7;
        ">
            {{ __('Your certificate is attached to this email as a PDF file.') }}
        </p>

        @if ($certificateNumber !== '')
            <div style="
                margin-bottom: 20px;
                padding: 13px 15px;
                border: 1px solid #e1e8f8;
                border-radius: 8px;
                background: #f6f8ff;
            ">
                <div style="
                    margin-bottom: 5px;
                    color: #8290a4;
                    font-size: 11px;
                ">
                    {{ __('Certificate Number') }}
                </div>

                <strong style="
                    color: #315efb;
                    font-size: 14px;
                ">
                    {{ $certificateNumber }}
                </strong>
            </div>
        @endif

        <p style="
            margin: 0;
            color: #8a96a8;
            font-size: 11px;
            line-height: 1.6;
        ">
            {{ __('This email was generated automatically by ProCert.') }}
        </p>

    </div>

</body>
</html>