# Terranova

Platform gamifikasi aksi lingkungan (_Environmental Action Gamification Platform_) yang menghubungkan **Volunteer** (masyarakat), **Partner** (mitra bisnis), dan **Admin** dalam satu ekosistem kolaboratif.

Versi Tugas Besar ini dibangun menggunakan arsitektur **Hybrid Ringan**:

- **Halaman Prosedural** berbasis file langsung di `public/` (tanpa routing/controller MVC yang kompleks) dengan pola **Post-Redirect-Get (PRG)** dan HTML `<form method="POST">` standar (tanpa AJAX).
- **Class OOP Mandiri** di `src/` yang fokus pada operasi database (PDO Prepared Statements) dan pengiriman email SMTP (PHPMailer).
- **Tailwind CSS v4 CLI** (`@tailwindcss/cli`) untuk mengkompilasi CSS produksi secara lokal tanpa CDN.

---

## Tech Stack

- **Backend:** PHP 8.2+ Native (Hybrid Ringan)
- **Database:** MySQL + PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false`)
- **Frontend & Styling:** Tailwind CSS v4 CLI (`tailwindcss` + `@tailwindcss/cli`), Vanilla JS (interaksi UI murni: OTP auto-focus, countdown timer, toggle role, modal)
- **Email Service:** PHPMailer (`phpmailer/phpmailer`) via SMTP

---

## Struktur Direktori

```text
terranova-tubes/
├── config/
│   ├── app.php             # Loader .env, timezone, error logging, dan session_start() aman
│   ├── database.php        # Koneksi PDO MySQL (mengembalikan instance $pdo)
│   └── mail.php            # Konfigurasi SMTP untuk PHPMailer
├── database/
│   ├── migrations/         # File migrasi skema tabel individual
│   ├── seeders/            # Seeder roles, levels, users, dan admin
│   └── schema_full.sql     # Skema database lengkap siap import
├── includes/
│   ├── bootstrap.php       # Inisialisasi utama (autoloader, config, PDO, helpers, repositories)
│   ├── helpers/
│   │   ├── security.php    # Sanitasi HTML e(), token CSRF, dan whitelist role
│   │   ├── url.php         # Redirect halaman, base_url(), asset(), dan rute dasbor per role
│   │   ├── session.php     # Regenerasi session, flash message, dan modal status autentikasi
│   │   └── http.php        # Penanganan respons error HTTP via abortError()
│   └── guards/
│       ├── auth_guard.php  # Proteksi halaman terautentikasi & validasi role
│       └── guest_guard.php # Redirect otomatis user yang sudah login ke dashboard masing-masing
├── public/                 # Document Root (Alur Logika & Entry Point)
│   ├── index.php           # Entry point landing page
│   ├── about.php           # Entry point halaman ringkasan arsitektur
│   ├── login.php           # Handler POST & state Passwordless Email OTP Login
│   ├── register.php        # Handler POST & state Registrasi (Volunteer/Partner) + Email OTP
│   ├── logout.php          # Handler POST logout & reset session
│   ├── 404.php             # Entry point halaman error 404
│   ├── 500.php             # Entry point halaman error 500
│   ├── dashboard/
│   │   ├── index.php       # Redirector dashboard sesuai $_SESSION['role_name']
│   │   ├── volunteer.php   # Entry point Dashboard Volunteer (role: User)
│   │   ├── partner.php     # Entry point Dashboard Partner (role: Partner)
│   │   └── admin.php       # Entry point Dashboard Admin (role: Admin)
│   └── assets/
│       ├── css/            # app.css (hasil build Tailwind CLI)
│       └── js/             # Script interaksi UI sisi client (tanpa AJAX)
├── views/                  # Tampilan HTML Murni (dipanggil dari public/)
│   ├── layouts/
│   │   ├── header.php      # Pembuka HTML, <head> (/assets/css/app.css), & navbar opsional
│   │   └── footer.php      # Footer opsional, loader script JS, & penutup HTML
│   ├── partials/
│   │   ├── navbar.php      # Komponen navigasi utama
│   │   ├── footer-content.php # Konten footer publik
│   │   └── auth-status-modal.php # Modal notifikasi status login/register/logout berbasis $_SESSION
│   ├── home/
│   │   ├── index.php       # Tampilan HTML landing page
│   │   └── about.php       # Tampilan HTML halaman about
│   ├── auth/
│   │   ├── login.php       # Tampilan HTML form login & input OTP
│   │   └── register.php    # Tampilan HTML form registrasi, pilihan role, & input OTP
│   ├── dashboard/
│   │   ├── volunteer.php   # Tampilan HTML dashboard volunteer
│   │   ├── partner.php     # Tampilan HTML dashboard partner
│   │   └── admin.php       # Tampilan HTML dashboard admin
│   └── errors/
│       ├── 404.php         # Tampilan HTML error 404
│       └── 500.php         # Tampilan HTML error 500
├── resources/
│   └── css/
│       └── app.css         # Source CSS Tailwind v4 (@import "tailwindcss" & @theme)
├── src/                    # Class OOP Mandiri per Domain (Constructor Injection)
│   ├── Auth/
│   │   └── OtpRepository.php   # Query email_otps & sliding-window rate limiting
│   ├── User/
│   │   └── UserRepository.php  # Query users, user_profiles, levels, user_level_histories (+ PDO Transaction)
│   └── Mail/
│       └── MailerService.php   # Pembungkus PHPMailer SMTP untuk pengiriman kode OTP
├── storage/                # Log aplikasi (storage/logs/app.log) & uploads
├── composer.json
└── package.json
```

> **Konvensi Domain di `src/`:** Setiap class repository maupun service di dalam `src/` dikelompokkan berdasarkan domain/fiturnya (saat ini `Auth/`, `User/`, dan `Mail/`). Untuk pengembangan fitur selanjutnya, ikuti pola subfolder domain yang sama seperti `src/Events/`, `src/Rewards/`, atau `src/Gamification/` lalu daftarkan melalui `require_once` di `includes/bootstrap.php`.

---

## Alur Kerja Request & Autentikasi

### 1. Alur Request Halaman Prosedural

Setiap file di `public/` disusun secara lurus dari atas ke bawah:

1. **Bootstrap & Guard:** Memuat `includes/bootstrap.php`, lalu `includes/guards/auth_guard.php` (untuk halaman dashboard) atau `includes/guards/guest_guard.php` (untuk `login.php` dan `register.php`).
2. **Inisialisasi Repository/Service:** Menginstansiasi `UserRepository($pdo)`, `OtpRepository($pdo)`, atau `MailerService($mailConfig)` sesuai kebutuhan halaman.
3. **Handler `POST` (PRG Pattern):** Memvalidasi CSRF token, memproses input form, menjalankan query/transaksi PDO, menyimpan pesan flash/modal ke `$_SESSION`, lalu melakukan `redirect(...)`.
4. **Render View:** Memanggil file tampilan di `views/` (`require_once __DIR__ . '/../views/...'`) yang sudah membungkus `views/layouts/header.php` dan `views/layouts/footer.php` beserta `views/partials/auth-status-modal.php` (jika ada payload modal di session).

### 2. Alur Passwordless Email OTP

1. **Kirim OTP (`send_otp`):**
   - Mengecek _sliding-window rate limit_ (maksimal 3 permintaan dalam 10 menit per sesi).
   - Memvalidasi email (harus terdaftar saat login; belum terdaftar saat registrasi dengan pilihan peran `volunteer` -> `personal` atau `partner` -> `business`).
   - Jika masih ada OTP aktif yang belum kedaluwarsa, sistem mempertahankan tahap verifikasi tanpa mengirim ulang.
   - Menghasilkan kode 6-digit acak (`random_int`), menyimpannya dalam bentuk hash (`password_hash`) ke tabel `email_otps` dengan masa berlaku 5 menit (UTC), lalu mengirimnya via `MailerService` (PHPMailer SMTP).
2. **Verifikasi OTP (`verify_otp`):**
   - Memvalidasi format 6 digit, masa berlaku OTP (`expires_at >= NOW()`), dan kecocokan hash (`password_verify`).
   - Pada **Login**: menandai OTP terpakai (`used_at`), memperbarui `email_verified_at` jika masih kosong, meregenerasi session ID, dan mengarahkan ke dashboard sesuai role.
   - Pada **Register**: memanggil `UserRepository::registerUser()` di dalam **PDO Database Transaction** (`beginTransaction` -> insert `users`, `user_profiles`, `user_level_histories`, update `email_otps.used_at` -> `commit` / `rollBack`), lalu mengarahkan ke `/dashboard/volunteer.php`.

---

## Panduan Instalasi & Menjalankan di Lokal

### 1. Prasyarat

- PHP >= 8.2 (ekstensi `pdo_mysql`, `mbstring`, `openssl`)
- MySQL / MariaDB
- Composer
- Node.js & npm

### 2. Instalasi Dependensi & Build Tailwind CSS

```bash
cd terranova
composer install
npm install
npm run build
```

Untuk mode pengembangan dengan _file watcher_ Tailwind CSS v4 CLI:

```bash
npm run dev
```

### 3. Konfigurasi Environment (`.env`)

Salin `.env.example` menjadi `.env` (jika belum ada) dan sesuaikan kredensial database serta SMTP:

```env
APP_NAME="TerraNova"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
APP_TIMEZONE=Asia/Jakarta

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=native_php_mvc
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4

MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@terranova.test
MAIL_FROM_NAME="Terranova"
```

### 4. Setup Database

Buat database di MySQL sesuai `DB_DATABASE`, lalu import skema dan seeder:

```bash
mysql -u root -p terranova < database/schema_full.sql
mysql -u root -p terranova < database/seeders/001_seed_roles_and_account_types.sql
mysql -u root -p terranova < database/seeders/002_seed_levels.sql
mysql -u root -p terranova < database/seeders/001_seed_users.sql
mysql -u root -p terranova < database/seeders/003_seed_admin_user.sql
```

### 5. Menjalankan Server Lokal

Arahkan Document Root ke folder `public/` (misal menggunakan PHP built-in server):

```bash
php -S localhost:8000 -t public
```

Lalu buka `http://localhost:8000/index.php` di browser.
