# Terranova

> *"Every action for the environment deserves appreciation."*

**Terranova** adalah platform web berbasis gamifikasi aksi lingkungan (*Environmental Action Gamification Platform*) yang menghubungkan **Volunteer** (relawan), **Partner** (mitra komunitas atau pelaku usaha), dan **Admin** dalam satu ekosistem kolaboratif. Melalui platform ini, setiap partisipasi kegiatan pelestarian lingkungan dicatat dan diapresiasi dalam bentuk poin, kenaikan level, koleksi badge, serta penukaran reward.

Project ini dibangun menggunakan pendekatan **PHP Native Hybrid Ringan**:
- **Halaman Prosedural** di folder `public/` yang menangani request secara langsung tanpa router/controller MVC yang rumit, menggunakan pola **Post-Redirect-Get (PRG)** dan `<form method="POST">` HTML standar (tanpa AJAX).
- **Class OOP Mandiri (Repository & Service)** di folder `src/` yang mengelola query database dengan PDO Prepared Statements, transaksi database, logika gamifikasi, dan pengiriman email SMTP.
- **Tailwind CSS v4 CLI** (`@tailwindcss/cli`) untuk mengompilasi stylesheet secara lokal tanpa ketergantungan CDN.

---

## Fitur Utama Sistem

### 1. Autentikasi & Profil
- **Passwordless Email OTP:** Registrasi dan login tanpa password menggunakan kode **OTP 6-digit** yang dikirim ke email via SMTP.
- **Keamanan OTP:** Kode OTP di-hash sebelum disimpan ke database (`email_otps`), memiliki masa berlaku 5 menit, dan dilindungi *sliding-window rate limiting* (maksimal 3 permintaan dalam 10 menit per sesi).
- **Kelengkapan Profil & Role Guard:** Setiap halaman dasbor dilindungi guard sesi dan validasi role (`User`, `Partner`, `Admin`). Relawan diarahkan untuk melengkapi profil dasar sebelum mengikuti aktivitas tertentu.

### 2. Role Volunteer (`User`)
- **Jelajah & Daftar Kegiatan:** Melihat daftar kegiatan lingkungan yang sudah terbit beserta validasi kuota peserta secara otomatis, serta fitur batal pendaftaran sebelum kegiatan selesai.
- **Unggah Bukti Kehadiran:** Mengunggah foto/dokumen bukti partisipasi kegiatan agar dapat diverifikasi oleh penyelenggara.
- **Mutasi Poin, Level, & Badge:** Memantau riwayat transaksi poin (`Earn`, `Redeem`, `Refund`, `Adjust`), progres **Level permanen**, dan koleksi **Badge** yang terbuka otomatis.
- **Katalog & Penukaran Reward:** Menukarkan saldo poin aktif dengan berbagai reward yang tersedia dan mendapatkan **kode voucher unik** untuk diklaim ke mitra.

### 3. Role Partner (`Partner`)
- **Pengajuan Profil Mitra:** Mengisi profil bisnis/komunitas (nama usaha, alamat lengkap, deskripsi, logo, dan tautan) dengan siklus persetujuan `Pending` → `Approved` / `Rejected`.
- **Manajemen Kegiatan & Zona Waktu Lokal:** Membuat dan mengelola kegiatan dengan pilihan zona waktu lokal Indonesia (`WIB`, `WITA`, `WIT`) yang otomatis dikonversi ke `UTC` saat disimpan ke database.
- **Verifikasi Kehadiran Relawan:** Memeriksa dan menyetujui/menolak bukti kehadiran relawan yang mendaftar pada kegiatan milik mitra.
- **Pengajuan Reward & Verifikasi Kode:** Mengajukan reward baru (menunggu moderasi Admin) dan memverifikasi kode voucher penukaran reward dari relawan.

### 4. Role Admin (`Admin`)
- **Manajemen Pengguna & Verifikasi Mitra:** Memantau seluruh akun pengguna serta meninjau pengajuan profil mitra (`Approve` / `Reject` beserta alasan penolakan).
- **Moderasi Kegiatan & Reward:** Meninjau, menyetujui, atau menolak kegiatan dan reward yang diajukan oleh Partner, sekaligus membuat kegiatan/reward resmi dari Admin.
- **Verifikasi Kehadiran Kegiatan Resmi:** Memeriksa bukti kehadiran relawan pada kegiatan yang diselenggarakan langsung oleh Admin.
- **Penyesuaian Poin & Data Master:** Melakukan penyesuaian saldo poin manual (`Adjust`) yang tercatat di ledger transaksi, serta mengelola data master kategori kegiatan, kategori reward, level, kategori badge, dan badge.

### 5. Antarmuka & Keamanan
- **Live Image Preview:** Pratinjau gambar langsung di browser sebelum form upload/edit dikirim.
- **Click-to-Preview Lightbox Modal:** Klik gambar pada tabel maupun halaman detail untuk memperbesar tampilan di dalam modal.
- **Dukungan Gambar Fleksibel:** Mendukung unggahan file lokal ke `public/assets/uploads/` maupun tautan URL gambar eksternal (seperti Unsplash).
- **Keamanan Aplikasi:** Validasi MIME file saat upload, proteksi token **CSRF** pada seluruh form `POST`, sanitasi output HTML (`e()`), dan **100% PDO Prepared Statements** untuk mencegah SQL Injection.

---

## Tech Stack

- **Backend:** PHP 8.2+ Native (Hybrid Ringan)
- **Database:** MySQL / MariaDB (28 tabel dalam 9 modul) + PDO (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `ATTR_EMULATE_PREPARES => false`)
- **Frontend & Styling:** Tailwind CSS v4 CLI (`tailwindcss` + `@tailwindcss/cli` v4.3.4), Vanilla JavaScript
- **Email Service:** PHPMailer (`phpmailer/phpmailer` ^7.2) via SMTP

---

## Struktur Direktori Aktual

```text
terranova/
├── config/
│   ├── app.php                 # Loader .env, konfigurasi timezone, dan session_start()
│   ├── database.php            # Koneksi PDO MySQL (mengembalikan instance $pdo)
│   └── mail.php                # Konfigurasi SMTP untuk PHPMailer
├── database/
│   ├── migrations/             # 28 file SQL migrasi tabel (001 s.d. 028)
│   ├── seeders/                # File seeder modular (roles, levels, akun demo, kategori, event/reward)
│   ├── schema_full.sql         # Gabungan seluruh skema 28 tabel (siap import sekali jalan)
│   └── seed_full.sql           # Gabungan seluruh seeder (idempoten, aman dijalankan ulang)
├── docs/
│   └── database/               # Dokumentasi rancangan database (00 s.d. 09 per modul)
├── includes/
│   ├── bootstrap.php           # Entry bootstrap: autoloader, config, error handler, helpers, & repositories
│   ├── guards/
│   │   ├── auth_guard.php      # Proteksi halaman terautentikasi & validasi role
│   │   └── guest_guard.php     # Redirect otomatis user yang sudah login ke dashboard
│   └── helpers/
│       ├── dashboard_shell.php # Helper layout shell & navigasi sidebar dashboard
│       ├── event.php           # Helper format status, kategori, dan waktu kegiatan (UTC <-> WIB/WITA/WIT)
│       ├── http.php            # Penanganan respons error HTTP via abortError()
│       ├── profile.php         # Helper validasi kelengkapan profil & path gambar/avatar
│       ├── reward.php          # Helper format status, stok, dan penukaran reward
│       ├── security.php        # Sanitasi HTML e(), token CSRF, dan validasi role
│       ├── session.php         # Regenerasi session, flash message, & payload modal status
│       └── url.php             # Helper base_url(), asset(), redirect(), dan rute dashboard per role
├── public/                     # Document Root web server
│   ├── dashboard/              # Entry point halaman dashboard (volunteer-*, partner-*, admin-*)
│   ├── assets/
│   │   ├── css/                # app.css (hasil compile Tailwind CLI) & style.css
│   │   ├── images/logos/       # Aset logo Terranova
│   │   ├── js/                 # Script Vanilla JS (app.js, auth/, dashboard/)
│   │   └── uploads/            # Folder penyimpanan file upload (avatars, partners, events, rewards, attendance, levels, badges)
│   ├── index.php               # Landing page utama
│   ├── login.php               # Halaman & handler POST Login Email OTP
│   ├── register.php            # Halaman & handler POST Registrasi Email OTP
│   ├── logout.php              # Handler POST logout & reset session
│   ├── 404.php                 # Halaman error 404
│   ├── 500.php                 # Halaman error 500
│   └── .htaccess               # Aturan rewrite/akses Apache
├── resources/
│   └── css/
│       └── app.css             # Source CSS Tailwind v4 (@import "tailwindcss" & konfigurasi tema)
├── src/                        # Class OOP Repository & Service per domain
│   ├── Admin/                  # AdminDashboardRepository.php
│   ├── Auth/                   # OtpRepository.php
│   ├── Event/                  # EventCategoryRepository.php, EventRegistrationRepository.php, EventRepository.php
│   ├── Gamification/           # GamificationRepository.php, GamificationService.php
│   ├── Mail/                   # MailerService.php
│   ├── Partner/                # PartnerRepository.php
│   ├── Reward/                 # RewardCategoryRepository.php, RewardRedemptionRepository.php, RewardRepository.php
│   ├── User/                   # UserRepository.php
│   └── Volunteer/              # VolunteerDashboardRepository.php
├── storage/
│   ├── logs/app.log            # Catatan error aplikasi
│   └── uploads/                # Direktori penyimpanan tambahan
├── views/                      # Template tampilan HTML murni (dipanggil dari public/)
│   ├── auth/                   # login.php, register.php
│   ├── dashboard/              # Tampilan dashboard untuk admin, partner, dan volunteer
│   ├── errors/                 # 404.php, 500.php, error.php
│   ├── home/                   # index.php (landing page)
│   ├── layouts/                # header.php, footer.php
│   └── partials/               # Komponen UI (navbar, footer-content, auth-status-modal, shell dashboard, lightbox, dsb.)
├── .env.example                # Contoh template konfigurasi environment
├── composer.json               # Dependensi PHP (phpmailer/phpmailer)
└── package.json                # Script build & watch Tailwind CSS v4 CLI
```

---

## Arsitektur & Alur Kerja Aplikasi

### 1. Alur Request Prosedural & Pola PRG (*Post-Redirect-Get*)
Setiap file di `public/` berjalan berurutan dari atas ke bawah:
1. **Bootstrap & Guard:** Memuat `includes/bootstrap.php`, lalu menerapkan `auth_guard.php` (halaman dashboard) atau `guest_guard.php` (halaman `login.php` dan `register.php`).
2. **Inisialisasi Repository/Service:** Membuat instance repository atau service dari `src/` menggunakan koneksi `$pdo`.
3. **Handler `POST` (PRG):** Saat form dikirim, halaman memvalidasi token CSRF, memproses input/upload dan query PDO, menyimpan notifikasi flash ke `$_SESSION`, lalu melakukan `redirect()` agar form tidak terkirim ulang saat browser di-refresh.
4. **Render View:** Memanggil file tampilan di `views/` yang sudah dilengkapi layout `header.php`, `footer.php`, serta modal status atau lightbox bila diperlukan.

### 2. Mekanisme Pengiriman & Verifikasi Email OTP
1. **Kirim OTP:** Sistem mengecek *rate limit* (maksimal 3x dalam 10 menit per sesi) dan memvalidasi email (harus sudah terdaftar saat login, atau belum terdaftar saat registrasi). Kode acak 6 digit dibuat dengan `random_int()`, disimpan sebagai hash (`password_hash`) dengan masa berlaku 5 menit (UTC) di `email_otps`, lalu dikirim via `MailerService` (PHPMailer SMTP).
2. **Verifikasi OTP:** Kode dicocokkan menggunakan `password_verify()` selama belum melewati `expires_at`. Pada saat registrasi, `UserRepository::registerUser()` dijalankan di dalam **PDO Transaction** untuk membuat baris di `users`, `user_profiles`, dan `user_level_histories` sekaligus.

### 3. Aturan Gamifikasi (Saldo Aktif vs Poin `Earn`)
- **Saldo Poin Aktif (`users.points_balance`):** Bertambah dari transaksi `Earn` (menyelesaikan event) atau `Refund` (pembatalan penukaran reward), dan berkurang saat `Redeem` (penukaran reward). Admin juga dapat melakukan `Adjust` (penambahan/pengurangan manual).
- **Akumulasi Poin `Earn` untuk Level & Badge:** Kenaikan **Level** dan pembukaan **Badge** dihitung berdasarkan total akumulasi poin `Earn` (serta jumlah event yang diselesaikan), **bukan** dari sisa saldo aktif. Jadi, ketika Volunteer menukarkan poin untuk reward, level dan badge yang sudah diraih tetap bersifat **permanen** dan tidak turun.

---

## Panduan Instalasi & Menjalankan di Lokal

### Prasyarat
- **PHP >= 8.2** (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- **MySQL** atau **MariaDB**
- **Composer**
- **Node.js & npm**
- Web server lokal seperti **Laravel Herd**, Laragon, XAMPP, atau **PHP built-in server**

---

### Langkah 1 — Clone & Instal Dependensi

Masuk ke direktori project, lalu pasang dependensi PHP dan kompilasi aset Tailwind CSS:

```bash
cd terranova
composer install
npm install
npm run build
```

Jika ingin menjalankan Tailwind CSS dalam mode pengembangan (*watch* otomatis saat ada perubahan kelas CSS):

```bash
npm run dev
```

---

### Langkah 2 — Konfigurasi `.env`

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Lalu sesuaikan isi file `.env`, terutama nama database (`DB_DATABASE=terranova`), zona waktu, dan kredensial SMTP (misalnya Mailtrap / Gmail App Password) untuk pengiriman kode OTP:

```env
APP_NAME="Terranova"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://terranova.test
APP_TIMEZONE=Asia/Jakarta

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=terranova
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4

MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=isi_username_smtp
MAIL_PASSWORD=isi_password_smtp
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@terranova.test
MAIL_FROM_NAME="Terranova"
```

> **Catatan:** Jika menggunakan PHP built-in server (`localhost:8000`), ubah `APP_URL=http://localhost:8000`.

---

### Langkah 3 — Setup Database & Seeder

Buat database kosong bernama `terranova` di MySQL/phpMyAdmin terlebih dahulu:

```sql
CREATE DATABASE IF NOT EXISTS terranova CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Setelah itu, pilih salah satu cara berikut:

#### Cara Cepat (Direkomendasikan — 2 File Gabungan)
Cukup jalankan `database/schema_full.sql` diikuti `database/seed_full.sql`.

- **Via phpMyAdmin:** Buka database `terranova` → masuk ke tab **Import** (atau **SQL**) → jalankan `database/schema_full.sql`, lalu jalankan `database/seed_full.sql`.
- **Via Terminal / CLI MySQL:**
  ```bash
  mysql -u root -p terranova < database/schema_full.sql
  mysql -u root -p terranova < database/seed_full.sql
  ```

#### Cara Bertahap (Modular)
Jika ingin menjalankan skema dan seeder satu per satu, jalankan seluruh file di `database/migrations/` secara berurutan (`001` s.d. `028`), lalu jalankan file di `database/seeders/` secara berurutan:
1. `001_seed_roles_and_account_types.sql`
2. `002_seed_levels.sql`
3. `001_seed_users.sql`
4. `003_seed_admin_user.sql`
5. `004_seed_lecturer_demo_accounts.sql`
6. `005_seed_categories_and_gamification.sql`
7. `006_seed_demo_events_and_rewards.sql`
8. `007_seed_syahnataa_accounts.sql`

---

### Langkah 4 — Daftar Akun Bawaan Seeder

Setelah `database/seed_full.sql` dijalankan, akun-akun berikut sudah tersedia dan siap dipakai login menggunakan **Email OTP**:

| Email | Role | Keterangan |
| :--- | :--- | :--- |
| `muhammadreffyy@gmail.com` | **Admin** | Akun Admin utama bawaan sistem (`Admin Terranova`) |
| `ivanjaya+admin@usu.ac.id` | **Admin** | Akun Admin demo dosen |
| `ivanjaya+partner@usu.ac.id` | **Partner** | Akun Partner demo dosen (`Komunitas Hijau USU Lestari`, status sudah `Approved`) |
| `ivanjaya+volunteer@usu.ac.id` | **User** (Volunteer) | Akun Volunteer demo dosen |
| `syahnataa+admin@gmail.com` | **Admin** | Akun Admin tim pengembang |
| `syahnataa+partner@gmail.com` | **Partner** | Akun Partner tim pengembang (`Deli Hijau Nusantara`, status sudah `Approved`) |
| `syahnataa+volunteer@gmail.com` | **User** (Volunteer) | Akun Volunteer tim pengembang |

Selain akun di atas, `seed_full.sql` juga mengisi data awal **2 level** (`Tunas Hijau`, `Sahabat Alam`), **kategori kegiatan & reward**, **badge**, serta **contoh kegiatan dan reward** siap pakai.

---

### Langkah 5 — Menjalankan Server Lokal

- **Menggunakan Laravel Herd:**
  Pastikan folder project berada di direktori yang dipantau Herd, lalu buka langsung di browser:
  `http://terranova.test`

- **Menggunakan PHP Built-in Server:**
  Arahkan document root ke folder `public/`:
  ```bash
  php -S localhost:8000 -t public
  ```
  Lalu buka `http://localhost:8000` di browser.
