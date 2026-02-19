# 📻 Radio Inventory Monitoring System

<p align="center">
  <strong>Made by Ivan Admaja Kuncoro © 2026</strong><br>
  <em>Built with ❤️ for PT. Jakarta International Container Terminal (JICT)</em>
</p>

---

## 🎯 Problem Statement

PT. JICT menghadapi tantangan dalam pengelolaan inventaris alat komunikasi radio, termasuk:
- **Kehilangan tracking** peralatan yang dipinjam karyawan lapangan
- **Keterlambatan pengembalian** tanpa sistem monitoring yang jelas
- **Kesulitan audit** kondisi peralatan sebelum dan sesudah peminjaman
- **Tidak ada visibilitas real-time** ketersediaan equipment
- **Proses manual** yang memakan waktu dan rawan human error

## 💡 Solution

Sistem monitoring inventaris radio berbasis web yang memberikan:
- ✅ Real-time tracking peminjaman dan pengembalian alat
- ✅ Role-based access control untuk Admin, Manager, Petugas, dan Pekerja
- ✅ QR Code scanning untuk identifikasi cepat equipment & pekerja
- ✅ Automated email notifications untuk activation, approval, dan issue pengembalian
- ✅ Reporting lengkap (CSV/Excel/PDF) + audit trail
- ✅ Bilingual support (Indonesian/English)

---

## 🏗️ Infrastructure

### Backend Services
- **Laravel 12.x API + Web App** (route API dan Blade UI berjalan berdampingan)
- **Service Layer** (`AuthService`, `EquipmentService`, `BorrowingService`, `ReturnService`, `ReportService`, `DashboardService`)
- **Repository Layer** tersedia untuk pemisahan akses data
- **Authentication** menggunakan Laravel Sanctum (Bearer token untuk API)
- **Session Authentication** untuk Web UI (`auth` middleware)
- **Mail Notification Pipeline**:
  - Pending activation
  - New registration alert ke admin
  - Activation/rejection workflow
  - Password reset code (6 digit)
  - Return issue alert (damaged/lost)
- **QR Code Engine** (Endroid) untuk generate QR equipment + worker QR export

### Database & Data Access
- **MySQL 8+** sebagai database utama (timezone `+07:00`)
- **Eloquent ORM** + migrations + seeders
- **Stored Procedure Integration** di business flow utama:
  - `sp_borrow_equipment`
  - `sp_return_equipment`
  - `sp_get_equipment_status_summary`
  - `sp_get_user_activity_summary`
- **Pagination, filtering, relation eager loading** untuk endpoint list
- **Audit log table** untuk jejak aktivitas mutasi data

### Security & Middleware
- **Sanctum token auth** (`auth:sanctum`) untuk API protected routes
- **Role middleware** (`role:Admin,Manager,...`) untuk RBAC granular
- **Active user middleware** (`check.active`) untuk blokir akun nonaktif
- **Activity logging middleware** (`log.activity`) untuk POST/PUT/DELETE/PATCH
- **IP restriction middleware** (`ip.restrict`) berbasis env `ALLOWED_IPS`
- **Rate limiting** per grup endpoint (contoh login `5/menit`, write endpoint `10/2 menit` atau `20/2 menit`)
- **CSRF, hash password, input validation** bawaan Laravel + FormRequest

### Frontend & Asset Pipeline
- **Blade Templates** untuk SSR interface
- **Vite 7** sebagai bundler frontend
- **Tailwind CSS 4** (`@tailwindcss/vite`)
- **Axios** untuk AJAX call ke `web-api`
- **Font Awesome** untuk icon UI
- **PDF rendering** menggunakan DomPDF
- **Spreadsheet export** menggunakan PhpSpreadsheet

---

## ✨ Key Features

### 📦 Equipment Management
- CRUD equipment (Handy Talky, Baterai, Tablet)
- Tracking serial number, lokasi, status, catatan kondisi
- Upload/replace/remove gambar alat dengan metadata uploader/deleter
- Generate dan scan QR equipment
- Borrowing history per alat (paginated + cache 30 detik)

### 👥 User & Access Management
- 4 role utama: **Admin, Manager, Petugas, Pekerja**
- Registrasi pekerja dengan default status **belum aktif**
- Aktivasi user oleh Admin
- Worker quick-create oleh Petugas/Admin (web API)
- Profile update + change password
- Worker QR card (view + PNG + PDF)

### 🔄 Borrowing & Return Flow
- Borrowing multi-equipment dalam satu transaksi
- Manual borrow, scan-based borrow, dan **quick borrow contactless**
- Worker borrowing history dengan filter tanggal dan pencarian
- Return per-item dengan kondisi: `good`, `damaged`, `lost`, `other`
- Dukungan upload bukti:
  - Foto kerusakan (single/multi)
  - Scan form kehilangan (JPG/PNG/PDF)
- Auto update status equipment dan notifikasi issue ke Manager
- Invoice borrowing/return (web view + download PDF)

### 📊 Dashboard, Reporting & Notification
- Dashboard statistik inventory, user, borrowing/return, dan ringkasan role-spesifik
- Report types: borrowing, return, inventory, damage, lost, audit, user activity
- Export format: **CSV, Excel (XLSX), PDF**
- Audit log viewer (Admin)
- Notification center berbasis role (borrowing, return, issue, overdue, admin updates)

### 🌐 Internationalization
- Locale `id` dan `en` via session
- Dynamic switch route: `/change-language/{locale}`
- Report title dan beberapa label mengikuti locale aktif

---

## 🛠️ Tech Stack

### Core Languages
- **PHP 8.2+**
- **JavaScript (ES Modules)**
- **SQL (MySQL / Stored Procedures)**
- **Blade (templating)**

### Backend Framework & Packages
- **Laravel Framework ^12.0**
- **Laravel Sanctum ^4.2**
- **barryvdh/laravel-dompdf ^3.1** + **dompdf/dompdf ^3.0**
- **phpoffice/phpspreadsheet 2.1**
- **endroid/qr-code ^4.0**

### Frontend Tooling
- **Vite ^7.0.7**
- **Tailwind CSS ^4.0.0**
- **@tailwindcss/vite ^4.0.0**
- **Axios ^1.11.0**
- **laravel-vite-plugin ^2.0.0**

### Development & Quality Tools
- **PHPUnit ^11.5**
- **Laravel Pint**
- **Laravel Pail**
- **Faker / Mockery / Collision**

---

## 📥 Installation & Local Setup

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js >= 18 dan npm
- MySQL >= 8
- Ekstensi PHP umum Laravel (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`, dll.)

### 1) Clone & Install Dependency

```bash
git clone <repository-url>
cd radio-inventory
composer install
npm install
```

### 2) Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

Konfigurasi minimal `.env`:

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
```

### 3) Setup Mail (opsional tapi direkomendasikan)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@radioinventory.com
MAIL_FROM_NAME="Radio Inventory System"
```

### 4) Jalankan Migration, Seeder, dan Link Storage

```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

### 5) Pastikan Stored Procedure Sudah Ada

Aplikasi menggunakan stored procedure berikut pada alur utama:
- `sp_borrow_equipment`
- `sp_return_equipment`
- `sp_get_equipment_status_summary`
- `sp_get_user_activity_summary`

Jika prosedur belum tersedia di database, import SQL procedure dari script internal proyek/DBA sebelum testing end-to-end.

### 6) Jalankan Aplikasi

Opsi A (jalan terpisah):

```bash
php artisan serve
php artisan queue:listen --tries=1
npm run dev
```

Opsi B (sekali jalan, sesuai `composer dev`):

```bash
composer run dev
```

### 7) Testing

```bash
php artisan test
```

---

## 📚 API Documentation

Penjelasan lengkap endpoint API tersedia di file:

- `API_Explanation.md`

---

## 📁 Project Structure

```
radio-inventory/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # API & Web Controllers
│   │   ├── Middleware/       # Custom middleware
│   │   ├── Requests/         # Form validation
│   │   └── Resources/        # API resources
│   ├── Models/               # Eloquent models
│   ├── Repositories/         # Data access layer
│   ├── Services/             # Business logic
│   └── Mail/                 # Email classes
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Seed data
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # Tailwind styles
│   └── js/                   # JavaScript modules
├── routes/
│   ├── api.php               # Token API routes
│   ├── web.php               # Web + web-api routes
│   └── console.php           # Artisan command routes
└── public/                   # Public assets
```

---

## 📄 License

This project is proprietary software developed for PT. Jakarta International Container Terminal (JICT).

**© 2026 Ivan Admaja Kuncoro. All Rights Reserved.**
