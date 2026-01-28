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
- ✅ QR Code scanning untuk identifikasi cepat equipment
- ✅ Automated email notifications untuk approval workflow
- ✅ Comprehensive reporting dan audit trail
- ✅ Bilingual support (Indonesian/English)

---

## 🏗️ Infrastructure

### Backend Services
- **REST API** dengan Laravel 11.x
- **Service-Repository Pattern** untuk clean architecture
- **JWT Authentication** via Laravel Sanctum
- **Email Service** untuk notifications (Password Reset, Activation, Approvals)
- **QR Code Generator** untuk equipment identification

### Database
- **MySQL 8.0** - Primary database
- **Eloquent ORM** dengan migrations dan seeders
- **Stored Procedures** untuk complex queries
- **Foreign Key Constraints** untuk data integrity

### Security & Middleware
- **Laravel Sanctum** - API token authentication
- **Rate Limiting** - Throttling untuk prevent abuse
- **CORS Protection** - Configured cross-origin policies
- **Activity Logging Middleware** - Track user actions
- **Active User Check** - Auto-logout inactive accounts
- **CSRF Protection** - Form security
- **Password Hashing** - Bcrypt encryption

### Frontend Stack
- **Blade Templates** - Server-side rendering
- **Tailwind CSS 3.x** - Utility-first styling
- **Alpine.js** - Reactive components
- **Axios** - HTTP client untuk AJAX requests
- **Font Awesome 6** - Icon library
- **QRCode.js** - Client-side QR generation

---

## ✨ Key Features

### 📦 Equipment Management
- CRUD operations untuk Handy Talky, Baterai, Tablet
- Serial number & location tracking
- Status monitoring (Available, Borrowed, Damaged, Maintenance)
- QR code generation dan scanning
- Equipment history & borrowing records

### 👥 User Management
- 4 role hierarchy: Admin → Manager → Petugas → Pekerja
- User registration dengan email verification
- Admin approval workflow untuk new accounts
- Forgot password dengan 6-digit code system
- Profile management & activity logs

### 🔄 Borrowing & Return Flow
- Multi-equipment borrowing dalam satu transaksi
- Condition recording (before & after)
- Expected return date tracking
- Late return notifications
- Equipment availability real-time updates

### 📊 Dashboard & Reports
- Real-time statistics (Total equipment, Available, Borrowed, Maintenance)
- User activity summary
- Recent transactions timeline
- Equipment status overview
- Customizable date range reports (PDF/Excel export)

### 🌐 Internationalization
- Dynamic language switching (ID/EN)
- Session-based locale storage
- Localized UI labels, messages, dan notifications

### 🔐 Security Features
- Role-based access control (RBAC)
- API rate limiting (5 req/min login, 20 req/2min writes)
- Auto-logout untuk inactive users
- Email verification untuk password reset
- Audit trail untuk semua transactions

---

## 🛠️ Tech Stack

### Languages
- **PHP 8.2+** - Backend logic
- **JavaScript (ES6+)** - Frontend interactivity
- **SQL** - Database queries & stored procedures
- **Blade** - Templating engine

### Frameworks & Libraries
- **Laravel 11.x** - PHP framework
- **Tailwind CSS 3.x** - CSS framework
- **Alpine.js** - JavaScript framework
- **Axios** - Promise-based HTTP client
- **Carbon** - Date/time manipulation

### Tools & Packages
- **Composer** - PHP dependency manager
- **npm/Vite** - Frontend build tool
- **Laravel Sanctum** - API authentication
- **Laravel Mail** - Email notifications
- **Endroid QR Code** - QR generation library
- **Faker** - Test data generation

---

## 📥 Installation & Local Setup

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js >= 18.x & npm
- MySQL >= 8.0
- Laragon/XAMPP/Herd (recommended)

### Installation Steps

1. **Clone Repository**
   ```bash
   git clone <repository-url>
   cd radio-inventory
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure Database** (Edit `.env`)
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=radio_inventory_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Configure Email** (Optional, for notifications)
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your_username
   MAIL_PASSWORD=your_password
   MAIL_FROM_ADDRESS=noreply@radioinventory.com
   MAIL_FROM_NAME="Radio Inventory System"
   ```

6. **Run Migrations & Seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build Frontend Assets**
   ```bash
   npm run dev
   # or for production
   npm run build
   ```

8. **Start Development Server**
   ```bash
   php artisan serve
   ```

9. **Access Application**
   - URL: `http://localhost:8000`
   - Demo Accounts:
     - **Admin**: admin@radio.com / password
     - **Manager**: manager@radio.com / password
     - **Petugas**: petugas@radio.com / password
     - **Pekerja**: pekerja@radio.com / password

---

## 📁 Project Structure

```
radio-inventory/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # API & Web Controllers
│   │   ├── Middleware/       # Custom middleware
│   │   └── Requests/         # Form validation
│   ├── Models/               # Eloquent models
│   ├── Repositories/         # Data access layer
│   ├── Services/             # Business logic
│   └── Mail/                 # Email templates
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Test data
├── resources/
│   ├── views/                # Blade templates
│   ├── css/                  # Tailwind styles
│   └── js/                   # JavaScript files
├── routes/
│   ├── api.php               # API routes
│   └── web.php               # Web routes
└── public/                   # Public assets
```

---

## 📄 License

This project is proprietary software developed for PT. Jakarta International Container Terminal (JICT).

**© 2026 Ivan Admaja Kuncoro. All Rights Reserved.**
