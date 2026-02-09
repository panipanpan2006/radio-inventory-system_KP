<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengembalian</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827;">
    <h2>Laporan Pengembalian Alat</h2>
    <p><strong>Status:</strong> {{ strtoupper($condition ?? '-') }}</p>
    <p><strong>Kode Transaksi:</strong> {{ $transaction->transaction_code ?? '-' }}</p>
    <p><strong>Pekerja:</strong> {{ $transaction->borrowingTransaction?->borrower?->name ?? '-' }}</p>
    <p><strong>Petugas:</strong> {{ $transaction->receiverOfficer?->name ?? '-' }}</p>

    <hr>

    <p><strong>Kode Alat:</strong> {{ $detail?->equipment?->code ?? '-' }}</p>
    <p><strong>Nama Alat:</strong> {{ $detail?->equipment?->name ?? '-' }}</p>
    <p><strong>Tipe Alat:</strong> {{ $detail?->equipment?->type?->name ?? '-' }}</p>
    <p><strong>Keterangan:</strong> {{ $detail?->damage_description ?? '-' }}</p>

    <p>Silakan cek lampiran jika tersedia.</p>
</body>
</html>
