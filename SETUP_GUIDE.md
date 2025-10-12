# Panduan Setup Proyek Cafeku

Dokumentasi lengkap untuk setup dan menjalankan aplikasi Cafeku di komputer baru.

---

## Kebutuhan Sistem

### Software yang Diperlukan

1. **PHP 8.2 atau lebih tinggi**
   - Minimum: PHP 8.2
   - Rekomendasi: PHP 8.3

2. **Composer** (PHP Dependency Manager)
   - Latest stable version

3. **Node.js & NPM**
   - Node.js 18.x atau lebih tinggi
   - NPM akan terinstall otomatis dengan Node.js

4. **Database** (pilih salah satu):
   - SQLite (sudah built-in dengan PHP, paling mudah)
   - MySQL 8.0+ atau MariaDB 10.3+

5. **Git** (opsional, untuk clone project)

### Extension PHP yang Diperlukan

Pastikan PHP extension berikut sudah aktif:
- `php_openssl`
- `php_pdo`
- `php_mbstring`
- `php_tokenizer`
- `php_xml`
- `php_ctype`
- `php_json`
- `php_bcmath`
- `php_fileinfo`
- `php_sqlite3` (jika menggunakan SQLite)
- `php_mysql` atau `php_mysqli` (jika menggunakan MySQL)

---

## Langkah 1: Instalasi PHP

### Opsi A: Menggunakan XAMPP (Paling Mudah untuk Windows)

1. **Download XAMPP**
   - Kunjungi: https://www.apachefriends.org/
   - Download versi dengan PHP 8.2 atau 8.3
   - File size: sekitar 150-200 MB

2. **Install XAMPP**
   - Jalankan installer
   - Pilih komponen: Apache, MySQL, PHP, phpMyAdmin
   - Install ke `C:\xampp` (default)

3. **Verifikasi Instalasi**
   ```powershell
   # Tambahkan PHP ke PATH atau gunakan full path
   C:\xampp\php\php.exe -v
   ```

   Output yang diharapkan:
   ```
   PHP 8.2.x (cli) (built: ...)
   ```

4. **Tambahkan PHP ke PATH (agar bisa run `php` langsung)**
   - Buka System Properties > Environment Variables
   - Edit PATH, tambahkan: `C:\xampp\php`
   - Restart terminal/PowerShell

### Opsi B: Menggunakan PHP Standalone (Windows)

1. **Download PHP**
   - Kunjungi: https://windows.php.net/download/
   - Download "Thread Safe" ZIP version PHP 8.2 atau 8.3
   - Extract ke `C:\php`

2. **Konfigurasi PHP**
   - Copy `php.ini-development` menjadi `php.ini`
   - Edit `php.ini`, uncomment extension yang diperlukan:
     ```ini
     extension=openssl
     extension=pdo_sqlite
     extension=pdo_mysql
     extension=mbstring
     extension=fileinfo
     ```

3. **Tambahkan ke PATH**
   - System Properties > Environment Variables
   - Edit PATH, tambahkan: `C:\php`

4. **Verifikasi**
   ```powershell
   php -v
   ```

---

## Langkah 2: Instalasi Composer

1. **Download Composer**
   - Kunjungi: https://getcomposer.org/download/
   - Download `Composer-Setup.exe` untuk Windows

2. **Install Composer**
   - Jalankan installer
   - Installer akan otomatis detect PHP
   - Pilih option "Add to PATH"

3. **Verifikasi Instalasi**
   ```powershell
   composer --version
   ```

   Output yang diharapkan:
   ```
   Composer version 2.x.x
   ```

---

## Langkah 3: Instalasi Node.js & NPM

1. **Download Node.js**
   - Kunjungi: https://nodejs.org/
   - Download versi LTS (Long Term Support)
   - Rekomendasi: Node.js 20.x LTS

2. **Install Node.js**
   - Jalankan installer
   - Pilih option "Add to PATH"
   - NPM akan terinstall otomatis

3. **Verifikasi Instalasi**
   ```powershell
   node --version
   npm --version
   ```

   Output yang diharapkan:
   ```
   v20.x.x
   10.x.x
   ```

---

## Langkah 4: Setup Database

### Opsi A: Menggunakan SQLite (Paling Mudah)

SQLite sudah built-in dengan PHP, tidak perlu instalasi tambahan.

1. **Cek Extension SQLite**
   ```powershell
   php -m | Select-String sqlite
   ```

   Jika tidak muncul, aktifkan di `php.ini`:
   ```ini
   extension=pdo_sqlite
   extension=sqlite3
   ```

### Opsi B: Menggunakan MySQL (via XAMPP)

1. **Start MySQL di XAMPP Control Panel**
   - Buka XAMPP Control Panel
   - Klik "Start" pada MySQL

2. **Akses phpMyAdmin**
   - Buka browser: http://localhost/phpmyadmin
   - Username: `root`
   - Password: (kosongkan)

3. **Buat Database**
   - Klik "New" di sidebar
   - Nama database: `cafeku999`
   - Collation: `utf8mb4_unicode_ci`
   - Klik "Create"

---

## Langkah 5: Setup Proyek Cafeku

### 5.1 Copy Project

1. **Copy seluruh folder Cafeku** ke komputer teman Anda
   - Bisa via USB, cloud storage, atau Git clone

2. **Buka Terminal di Folder Project**
   ```powershell
   cd D:\path\to\Cafeku
   ```

### 5.2 Install Dependencies PHP

```powershell
# Install semua package PHP yang diperlukan
composer install
```

Proses ini akan:
- Download Laravel framework dan dependencies
- Membuat folder `vendor/`
- Setup autoloading

**Jika ada error:**
- Pastikan PHP versi 8.2+
- Pastikan Composer terinstall dengan benar
- Pastikan semua PHP extensions aktif

### 5.3 Install Dependencies JavaScript

```powershell
# Install semua package Node.js yang diperlukan
npm install
```

Proses ini akan:
- Download Vite dan dependencies
- Membuat folder `node_modules/`

### 5.4 Konfigurasi Environment

1. **Copy File Environment**
   ```powershell
   # Copy .env.example menjadi .env
   Copy-Item .env.example .env
   ```

2. **Generate Application Key**
   ```powershell
   php artisan key:generate
   ```

3. **Edit File .env**

   Buka file `.env` dengan text editor, sesuaikan konfigurasi:

   **Untuk SQLite (Rekomendasi):**
   ```env
   DB_CONNECTION=sqlite
   # DB_HOST, DB_PORT, DB_DATABASE tidak perlu (comment atau hapus)
   ```

   **Untuk MySQL:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cafeku999
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 5.5 Setup Database

1. **Buat File SQLite (jika menggunakan SQLite)**
   ```powershell
   # Buat file database kosong
   New-Item -ItemType File -Path database\database.sqlite -Force
   ```

2. **Jalankan Migration**
   ```powershell
   # Buat semua tabel di database
   php artisan migrate
   ```

3. **Seed Database (Opsional - untuk data contoh)**
   ```powershell
   php artisan db:seed
   ```

### 5.6 Setup Storage

```powershell
# Buat symbolic link untuk storage
php artisan storage:link
```

---

## Langkah 6: Jalankan Aplikasi

### 6.1 Start Laravel Development Server

```powershell
# Start server di port 8000
php artisan serve
```

Output:
```
INFO  Server running on [http://127.0.0.1:8000]
```

**Jangan tutup terminal ini!** Server akan berjalan selama terminal aktif.

### 6.2 Start Vite Development Server

**Buka terminal BARU** (jangan tutup yang pertama), lalu jalankan:

```powershell
cd D:\path\to\Cafeku
npm run dev
```

Output:
```
VITE v5.x.x  ready in xxx ms

➜  Local:   http://localhost:5173/
➜  Network: use --host to expose
```

**Jangan tutup terminal ini!** Vite akan compile assets secara real-time.

### 6.3 Akses Aplikasi

1. **Buka browser**
2. **Kunjungi:** http://127.0.0.1:8000 atau http://localhost:8000

Aplikasi Cafeku sudah berjalan!

---

## Langkah 7: Login & Test Aplikasi

### Akun Default (jika sudah seed database):

Jika belum ada akun, register melalui: http://localhost:8000/register

### Halaman yang Bisa Diakses:
- `/login` - Login page
- `/register` - Register page
- `/menu` - Menu kafe (customer)
- `/admin` - Admin dashboard
- `/products` - Kelola produk (admin)
- `/pesanan` - Kelola pesanan

---

## Troubleshooting

### Error: "PHP not found" atau "Composer not found"

**Solusi:**
1. Pastikan PATH sudah ditambahkan dengan benar
2. Restart terminal/PowerShell setelah edit PATH
3. Gunakan full path sementara:
   ```powershell
   C:\xampp\php\php.exe artisan serve
   ```

### Error: "Class not found" atau "Composer autoload"

**Solusi:**
```powershell
composer dump-autoload
```

### Error: Database connection refused

**Solusi SQLite:**
1. Pastikan file `database/database.sqlite` ada
2. Pastikan `.env` menggunakan `DB_CONNECTION=sqlite`

**Solusi MySQL:**
1. Pastikan MySQL service running (di XAMPP Control Panel)
2. Pastikan database `cafeku999` sudah dibuat
3. Pastikan credentials di `.env` benar

### Error: "Vite manifest not found"

**Solusi:**
```powershell
# Build assets untuk production
npm run build
```

Atau pastikan `npm run dev` tetap berjalan di terminal terpisah.

### Error: Port 8000 already in use

**Solusi:**
```powershell
# Gunakan port lain
php artisan serve --port=8001
```

### Error: "Permission denied" saat storage:link

**Solusi:**
1. Jalankan PowerShell sebagai Administrator
2. Atau manual buat symlink:
   ```powershell
   New-Item -ItemType SymbolicLink -Path "public\storage" -Target "..\storage\app\public"
   ```

### Error: Extension tidak ditemukan

**Solusi:**
1. Buka `php.ini`
2. Uncomment extension yang diperlukan (hapus `;` di depan)
   ```ini
   extension=pdo_sqlite
   extension=openssl
   extension=mbstring
   ```
3. Restart terminal

### Cache Issues

**Solusi - Clear semua cache:**
```powershell
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## Production Build (Untuk Deploy)

Jika ingin deploy ke production:

```powershell
# 1. Build frontend assets
npm run build

# 2. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Set APP_ENV ke production di .env
APP_ENV=production
APP_DEBUG=false
```

---

## Perintah Berguna

### Development
```powershell
# Start development server
php artisan serve

# Start Vite dev server
npm run dev

# Watch file changes dan recompile
npm run dev
```

### Database
```powershell
# Run migrations
php artisan migrate

# Fresh migration (drop all tables)
php artisan migrate:fresh

# Seed database
php artisan db:seed

# Fresh migration + seed
php artisan migrate:fresh --seed
```

### Cache & Optimization
```powershell
# Clear all caches
php artisan optimize:clear

# Cache config (production)
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Testing
```powershell
# Run all tests
php artisan test

# Run specific test
php artisan test tests/Feature/ExampleTest.php
```

---

## Kesimpulan

Setelah mengikuti semua langkah di atas, teman Anda akan memiliki:

- ✅ PHP 8.2+ terinstall dan dikonfigurasi
- ✅ Composer untuk manage dependencies PHP
- ✅ Node.js & NPM untuk frontend build tools
- ✅ Database (SQLite atau MySQL) siap digunakan
- ✅ Semua dependencies terinstall
- ✅ Aplikasi Cafeku berjalan di http://localhost:8000

**Total waktu setup: 30-60 menit** (tergantung kecepatan internet untuk download)

---

## Kontak & Support

Jika ada masalah saat setup:
1. Cek section Troubleshooting di atas
2. Pastikan semua versi software sesuai requirement
3. Google error message spesifik yang muncul
4. Periksa file log Laravel di `storage/logs/laravel.log`
