<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <style>
        @page { size: 243pt 153pt; margin: 0; }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
        }
        html, body {
            width: 243pt;
            height: 153pt;
            overflow: hidden;
            background: #edf2f8;
        }
        .page {
            width: 243pt;
            height: 153pt;
            padding: 6pt;
        }
        .card {
            width: 231pt;
            height: 141pt;
            border-radius: 10pt;
            border: .7pt solid #d2dae7;
            background: linear-gradient(180deg, #eef4fc 0%, #f8fbff 100%);
            overflow: hidden;
            padding: 8pt;
        }
        .header {
            width: 100%;
            display: table;
            margin-bottom: 6pt;
        }
        .title,
        .logo-cell {
            display: table-cell;
            vertical-align: middle;
        }
        .title {
            font-size: 6pt;
            font-weight: 700;
            letter-spacing: .4pt;
            color: #193a70;
            text-transform: uppercase;
        }
        .logo-cell {
            text-align: right;
            width: 62pt;
        }
        .logo-wrap {
            display: inline-block;
            border-radius: 5pt;
            border: .5pt solid #d7deea;
            background: #fff;
            padding: 2pt 5pt;
            line-height: 0;
        }
        .logo {
            height: 10pt;
            width: auto;
            max-width: 48pt;
            display: block;
        }
        .content {
            width: 100%;
            display: table;
            height: 108pt;
        }
        .qr-cell,
        .info-cell {
            display: table-cell;
            vertical-align: top;
        }
        .qr-cell {
            width: 66pt;
        }
        .qr-wrap {
            width: 60pt;
            height: 60pt;
            border-radius: 5pt;
            border: .6pt solid #d4dce8;
            background: #fff;
            padding: 3pt;
            overflow: hidden;
        }
        .qr-wrap img {
            width: 100%;
            height: 100%;
            border-radius: 2.5pt;
            display: block;
        }
        .info-cell {
            padding-left: 4pt;
        }
        .name {
            font-size: {{ max(8, min((int)($nameFontSize ?? 11), 11)) }}pt;
            line-height: 1.12;
            font-weight: 700;
            color: #102a4f;
            max-height: 28pt;
            overflow: hidden;
            margin-bottom: 3pt;
        }
        .name-line {
            display: block;
        }
        .nik {
            font-size: {{ max(7, min((int)($nikFontSize ?? 9), 9)) }}pt;
            color: #374a66;
            margin-bottom: 6pt;
            line-height: 1.1;
            font-weight: 600;
        }
        .instruction {
            font-size: 7pt;
            line-height: 1.28;
            color: #1f2f46;
            margin-bottom: 5pt;
            max-height: 24pt;
            overflow: hidden;
        }
        .created {
            font-size: 6.6pt;
            color: #4a5b75;
            line-height: 1.1;
        }
    </style>
</head>
<body>
    @php
        $qrImage = $qrBase64 ? 'data:image/png;base64,' . $qrBase64 : '';
        $logoImage = $logoBase64 ? 'data:image/jpeg;base64,' . $logoBase64 : '';
    @endphp
    <div class="page">
        <div class="card">
            <div class="header">
                <div class="title">{{ __('Kartu QR Inventaris') }}</div>
                <div class="logo-cell">
                    @if ($logoImage !== '')
                        <span class="logo-wrap">
                            <img class="logo" src="{{ $logoImage }}" alt="JICT Logo">
                        </span>
                    @endif
                </div>
            </div>

            <div class="content">
                <div class="qr-cell">
                    <div class="qr-wrap">
                        @if ($qrImage !== '')
                            <img src="{{ $qrImage }}" alt="QR Code">
                        @endif
                    </div>
                </div>
                <div class="info-cell">
                    <div class="name">
                        @foreach (($nameLines ?? [$user->name]) as $line)
                            <span class="name-line">{{ $line }}</span>
                        @endforeach
                    </div>
                    <div class="nik">{{ $user->nik }}</div>
                    <div class="instruction">{{ $pdfInstruction ?? __('Show this QR to inventory officer.') }}</div>
                    <div class="created">{{ __('Terdaftar') }} {{ $createdAtText ?? now()->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
