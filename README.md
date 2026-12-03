# SIMPLE-PRSB

## Tech Stack
- PHP
- Laravel 13
- MySQL
- HTML
- CSS
- JavaScript
- Blade

## Persyaratan Sistem
Pastikan aplikasi berikut sudah terpasang:
- PHP sesuai persyaratan Laravel 13
- Composer
- MySQL atau MariaDB
- Git
- Laragon (opsional, untuk lingkungan pengembangan lokal)

## Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/hernandalilih/simple-prsb.git
cd simple-prsb
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Buat File Environment
Untuk Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Buat Database
Buat database MySQL dengan nama `simple_prsb`.

### 6. Konfigurasi Database
Buka file `.env`, kemudian sesuaikan konfigurasi berikut:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simple_prsb
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### 7. Jalankan Migration
```bash
php artisan migrate
```

## Menjalankan Aplikasi
Jalankan server Laravel dari folder proyek:

```bash
php artisan serve
```

Buka browser dan akses:

`http://127.0.0.1:8000`

## Update Terbaru
Untuk mengambil perubahan terbaru dari repository:

```bash
git pull origin main
composer install
php artisan migrate
```

## Masalah Umum

- **PHP atau Composer tidak dikenali:** Periksa instalasi dan konfigurasi PATH.
- **Database tidak terhubung:** Pastikan MySQL aktif dan konfigurasi `.env` benar.
- **Perubahan `.env` tidak terbaca:** Jalankan `php artisan config:clear`.
- **Application key belum tersedia:** Jalankan `php artisan key:generate`.

simple-prsb/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .editorconfig
├── .env.example
├── .gitattributes
├── .gitignore
├── .npmrc
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── phpunit.xml
├── vite.config.js
├── README.md
├── AGENTS.md
└── CLAUDE.md
## Catatan

- Sesuaikan konfigurasi `.env` dengan database lokal.
- Jangan mengunggah file `.env` ke repository.
- Pastikan dependencies sudah terpasang sebelum menjalankan aplikasi.
