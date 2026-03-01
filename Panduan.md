# Panduan Lengkap Membuat Website Monitoring System (Seperti Proyek Radio Inventory) Dari Nol

> **Target**: laptop benar-benar kosong (belum ada tools development), sampai aplikasi Laravel monitoring inventory bisa jalan di local.
> 
> **Platform utama panduan**: Windows 10/11.

---

## 1) Gambaran Besar yang Akan Dibangun

Website monitoring system seperti proyek ini umumnya punya modul:

1. Manajemen user & role (Admin/Manager/Petugas/Pekerja)
2. Manajemen inventaris/equipment
3. Peminjaman & pengembalian
4. Tracking status barang (ready/borrowed/damaged/lost)
5. Laporan (CSV/Excel/PDF)
6. Audit log aktivitas
7. Notifikasi email
8. Dashboard statistik

Arsitektur stack (sesuai proyek ini):

- **Backend**: PHP 8.2+, Laravel 12
- **Database**: MySQL 8+
- **Frontend assets**: Vite 7 + Tailwind CSS 4 + Axios
- **Auth API**: Laravel Sanctum
- **File export**: DomPDF + PhpSpreadsheet
- **QR**: Endroid QR Code

---

## 2) Daftar Software yang Wajib Diunduh (Laptop Kosong)

Di bawah ini software **wajib** + **opsional rekomendasi**.

## A. Wajib

1. **Web stack lokal** (pilih salah satu):
   - **Laragon (disarankan untuk Windows, paling praktis)**
   - atau XAMPP/WAMP + setup manual

2. **Git**
   - Untuk clone repository dan version control.

3. **Visual Studio Code**
   - Editor utama.

4. **Composer**
   - Package manager PHP.

5. **Node.js LTS**
   - Untuk Vite/Tailwind build frontend.
   - Disarankan **Node.js 20 LTS atau lebih baru**.

6. **MySQL 8+**
   - Biasanya sudah ikut jika pakai Laragon Full.

7. **phpMyAdmin**
   - Biasanya sudah ikut Laragon/XAMPP untuk kelola DB via browser.

## B. Opsional tapi Sangat Membantu

1. **Postman / Insomnia** (uji API)
2. **DBeaver / MySQL Workbench** (opsional pengelola DB desktop)
3. **Mailpit / Mailhog** (uji email lokal)
4. **Docker Desktop** (opsional jika ingin lingkungan containerized)

---

## 3) Urutan Instalasi dari Nol (Disarankan)

Ikuti urutan ini supaya minim error dependency.

1. Install **Laragon Full**
2. Install **Git**
3. Install **VS Code**
4. Install **Composer**
5. Install **Node.js LTS**
6. Restart laptop

Setelah restart, cek versi di PowerShell/CMD:

```powershell
php -v
composer -V
node -v
npm -v
git --version
mysql --version
```

Jika salah satu command tidak dikenal:
- cek PATH environment variable,
- atau reinstall software tersebut.

---

## 4) Ekstensi PHP yang Wajib Aktif untuk Laravel

Pastikan ekstensi ini aktif di `php.ini`:

- `openssl`
- `pdo`
- `pdo_mysql`
- `mbstring`
- `tokenizer`
- `xml`
- `ctype`
- `json`
- `fileinfo`
- `curl`
- `zip`
- `gd` (disarankan untuk proses gambar/PDF tertentu)

Cara cepat cek modul aktif:

```powershell
php -m
```

---

## 5) Setup MySQL + phpMyAdmin

Jika pakai Laragon:

1. Buka Laragon
2. Start **Apache/Nginx** dan **MySQL**
3. Buka menu Laragon ke **Database** atau buka phpMyAdmin (biasanya `http://localhost/phpmyadmin`)
4. Buat database baru:
   - Nama: `radio_inventory_db`
   - Charset: `utf8mb4`
   - Collation: `utf8mb4_unicode_ci`

Jika Anda sudah punya file SQL (misal `radio_inventory_db.sql`), import lewat phpMyAdmin:

1. Pilih database `radio_inventory_db`
2. Tab **Import**
3. Pilih file `.sql`
4. Klik **Go**

---

## 6) Membuat Project Laravel dari Nol

Masuk ke folder kerja (contoh):

```powershell
cd D:\laragon\www
composer create-project laravel/laravel radio-inventory
cd radio-inventory
```

Inisialisasi git (jika belum):

```powershell
git init
```

---

## 7) Install Package Backend (Composer)

Install package inti agar setara proyek ini:

```powershell
composer require laravel/sanctum
composer require barryvdh/laravel-dompdf dompdf/dompdf
composer require phpoffice/phpspreadsheet:2.1
composer require endroid/qr-code:^4.0
```

Dev package (opsional tapi direkomendasikan):

```powershell
composer require --dev laravel/pint laravel/pail mockery/mockery fakerphp/faker nunomaduro/collision
```

---

## 8) Install Package Frontend (Node/NPM)

Install package frontend sesuai proyek ini:

```powershell
npm install -D vite laravel-vite-plugin tailwindcss @tailwindcss/vite concurrently
npm install axios
```

Lalu jalankan:

```powershell
npm install
```

> Catatan: `npm install` akan membaca `package.json`. Jika package sudah ditulis di sana, satu command ini biasanya cukup.

---

## 9) Konfigurasi Environment `.env`

1. Copy file env:

```powershell
copy .env.example .env
```

2. Generate app key:

```powershell
php artisan key:generate
```

3. Isi minimal konfigurasi `.env`:

```env
APP_NAME="Radio Inventory"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=radio_inventory_db
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@radioinventory.local"
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 10) Setup Database Laravel

Jika membuat skema dari migration Laravel:

```powershell
php artisan migrate
php artisan db:seed
```

Jika pakai SQL dump existing:
- import SQL dulu ke phpMyAdmin,
- lalu jalankan migration tambahan jika diperlukan.

Buat symlink storage untuk file upload:

```powershell
php artisan storage:link
```

---

## 11) Menjalankan Aplikasi (Development)

Jalankan 3 proses ini di terminal terpisah:

```powershell
php artisan serve
```

```powershell
php artisan queue:listen --tries=1
```

```powershell
npm run dev
```

Atau satu command (jika script sudah dibuat di `composer.json`):

```powershell
composer run dev
```

---

## 12) Struktur Kode yang Disarankan (Seperti Proyek Ini)

Gunakan pola berlapis agar scalable:

1. **Controller Layer**
   - Validasi request & return response
2. **Service Layer**
   - Logika bisnis utama
3. **Repository Layer**
   - Query data/akses DB
4. **Model Layer**
   - Relasi Eloquent
5. **Request Class**
   - Validasi per endpoint/form
6. **Middleware**
   - Auth, role, active user, logging activity, IP restriction

Contoh service yang perlu dibuat:
- `AuthService`
- `EquipmentService`
- `BorrowingService`
- `ReturnService`
- `ReportService`
- `DashboardService`

---

## 13) Tahapan Implementasi Fitur (Roadmap Praktis)

### Tahap 1 — Fondasi

1. Setup auth login/register + role
2. Buat migration tabel inti:
   - users
   - roles
   - equipment_types
   - equipment_statuses
   - equipment
   - borrowing_transactions
   - borrowing_details
   - return_transactions
   - return_details
   - audit_logs

### Tahap 2 — Inventory

1. CRUD equipment
2. Upload foto equipment
3. QR code generate per equipment
4. Riwayat peminjaman per equipment

### Tahap 3 — Borrow & Return

1. Borrow multiple item per transaksi
2. Return per item + kondisi (`good/damaged/lost/other`)
3. Upload bukti kerusakan/kehilangan
4. Update status otomatis + log audit

### Tahap 4 — Reporting & Dashboard

1. Dashboard ringkasan statistik
2. Export CSV/XLSX/PDF
3. Filter tanggal/status/user

### Tahap 5 — Notifikasi & Hardening

1. Email notifikasi event penting
2. Rate limiting endpoint
3. Restriksi IP opsional
4. Testing feature + unit

---

## 14) Stored Procedure (Jika Dipakai Seperti Proyek Ini)

Siapkan SP berikut di MySQL:

- `sp_borrow_equipment`
- `sp_return_equipment`
- `sp_get_equipment_status_summary`
- `sp_get_user_activity_summary`

Cara aman:
1. Simpan script SP di file SQL terpisah (`database/sql/procedures.sql`)
2. Jalankan saat inisialisasi DB
3. Dokumentasikan versi SP agar sinkron dengan kode aplikasi

---

## 15) Testing & Quality Check

Jalankan test:

```powershell
php artisan test
```

Format code (opsional, recommended):

```powershell
vendor\bin\pint
```

Cek route:

```powershell
php artisan route:list
```

Cek konfigurasi cache:

```powershell
php artisan optimize:clear
```

---

## 16) Checklist “Siap Pakai”

Sebelum menyatakan project siap dipakai lokal, pastikan:

- [ ] `php artisan serve` berjalan normal
- [ ] `npm run dev` berjalan normal
- [ ] Login bisa dilakukan
- [ ] CRUD equipment jalan
- [ ] Borrow/return flow jalan
- [ ] Upload file jalan
- [ ] Export PDF/XLSX/CSV berhasil
- [ ] Queue listener aktif dan email terkirim (atau tertangkap Mailpit)
- [ ] Tidak ada error merah di log `storage/logs/laravel.log`

---

## 17) Troubleshooting Paling Umum

1. **Error Composer memory/dependency**
   - update composer, lalu `composer clear-cache`.

2. **`php`/`composer`/`node` tidak dikenali**
   - perbaiki PATH Windows, restart terminal.

3. **DB connection refused**
   - cek MySQL service hidup, host/port/user/password di `.env`.

4. **Vite gagal build**
   - hapus `node_modules` + `package-lock.json`, lalu `npm install` ulang.

5. **Storage image 404**
   - jalankan `php artisan storage:link`.

6. **Queue/email tidak jalan**
   - pastikan `php artisan queue:listen` aktif dan konfigurasi mail benar.

---

## 18) Alur Cepat Jika Tujuan Anda Menjalankan Proyek Ini (Bukan Bangun Ulang)

Jika repository sudah ada dan Anda hanya ingin menjalankan project ini:

```powershell
git clone <repository-url>
cd radio-inventory
composer install
copy .env.example .env
php artisan key:generate
npm install
```

Lalu setup DB + migrate/seed/import SQL, kemudian jalankan:

```powershell
composer run dev
```

---

## 19) Rekomendasi Versi Stabil (Praktis)

- PHP: **8.2.x**
- Laravel: **12.x**
- MySQL: **8.0.x**
- Node.js: **20 LTS**
- Composer: versi terbaru stabil
- OS: Windows 10/11 64-bit

Dengan kombinasi ini, kompatibilitas dengan stack proyek ini paling aman.

---

## 20) Penutup

Dengan mengikuti langkah di atas, Anda bisa:

1. Menyiapkan laptop kosong menjadi environment development siap pakai
2. Membangun sistem monitoring inventory setara proyek ini secara bertahap
3. Menjalankan project existing dengan dependency lengkap dan minim error setup

Jika diinginkan, panduan ini bisa dilanjutkan ke versi **"production deployment"** (VPS/Cloud, domain, SSL, Nginx, CI/CD, backup, monitoring, hardening keamanan).
