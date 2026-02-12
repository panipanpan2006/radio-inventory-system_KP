<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'en' ? 'Return Report' : 'Laporan Pengembalian' }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827;">
    <h2>{{ app()->getLocale() === 'en' ? 'Equipment Return Report' : 'Laporan Pengembalian Alat' }}</h2>
    <p><strong>{{ app()->getLocale() === 'en' ? 'Status' : 'Status' }}:</strong> {{ strtoupper($condition ?? '-') }}</p>
    <p><strong>{{ app()->getLocale() === 'en' ? 'Transaction Code' : 'Kode Transaksi' }}:</strong> {{ $transaction->transaction_code ?? '-' }}</p>
    <p><strong>{{ app()->getLocale() === 'en' ? 'Worker' : 'Pekerja' }}:</strong> {{ $transaction->borrowingTransaction?->borrower?->name ?? '-' }}</p>
    <p><strong>{{ app()->getLocale() === 'en' ? 'Officer' : 'Petugas' }}:</strong> {{ $transaction->receiverOfficer?->name ?? '-' }}</p>

    <hr>

    <p><strong>{{ app()->getLocale() === 'en' ? 'Equipment Code' : 'Kode Alat' }}:</strong> {{ $detail?->equipment?->code ?? '-' }}</p>
    <p><strong>{{ app()->getLocale() === 'en' ? 'Equipment Name' : 'Nama Alat' }}:</strong> {{ $detail?->equipment?->name ?? '-' }}</p>
    <p><strong>{{ app()->getLocale() === 'en' ? 'Equipment Type' : 'Tipe Alat' }}:</strong> {{ $detail?->equipment?->type?->name ?? '-' }}</p>
    <p><strong>{{ app()->getLocale() === 'en' ? 'Notes' : 'Keterangan' }}:</strong> {{ $detail?->damage_description ?? '-' }}</p>

    <p>{{ app()->getLocale() === 'en' ? 'Please check the attachment if available.' : 'Silakan cek lampiran jika tersedia.' }}</p>
</body>
</html>
