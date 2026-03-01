# Panduan Menjalankan Radio Inventory dari Nol di Laptop Baru (Windows + Laragon)

Panduan ini untuk kondisi laptop baru yang belum ada apa-apa (belum ada PHP, Composer, Node.js, MySQL, dll).


DOWNLOAD NODE.JS

## 1) Siapkan bahan instalasi

Jika laptop target tidak ada internet, siapkan dulu dari laptop lain:

- Installer **Laragon Full**
- Folder project `radio-inventory`
- (Opsional tapi disarankan) Installer **Node.js LTS**

> Kenapa Laragon Full? Karena sudah include Apache, MySQL, PHP, Composer, dan phpMyAdmin.

## 2) Install Laragon Full

1. Jalankan installer Laragon Full.
2. Install di `C:\laragon` (default, disarankan).
3. Buka Laragon, klik **Start All** sampai service **Apache** dan **MySQL** berwarna hijau/aktif.

## 3) Letakkan source code project

Copy folder project ke:

```cmd
C:\laragon\www\radio-inventory
```

Pastikan file penting ada:

- `artisan`
- `composer.json`
- `package.json`
- `radio_inventory_db.sql`
- folder `vendor`
- folder `public\build`

## 4) Agar CMD bisa baca `php`, `composer`, `node`, `npm`

Di beberapa versi Laragon, opsi **Add Laragon to PATH** memang tidak ada di `Preferences`.

Karena Anda ingin pakai **CMD biasa**, lakukan set PATH manual berikut.

### Cara A (GUI Windows): set PATH manual

1. Buka **System Properties → Advanced → Environment Variables**
2. Pada **User variables** (atau **System variables**) pilih `Path` → **Edit** → **New**
3. Tambahkan path berikut sesuai instalasi Anda:

```text
D:\laragon\bin\php\php-8.4.14-nts-Win32-vs17-x64
D:\laragon\bin\composer
D:\laragon\bin\mysql\mysql-8.0.30-winx64\bin
D:\laragon\bin\nodejs\node-v18
```

4. Klik **OK** sampai semua jendela tertutup
5. Tutup semua CMD lama, buka CMD baru

### Cara B (via CMD Admin): set PATH pakai perintah

1. Buka **CMD as Administrator**
2. Jalankan perintah berikut (sesuaikan versi folder jika berbeda):

```cmd
setx PATH "%PATH%;D:\laragon\bin\php\php-8.4.14-nts-Win32-vs17-x64;D:\laragon\bin\composer;D:\laragon\bin\mysql\mysql-8.0.30-winx64\bin;D:\laragon\bin\nodejs\node-v18" /M
```

3. Tutup CMD, lalu buka CMD baru

Catatan:
- Perintah `setx` menulis PATH permanen, tetapi hanya berlaku di jendela CMD baru.
- Jika Anda tidak menjalankan CMD sebagai Administrator, hapus `/M` agar berlaku untuk user saat ini.

### Verifikasi di CMD
Jalankan:

```cmd
php -v
composer -V
node -v
npm -v
mysql --version
```

Jika ada yang "not recognized":

- Untuk `php`/`composer`/`mysql`: cek lagi entri `Path` dan pastikan folder yang dimasukkan benar.
- Untuk `node`/`npm`: install Node.js LTS dulu, lalu restart CMD.

## 5) Setup environment Laravel

Buka CMD di folder project:

```cmd
cd C:\laragon\www\radio-inventory
copy .env.example .env
php artisan key:generate
```

Edit file `.env` minimal:

```env
APP_NAME="Radio Inventory"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://radio-inventory.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=radio_inventory_db
DB_USERNAME=root
DB_PASSWORD=
```

## 6) Setup database

### Metode A (paling aman untuk project ini)

Import file SQL penuh supaya tabel + data + stored procedure langsung lengkap:

```cmd
mysql -u root -e "CREATE DATABASE IF NOT EXISTS radio_inventory_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root radio_inventory_db < radio_inventory_db.sql
```

### Metode B (opsional)

Jika ingin dari migration:

```cmd
php artisan migrate
```

Catatan: project ini menggunakan stored procedure (`sp_borrow_equipment`, `sp_return_equipment`, dll), jadi metode A biasanya lebih aman.

## 7) Finalisasi Laravel

```cmd
php artisan storage:link
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## 8) Jalankan aplikasi (pilih salah satu)

### Opsi A: Via domain Laragon

1. Pastikan project ada di `C:\laragon\www\radio-inventory`
2. Di Laragon, restart **Start All** jika perlu
3. Buka browser:

```text
http://radio-inventory.test
```

### Opsi B: Via Artisan

Di CMD (folder project):

```cmd
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

## 9) Menjalankan frontend (`npm run dev`)

Jika Node.js sudah terpasang dan `npm -v` terbaca:

```cmd
cd C:\laragon\www\radio-inventory
npm install
npm run dev
```

Catatan:

- `npm run dev` untuk mode development (hot reload).
- Jika hanya mau hasil final static asset, gunakan:

```cmd
npm run build
```

- Jika offline total, `npm install` bisa gagal bila package belum pernah terunduh/cached.

## 10) Checklist cepat setelah semua jalan

Di CMD, ini minimal harus sukses:

```cmd
php -v
composer -V
node -v
npm -v
php artisan --version
php artisan serve
```

Opsional cek test:

```cmd
php artisan test
```

## 11) Troubleshooting umum

- **`php` / `composer` tidak dikenali CMD**
	- Pastikan PATH Windows sudah berisi folder PHP dan Composer Laragon, lalu buka CMD baru.

- **`node` / `npm` tidak dikenali CMD**
	- Install Node.js LTS, lalu buka CMD baru.

- **Database error (`SQLSTATE[HY000] [2002]`)**
	- Pastikan MySQL Laragon aktif.
	- Cek `.env` bagian `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

- **Error vendor/autoload**
	- Pastikan folder `vendor` ada.
	- Jika tidak ada, jalankan `composer install` (butuh paket composer/dependency tersedia).

- **404 atau domain `.test` tidak terbuka**
	- Restart Laragon.
	- Klik Menu Laragon → `www` → pilih folder project.
	- Coba akses via `php artisan serve` dulu.

- **CSS/JS tidak muncul**
	- Pastikan `public\build\manifest.json` ada.
	- Jalankan `npm run build` atau `npm run dev`.
