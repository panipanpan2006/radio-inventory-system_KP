<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QR Code</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: DejaVu Sans, sans-serif; color: #111827; }
        .container { width: 100%; padding: 24px; }
        .card { border: none; border-radius: 10px; padding: 20px; background: linear-gradient(180deg, #e2f0ff 0%, #ffffff 100%); }
        .header { display: flex; justify-content: space-between; align-items: flex-start; }
        .logo-box { background: #ffffff; border: none; border-radius: 10px; padding: 6px; }
        .logo { width: 120px; display: block; }
        .content { display: flex; gap: 24px; margin-top: 20px; }
        .qr-box { background: #ffffff; border: none; border-radius: 10px; padding: 10px; width: 240px; height: 240px; display: flex; align-items: center; justify-content: center; }
        .qr { width: 220px; height: 220px; display: flex; align-items: center; justify-content: center; }
        .name { font-size: 18px; font-weight: 700; margin-top: 0; }
        .nik { font-size: 12px; color: #6b7280; margin-top: 2px; }
        .instruction { margin-top: 8px; font-size: 12px; color: #111827; }
        .tip { margin-top: 20px; text-align: left; border: none; background: #e6f0ff; padding: 12px; border-radius: 0; font-size: 12px; }
        .tip ul { margin: 8px 0 0 0; padding-left: 14px; font-family: "Times New Roman", serif; }
        .tip li { list-style: none; margin: 6px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div></div>
                @if(!empty($logoBase64))
                    <div class="logo-box">
                        <img src="data:image/jpeg;base64,{{ $logoBase64 }}" alt="Logo" class="logo" />
                    </div>
                @endif
            </div>

            <div class="content">
                <div class="qr-box">
                    <div class="qr">
                        @if(!empty($qrBase64))
                            <img src="data:image/png;base64,{{ $qrBase64 }}" alt="QR Code" style="width:100%; height:100%; object-fit:contain;" />
                        @else
                            <div>QR Code tidak tersedia</div>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="name">{{ $user->name ?? '-' }}</div>
                    <div class="nik">{{ $user->nik ?? '-' }}</div>
                    <div class="instruction">Tunjukkan QR Code ini kepada Petugas Inventaris saat meminjam atau mengembalikan alat</div>
                </div>
            </div>

            <div class="tip">
                <strong>TIPS MENGGUNAKAN QR CODE:</strong>
                <ul>
                    <li>* Simpan screenshot di HP</li>
                    <li>* Boleh lakukan Print/Laminating (opsional)</li>
                    <li>* QR Code ditunjukkan pada Petugas</li>
                    <li>* Jangan bagikan ke orang lain</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
