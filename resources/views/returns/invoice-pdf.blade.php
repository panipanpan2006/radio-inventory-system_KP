<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pengembalian {{ $return->transaction_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        @page { size: A4; margin: 20mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #111827; }
        .page { padding: 20px; }
        .card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 24px; }
        .title { text-align: center; font-size: 20px; font-weight: 700; letter-spacing: 1px; }
        .code { text-align: center; font-size: 10px; color: #6b7280; margin-top: 4px; }
        .row { display: flex; justify-content: space-between; margin-top: 18px; }
        .label { font-size: 10px; color: #6b7280; margin-bottom: 4px; }
        .value { font-size: 13px; font-weight: 600; color: #111827; }
        .value-small { font-size: 12px; font-weight: 600; color: #374151; margin-top: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; font-size: 11px; }
        thead { background: #f3f4f6; }
        th { text-align: left; padding: 8px 6px; color: #374151; border-bottom: 1px solid #e5e7eb; }
        td { padding: 8px 6px; border-bottom: 1px solid #f3f4f6; }
        .pl-4 { padding-left: 12px; }
        .footer { margin-top: 14px; text-align: center; font-size: 10px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <div class="title">{{ session('locale') === 'en' ? 'RETURN' : 'PENGEMBALIAN' }}</div>
            <div class="code">{{ $return->transaction_code }}</div>

            <div class="row">
                <div>
                    <div class="label">{{ session('locale') === 'en' ? 'Borrower' : 'Peminjam' }}</div>
                    <div class="value">{{ $return->borrowingTransaction->borrower->name ?? '-' }}</div>
                    <div class="value-small">{{ $return->borrowingTransaction->borrower->nik ?? '-' }}</div>
                </div>
                <div style="text-align: right;">
                    <div class="label">{{ session('locale') === 'en' ? 'Time' : 'Waktu' }}</div>
                    @php
                        $returnDateTime = '-';
                        if (!empty($return->return_date)) {
                            $datePart = $return->return_date->toDateString();
                            $timePart = $return->return_time ?? '00:00:00';
                            $returnDateTime = \Carbon\Carbon::createFromFormat(
                                'Y-m-d H:i:s',
                                "{$datePart} {$timePart}",
                                'Asia/Jakarta'
                            )
                                ->locale(app()->getLocale())
                                ->translatedFormat(session('locale') === 'en' ? 'M d Y, H:i' : 'd M Y, H:i');
                        }
                    @endphp
                    <div class="value">{{ $returnDateTime }}</div>
                    <div style="margin-top: 10px;">
                        <div class="label">{{ session('locale') === 'en' ? 'Officer' : 'Petugas' }}</div>
                        <div class="value">{{ $return->receiverOfficer->name ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th class="pl-4">{{ session('locale') === 'en' ? 'Equipment Name' : 'Nama Alat' }}</th>
                        <th>{{ session('locale') === 'en' ? 'Equipment Code' : 'Kode Alat' }}</th>
                        <th>{{ session('locale') === 'en' ? 'Equipment Type' : 'Tipe Alat' }}</th>
                        <th>{{ session('locale') === 'en' ? 'Condition' : 'Kondisi Alat' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($return->details as $detail)
                        @php
                            $condition = $detail->returned_condition ?? 'returned';
                            $conditionLabel = match ($condition) {
                                'good' => 'Dikembalikan',
                                'other' => 'Belum Dikembalikan',
                                'returned' => 'Dikembalikan',
                                'damaged' => 'Rusak',
                                'lost' => 'Hilang',
                                'not_returned' => 'Belum Dikembalikan',
                                default => 'Dikembalikan'
                            };
                        @endphp
                        <tr>
                            <td class="pl-4">{{ $detail->equipment->name }}</td>
                            <td>{{ $detail->equipment->code }}</td>
                            <td>{{ $detail->equipment->type->name ?? '-' }}</td>
                            <td>{{ $conditionLabel }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                <p>{{ session('locale') === 'en' ? 'This document is generated automatically by Radio Inventory System' : 'Dokumen ini digenerate secara otomatis oleh Radio Inventory System' }}</p>
                <p>© 2026 PT. Jakarta International Container Terminal (JICT)</p>
            </div>
        </div>
    </div>
</body>
</html>
