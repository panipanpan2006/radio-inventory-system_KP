<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Peminjaman {{ $transaction->transaction_code }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        @page { size: A4; margin: 20mm; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #111827;
        }
        .page {
            padding: 20px;
        }
        .card {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 24px;
        }
        .title {
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .code {
            text-align: center;
            font-size: 10px;
            color: #6b7280;
            margin-top: 4px;
        }
        .row {
            display: table;
            width: 100%;
            margin-top: 18px;
        }
        .row-left,
        .row-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .row-right {
            text-align: right;
        }
        .label {
            font-size: 10px;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .value {
            font-size: 13px;
            font-weight: 600;
            color: #111827;
        }
        .value-small {
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            margin-top: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
            font-size: 11px;
        }
        thead {
            background: #f3f4f6;
        }
        th {
            text-align: left;
            padding: 8px 6px;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }
        td {
            padding: 8px 6px;
            border-bottom: 1px solid #f3f4f6;
        }
        .pl-4 {
            padding-left: 12px;
        }
        .notes {
            margin-top: 16px;
            border-top: 1px solid #e5e7eb;
            padding-top: 12px;
            font-size: 11px;
        }
        .notes-title {
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }
        .notes ul {
            padding-left: 16px;
            line-height: 1.5;
        }
        .footer {
            margin-top: 14px;
            text-align: center;
            font-size: 10px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <div class="title">PEMINJAMAN</div>
            <div class="code">{{ $transaction->transaction_code }}</div>

            <div class="row">
                <div class="row-left">
                    <div class="label">Peminjam</div>
                    <div class="value">{{ $transaction->borrower->name }}</div>
                    <div class="value-small">{{ $transaction->borrower->nik }}</div>
                </div>
                <div class="row-right">
                    <div class="label">Waktu</div>
                    @php
                        $borrowDateTime = '-';
                        if (!empty($transaction->borrow_date)) {
                            $datePart = $transaction->borrow_date->toDateString();
                            $timePart = $transaction->borrow_time ?? '00:00:00';
                            $borrowDateTime = \Carbon\Carbon::createFromFormat(
                                'Y-m-d H:i:s',
                                "{$datePart} {$timePart}",
                                'Asia/Jakarta'
                            )->format('n/j/Y, g:i:s A');
                        }
                    @endphp
                    <div class="value">{{ $borrowDateTime }}</div>
                    <div style="margin-top: 10px;">
                        <div class="label">Petugas</div>
                        <div class="value">{{ $transaction->officer->name ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th class="pl-4">Nama Alat</th>
                        <th>Kode Alat</th>
                        <th>Tipe Alat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaction->details as $detail)
                        <tr>
                            <td class="pl-4">{{ $detail->equipment->name }}</td>
                            <td>{{ $detail->equipment->code }}</td>
                            <td>{{ $detail->equipment->type->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="notes">
                <div class="notes-title">Notes:</div>
                <ul>
                    <li>Alat harus dikembalikan dalam kondisi baik sebelum tanggal {{ \Carbon\Carbon::parse($transaction->expected_return_date)->format('d M Y') }}</li>
                    <li>Kerusakan atau kehilangan menjadi tanggung jawab peminjam</li>
                    <li>Keterlambatan pengembalian akan dicatat dalam sistem</li>
                </ul>
            </div>

            <div class="footer">
                <p>Dokumen ini digenerate secara otomatis oleh Radio Inventory System</p>
                <p>© 2026 PT. Jakarta International Container Terminal (JICT)</p>
            </div>
        </div>
    </div>
</body>
</html>
