<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <style>
        @page { size: A4 landscape; margin: 18pt; }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", serif;
        }
        body {
            background: #edf2f8;
            color: #1f2f46;
        }
        .page {
            width: 100%;
        }
        .card {
            width: 100%;
            border-radius: 28px;
            border: 1px solid #c9d5e6;
            background: linear-gradient(135deg, #dfe9f3 0%, #eef5fc 48%, #ffffff 100%);
            overflow: hidden;
            page-break-inside: avoid;
        }
        .main {
            padding: 30px;
            page-break-inside: avoid;
        }
        .columns {
            width: 100%;
            display: table;
            table-layout: fixed;
            page-break-inside: avoid;
        }
        .left,
        .right {
            display: table-cell;
            vertical-align: top;
        }
        .left {
            width: 270px;
        }
        .right {
            padding-left: 24px;
        }
        .brand-wrap {
            text-align: right;
            margin-bottom: 16px;
        }
        .logo-badge {
            display: inline-block;
            border-radius: 16px;
            border: 1px solid #ced8e8;
            background: #fff;
            min-height: 56px;
            padding: 8px 12px;
            line-height: 0;
        }
        .logo {
            height: 32px;
            width: auto;
            max-width: 180px;
            display: block;
        }
        .qr-wrap {
            width: 240px;
            height: 240px;
            border-radius: 22px;
            border: 1px solid #d4dce8;
            background: #fff;
            padding: 14px;
            overflow: hidden;
        }
        .qr-wrap img {
            width: 212px;
            height: 212px;
            border-radius: 12px;
            display: block;
        }
        .created {
            margin-top: 12px;
            text-align: center;
            font-size: 13px;
            color: #4e6384;
        }
        .name {
            font-size: 26px;
            line-height: 1.2;
            font-weight: 600;
            color: #1b2a40;
            margin-bottom: 8px;
        }
        .nik {
            font-size: 16px;
            color: #333f52;
            line-height: 1.3;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .instruction {
            font-size: 14px;
            line-height: 1.5;
            color: #4a5568;
        }
        .footer {
            background: rgba(86, 118, 168, 0.1);
            border-top: 1px solid rgba(167, 187, 217, 0.45);
            padding: 12px 28px;
            page-break-inside: avoid;
        }
        .footer ul {
            list-style: none;
        }
        .footer li {
            font-size: 11.5px;
            line-height: 1.35;
            color: #2f405a;
            margin-bottom: 4px;
        }
        .footer li:last-child {
            margin-bottom: 0;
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
            <div class="main">
                <div class="columns">
                    <div class="left">
                        <div class="qr-wrap">
                            @if ($qrImage !== '')
                                <img src="{{ $qrImage }}" alt="QR Code">
                            @endif
                        </div>
                        <div class="created">
                            {{ app()->getLocale() === 'en' ? 'Created' : 'Dibuat' }} {{ $createdAtText ?? now()->format('d-m-Y H:i') }}
                        </div>
                    </div>

                    <div class="right">
                        <div class="brand-wrap">
                            @if ($logoImage !== '')
                                <span class="logo-badge">
                                    <img class="logo" src="{{ $logoImage }}" alt="JICT Logo">
                                </span>
                            @endif
                        </div>
                        <div class="name">{{ $user->name ?? '-' }}</div>
                        <div class="nik">{{ $user->nik ?? '-' }}</div>
                        <div class="instruction">
                            {{ app()->getLocale() === 'en'
                                ? 'Show this QR code to the inventory officer when borrowing or returning equipment.'
                                : 'Tunjukkan QR Code ini kepada Petugas Inventaris saat meminjam atau mengembalikan alat.' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <ul>
                    <li>{{ app()->getLocale() === 'en' ? '* Save a screenshot on your phone.' : '* Simpan screenshot di ponsel Anda.' }}</li>
                    <li>{{ app()->getLocale() === 'en' ? '* You may print or laminate it (optional).' : '* Anda dapat mencetak atau melaminasi kartu ini (opsional).' }}</li>
                    <li>{{ app()->getLocale() === 'en' ? '* Show this QR code to the officer when needed.' : '* Tunjukkan QR Code ini kepada petugas saat diperlukan.' }}</li>
                    <li>{{ app()->getLocale() === 'en' ? '* Do not share this code with others.' : '* Jangan bagikan kode ini kepada orang lain.' }}</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
