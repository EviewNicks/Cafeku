# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

Cafeku adalah sistem manajemen kafe berbasis Laravel 11 dengan Vite untuk frontend assets. Aplikasi ini mengelola pemesanan, pembayaran, reservasi meja, dan produk menu untuk operasional kafe.

## Development Commands

### Setup & Installation
```powershell
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file and generate application key
Copy-Item .env.example .env
php artisan key:generate

# Run database migrations
php artisan migrate

# (Optional) Seed database with sample data
php artisan db:seed
```

### Development Server
```powershell
# Start Laravel development server (port 8000)
php artisan serve

# Start Vite dev server for hot module replacement (in separate terminal)
npm run dev
```

### Build & Compile
```powershell
# Build frontend assets for production
npm run build

# Clear all Laravel caches
php artisan optimize:clear

# Cache configuration for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Testing
```powershell
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit

# Run specific test file
php artisan test tests/Feature/ExampleTest.php

# Run with coverage (requires Xdebug or PCOV)
php artisan test --coverage
```

### Code Quality
```powershell
# Format code dengan Laravel Pint
./vendor/bin/pint

# Check code style without fixing
./vendor/bin/pint --test
```

### Database Operations
```powershell
# Fresh migration (drop all tables and re-migrate)
php artisan migrate:fresh

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Rollback last migration
php artisan migrate:rollback

# Check migration status
php artisan migrate:status
```

## Architecture Overview

### Core Application Structure

**Authentication & User Management**
- `app/Http/Controllers/UserController.php` - User registration, login, dashboard
- `app/Http/Controllers/AdminController.php` - Admin-specific authentication and dashboard
- `app/Models/User.php` - User model with authentication capabilities
- Views: `resources/views/auth/` - Login/registration forms

**Product & Menu System**
- `app/Http/Controllers/MenuController.php` - Display menu catalog to customers
- `app/Http/Controllers/ProductController.php` - CRUD operations for products (admin)
- `app/Models/Product.php` - Product catalog dengan price, description, image
- Views: `resources/views/menu/`, `resources/views/products/`

**Order & Reservation System**
- `app/Http/Controllers/PesananController.php` - Order management (create, update, delete)
- `app/Http/Controllers/ReservasiController.php` - Table reservation handling
- `app/Http/Controllers/MejaController.php` - Table (meja) availability management
- `app/Models/Pesanan.php` - Order model dengan status tracking
- `app/Models/Table.php` / `app/Models/meja.php` - Table management (note: ada duplikasi model)
- Views: `resources/views/pesanan/`, `resources/views/meja/`, `resources/views/reservasi.blade.php`

**Payment System**
- `app/Http/Controllers/PembayaranController.php` - Payment processing workflow
- `app/Http/Controllers/PaymentController.php` - Alternative payment controller (note: ada duplikasi)
- `app/Models/Pembayaran.php` - Payment records dengan relationship ke Pesanan
- `app/Models/Payment.php` - Alternative payment model (note: ada duplikasi)
- Views: `resources/views/pembayaran/`, `resources/views/payment/`
- Flow: Menu → Cart → Pembayaran → Process → Complete

### Database Schema

**Key Tables:**
- `users` - User authentication and profiles
- `products` - Menu items catalog
- `tables` - Table availability and management
- `pesanans` - Customer orders (nama, tanggal, total_harga, status)
- `pembayaran` - Payment records (pesanan_id, jumlah_pembayaran, metode_pembayaran, status_pembayaran)
- `payments` - Alternative payment table (note: ada duplikasi dengan pembayaran)

**Relationships:**
- `Pembayaran` belongsTo `Pesanan` (one-to-one/many)
- Database dump tersedia di `cafeku999.sql` untuk reference structure

### Routing Structure

Routes didefinisikan di `routes/web.php` dengan pola:
- `/` → redirect ke login
- `/login`, `/register` → Authentication
- `/admin/*` → Admin panel routes
- `/menu` → Customer menu display
- `/pembayaran/*` → Payment processing (ada 2 prefix groups yang overlap)
- `/pesanan/*` → Order management
- `/payments/*` → Alternative payment routes (note: ada duplikasi)
- Resource routes: `/tables`, `/products`, `/users`

### Frontend Assets

**Vite Configuration:**
- Entry points: `resources/css/app.css`, `resources/js/app.js`
- Hot reload enabled untuk development
- Build output: `public/build/`

**Public Assets:**
- `public/css/` - Custom stylesheets
- `public/images/`, `public/img/` - Image assets untuk menu, UI
- `public/storage/` - Symlinked storage untuk uploaded files

### Known Architectural Issues

**Duplikasi yang Perlu Diperhatikan:**
1. **Payment System Duplikasi**: Ada 2 payment systems yang overlap:
   - `PembayaranController` + `Pembayaran` model
   - `PaymentController` + `Payment` model
   - Routes untuk pembayaran terduplikasi di `web.php:50-61` dan `web.php:66-84`

2. **Table Model Duplikasi**:
   - `app/Models/Table.php`
   - `app/Models/meja.php`

3. **Route Conflicts**:
   - Multiple `Route::get('/payments')` declarations di `web.php`
   - Overlap antara `/pembayaran/pembayaran` dan `/menu/pembayaran`

**Rekomendasi saat Modifikasi:**
- Sebelum menambah controller/model baru, cek existing functionality untuk avoid triple duplication
- Ketika bekerja dengan payment system, tentukan mana yang akan digunakan (Pembayaran vs Payment)
- Review routes untuk eliminate duplicate/conflicting declarations

## Development Notes

### Environment Configuration

Default database: SQLite (`database/database.sqlite`)
- Untuk switch ke MySQL, update `.env`:
  ```
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=cafeku999
  DB_USERNAME=root
  DB_PASSWORD=
  ```

### Windows-Specific Considerations

Proyek ini berjalan di Windows environment:
- Gunakan PowerShell commands, bukan bash
- Path separator menggunakan backslash `\` untuk Windows paths
- Artisan commands via `php artisan`, bukan `./artisan`
- Pint executable via `./vendor/bin/pint` (Git Bash style) atau `vendor\bin\pint` (Windows style)

### Code Conventions

- PSR-4 autoloading: `App\` namespace maps to `app/` directory
- Controllers di `app/Http/Controllers/`
- Models di `app/Models/`
- Blade views di `resources/views/` dengan struktur per-feature
- Migration files dengan timestamp prefix
- Bahasa Indonesia untuk user-facing content, comments bisa mixed ID/EN

### Testing Approach

- PHPUnit configured untuk Unit dan Feature tests
- Test environment menggunakan array drivers untuk cache/session (faster)
- Database testing: consider using SQLite in-memory (`:memory:`) untuk speed
- Untuk testing file uploads, gunakan `Storage::fake()`

### Frontend Development

- Asset compilation via Vite (faster than Laravel Mix)
- Hot reload available di development mode
- Blade components untuk reusable UI elements
- Images should be placed in `public/images/` atau `public/img/`
- Untuk user uploads, use `storage/app/public/` dengan symlink ke `public/storage/`

## Common Workflows

### Adding New Menu Item (Product)

1. Create product via admin panel: `/products/create`
2. Product automatically appears di customer menu: `/menu`
3. Product model fields: name, description, price, image (optional)

### Order to Payment Flow

1. Customer browses `/menu`
2. Add items to cart (client-side)
3. POST to `/menu/pembayaran` dengan cart_items dan cart_total
4. Display payment page dengan order summary
5. Process payment via `PembayaranController@process`
6. Create Pesanan record dan Pembayaran record dengan relationship

### Creating New Migration

```powershell
php artisan make:migration create_tablename_table
php artisan make:migration add_column_to_tablename_table
```

### Creating New Controller

```powershell
php artisan make:controller NameController
php artisan make:controller NameController --resource  # with CRUD methods
php artisan make:controller NameController --model=ModelName  # with type-hinted methods
```
