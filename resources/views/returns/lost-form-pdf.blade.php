<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Pernyataan Tanggung Jawab {{ $borrowing->transaction_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { size: A4; margin: 20mm; }
        body { font-family: 'Times New Roman', times, serif; font-size: 12px; color: #111; }
        .page { padding: 18px 18px 56px; }
        .header { text-align: center; line-height: 1.4; }
        .header-title { font-size: 16px; font-weight: 700; letter-spacing: 0.4px; }
        .header-subtitle { font-size: 12px; font-weight: 700; }
        .header-company { font-size: 11px; font-weight: 700; }
        .header-code { font-size: 12px; font-weight: 700; color: #b91c1c; margin-top: 6px; }
        .divider { border: 0; border-top: 1px solid #111; margin: 12px 0 16px; }
        .section-title { margin-bottom: 6px; }
        .info-table { width: 100%; border: 1px solid #111; border-collapse: collapse; margin-bottom: 14px; }
        .info-table td { padding: 6px 8px; vertical-align: top; }
        .info-table .label { width: 180px; font-weight: 700; }
        .info-table .separator { width: 10px; text-align: center; }
        .items-title { margin: 6px 0 8px; }
        .items-table { width: 100%; border-collapse: collapse; }
        .items-table th, .items-table td { border: 1px solid #111; padding: 6px 8px; text-align: left; }
        .items-table th { font-weight: 700; }
        .statement-box { border: 1px solid #dc2626; padding: 10px 12px; margin: 10px 0 10px; }
        .statement-title { text-align: center; font-weight: 700; margin-bottom: 8px; }
        .statement-list { margin-left: 18px; text-align: justify; }
        .statement-list li { margin-bottom: 6px; }
        .closing { margin-top: 6px; }
        .signature-section { margin-top: 14px; page-break-inside: avoid; }
        .signature-table { width: 100%; border-collapse: collapse; }
        .signature-table td { width: 50%; text-align: center; vertical-align: top; }
        .signature-box { text-align: center; }
        .signature-title { font-size: 11px; line-height: 1.4; }
        .signature-name { margin-top: 40px; font-weight: 700; }
        .signature-name small { font-weight: 400; display: block; margin-top: 4px; }
        .footer { position: fixed; bottom: 12mm; left: 20mm; right: 20mm; text-align: center; font-size: 10px; color: #6b7280; }
    </style>
</head>
<body>
    @php
        $borrowDate = '-';
        if (!empty($borrowing->borrow_date)) {
            $datePart = $borrowing->borrow_date->toDateString();
            $timePart = $borrowing->borrow_time ?? '00:00:00';
            $borrowDate = \Carbon\Carbon::createFromFormat(
                'Y-m-d H:i:s',
                "{$datePart} {$timePart}",
                'Asia/Jakarta'
            )->translatedFormat('d F Y H:i:s');
        }
    @endphp
    <div class="page">
        <div class="header">
            <div class="header-title">FORMULIR TANGGUNG JAWAB KEHILANGAN ALAT</div>
            <div class="header-company">PT. JAKARTA INTERNATIONAL CONTAINER TERMINAL</div>
        </div>

        <hr class="divider">

        <div class="section-title">Yang bertanda tangan di bawah ini:</div>
        <table class="info-table">
            <tbody>
                <tr>
                    <td class="label">Nama</td>
                    <td class="separator">:</td>
                    <td>{{ $borrowing->borrower->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">NIK/ID Karyawan</td>
                    <td class="separator">:</td>
                    <td>{{ $borrowing->borrower->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Nomor Telepon</td>
                    <td class="separator">:</td>
                    <td>{{ $borrowing->borrower->phone ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Alamat Email</td>
                    <td class="separator">:</td>
                    <td>{{ $borrowing->borrower->email ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="section-title">Dengan ini menyatakan dengan sesungguhnya bahwa saya telah kehilangan alat komunikasi milik PT. Jakarta International Container Terminal (JICT) yang dipinjam pada:</div>
        <table class="info-table">
            <tbody>
                <tr>
                    <td class="label">Tanggal Peminjaman</td>
                    <td class="separator">:</td>
                    <td>{{ $borrowDate }}</td>
                </tr>
                <tr>
                    <td class="label">Kode Transaksi</td>
                    <td class="separator">:</td>
                    <td>{{ $borrowing->transaction_code ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Petugas yang Melayani</td>
                    <td class="separator">:</td>
                    <td>{{ $borrowing->officer->name ?? '-' }}</td>
                </tr>
            </tbody>
        </table>

        <div class="items-title">Adapun alat yang hilang adalah sebagai berikut:</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 8%">No.</th>
                    <th style="width: 20%">Kode Alat</th>
                    <th style="width: 44%">Nama Alat</th>
                    <th style="width: 28%">Tipe</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lostItems as $detail)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $detail->equipment->code }}</td>
                        <td>{{ $detail->equipment->name }}</td>
                        <td>{{ $detail->equipment->type->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="statement-box">
            <div class="statement-title">PERNYATAAN TANGGUNG JAWAB</div>
            <ol class="statement-list">
                <li><strong>Saya bertanggung jawab penuh</strong> atas kehilangan alat komunikasi tersebut di atas yang terjadi selama masa peminjaman oleh saya.</li>
                <li><strong>Saya siap menanggung konsekuensi</strong> atas kehilangan alat tersebut sesuai dengan ketentuan dan peraturan yang berlaku di PT. Jakarta International Container Terminal.</li>
                <li><strong>Saya bersedia mengganti</strong> kerugian yang ditimbulkan akibat kehilangan alat tersebut, baik berupa penggantian alat dengan spesifikasi yang sama atau kompensasi finansial sesuai nilai estimasi alat yang hilang.</li>
                <li><strong>Saya menyetujui</strong> pemotongan gaji/kompensasi yang akan dilakukan oleh perusahaan untuk menutupi kerugian akibat kehilangan alat tersebut, dengan mekanisme yang akan ditentukan oleh manajemen perusahaan.</li>
                <li><strong>Saya telah melakukan upaya pencarian</strong> alat yang hilang namun tidak membuahkan hasil, dan saya menyatakan bahwa kehilangan ini terjadi di luar kehendak saya.</li>
                <li><strong>Saya menyatakan</strong> bahwa informasi yang saya berikan dalam surat pernyataan ini adalah benar dan dapat dipertanggungjawabkan secara hukum.</li>
            </ol>
        </div>

        <div class="closing">Demikian surat pernyataan ini saya buat dengan sebenar-benarnya dalam keadaan sadar dan tanpa paksaan dari pihak manapun, untuk dapat dipergunakan sebagaimana mestinya.</div>

        <div class="signature-section">
            <table class="signature-table">
                <tr>
                    <td>
                        <div class="signature-box">
                            <div class="signature-title">
                                Mengetahui,<br>
                                Petugas Inventaris
                            </div>
                            <div class="signature-name">
                                {{ $currentOfficer->name ?? $borrowing->officer->name ?? 'Citra Aulia' }}<br>
                                <small>{{ $currentOfficer->nik ?? $borrowing->officer->nik ?? '3001' }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="signature-box">
                            <div class="signature-title">
                                ..............., ...........................<br>
                                Yang Membuat Pernyataan
                            </div>
                            <div class="signature-name">
                                {{ $borrowing->borrower->name ?? 'Pekerja System' }}<br>
                                <small>{{ $borrowing->borrower->nik ?? '4001' }}</small>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <p>Dokumen ini dihasilkan oleh Radio Inventory Monitoring System (RIMS) - PT. JICT</p>
            <p>Dicetak pada: {{ $printDate ?? now('Asia/Jakarta')->translatedFormat('d F Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
