# Database Design Overview

## 1. Gambaran Umum

Database Terranova dirancang untuk mendukung platform **Environmental Action Gamification Platform**, yaitu platform yang menghubungkan pengguna dengan kegiatan sukarelawan lingkungan serta memberikan apresiasi melalui sistem poin, level, badge, dan reward.

Database dirancang menggunakan model relational database dengan pemisahan tabel berdasarkan fungsi dan tanggung jawab masing-masing modul.

Perancangan database mempertimbangkan:

- Integritas dan konsistensi data.
- Normalisasi database.
- Relasi antartabel.
- Constraint dan aturan bisnis.
- Keamanan dan kepemilikan data.
- Konsistensi transaksi.
- Kemudahan pengembangan aplikasi.

## 2. Tujuan Database

Database Terranova bertujuan untuk:

1. Mengelola akun dan autentikasi pengguna.
2. Mengelola profil pengguna dan Partner.
3. Mengelola kegiatan lingkungan.
4. Mengelola pendaftaran dan partisipasi pengguna.
5. Mengelola reward.
6. Mengelola penukaran reward.
7. Mengelola transaksi dan saldo poin.
8. Mengelola level pengguna.
9. Mengelola badge dan pencapaiannya.

## 3. Role Pengguna

Terranova memiliki tiga role utama.

### 3.1 User

User merupakan pengguna yang mengikuti kegiatan lingkungan.

Hak akses utama:

- Mengelola profil pribadi.
- Melihat kegiatan lingkungan.
- Mendaftar kegiatan.
- Mengunggah bukti partisipasi.
- Memperoleh poin.
- Melihat level dan badge.
- Menukarkan reward.

### 3.2 Partner

Partner merupakan mitra bisnis yang menyediakan kegiatan atau reward di Terranova.

Hak akses utama:

- Mengelola kegiatan miliknya.
- Melihat peserta kegiatan miliknya sesuai kebutuhan operasional.
- Memeriksa bukti partisipasi kegiatan miliknya.
- Mengelola reward miliknya.
- Memverifikasi kode reward miliknya.

Partner tidak memiliki akses untuk melihat saldo maupun ledger poin pengguna.

### 3.3 Admin

Admin merupakan pengelola utama platform Terranova.

Hak akses utama:

- Mengelola pengguna.
- Menyetujui aplikasi Partner.
- Mengelola kegiatan.
- Meninjau kegiatan Partner.
- Mengelola kategori kegiatan.
- Mengelola reward.
- Meninjau reward Partner.
- Mengelola transaksi dan penyesuaian poin.
- Mengelola level.
- Mengelola badge.
- Mengelola kategori badge.

## 4. Pembagian Modul dan Daftar Tabel

Database Terranova dibagi menjadi sembilan modul utama.

### 4.1 Authentication & Account Management

Mengelola akun, role, autentikasi, verifikasi email, dan pengajuan Partner.

Daftar tabel:

1. `roles`
2. `account_role_types`
3. `users`
4. `email_otps`
5. `partner_applications`

Jumlah: 5 tabel.

### 4.2 User Profile & Partner Profile

Mengelola informasi profil pengguna dan informasi bisnis Partner.

Daftar tabel:

1. `user_profiles`
2. `partner_profiles`

Jumlah: 2 tabel.

### 4.3 Event Management

Mengelola kegiatan lingkungan, kategori kegiatan, hubungan kegiatan dengan kategori, serta histori peninjauan kegiatan.

Daftar tabel:

1. `events`
2. `event_categories`
3. `event_category`
4. `event_reviews`

Jumlah: 4 tabel.

### 4.4 Event Registration & Participation

Mengelola pendaftaran pengguna dan bukti partisipasi kegiatan.

Daftar tabel:

1. `event_registrations`
2. `event_attendance_submissions`

Jumlah: 2 tabel.

### 4.5 Reward Management

Mengelola kategori reward, reward, histori peninjauan, histori perubahan harga, dan histori perubahan stok.

Daftar tabel:

1. `reward_categories`
2. `rewards`
3. `reward_reviews`
4. `reward_price_histories`
5. `reward_stock_histories`

Jumlah: 5 tabel.

### 4.6 Reward Redemption

Mengelola transaksi penukaran reward, unit redemption, kode redemption, dan histori status item.

Daftar tabel:

1. `reward_redemptions`
2. `reward_redemption_items`
3. `reward_redemption_item_histories`

Jumlah: 3 tabel.

### 4.7 Points Management

Mengelola transaksi Earn, Redeem, Refund, Adjustment, dan saldo poin pengguna.

Daftar tabel:

1. `points_transactions`

Jumlah: 1 tabel.

Saldo terkini disimpan pada atribut `users.points_balance`.

### 4.8 Level Management

Mengelola konfigurasi level dan histori pencapaian level pengguna.

Daftar tabel:

1. `levels`
2. `user_level_histories`

Jumlah: 2 tabel.

### 4.9 Badge Management

Mengelola kategori badge, informasi badge, kriteria pencapaian, dan badge yang diperoleh pengguna.

Daftar tabel:

1. `badge_categories`
2. `badges`
3. `badge_criteria`
4. `user_badges`

Jumlah: 4 tabel.

## 5. Ringkasan Jumlah Tabel

| No. | Modul                               | Jumlah Tabel |
| --- | ----------------------------------- | -----------: |
| 1   | Authentication & Account Management |            5 |
| 2   | User Profile & Partner Profile      |            2 |
| 3   | Event Management                    |            4 |
| 4   | Event Registration & Participation  |            2 |
| 5   | Reward Management                   |            5 |
| 6   | Reward Redemption                   |            3 |
| 7   | Points Management                   |            1 |
| 8   | Level Management                    |            2 |
| 9   | Badge Management                    |            4 |
|     | **Total**                           |       **28** |

## 6. Gambaran Hubungan Antar Modul

Hubungan utama antarmodul adalah sebagai berikut:

1. Authentication & Account Management menyediakan identitas pengguna untuk seluruh modul.
2. User Profile & Partner Profile menyimpan informasi profil pengguna dan bisnis Partner.
3. Event Management menyediakan kegiatan yang dapat diikuti pengguna.
4. Event Registration & Participation menghubungkan pengguna dengan kegiatan.
5. Bukti partisipasi yang disetujui menghasilkan penyelesaian registrasi dan transaksi Earn.
6. Reward Management menyediakan reward yang dapat ditukarkan.
7. Reward Redemption mencatat transaksi penukaran reward.
8. Points Management mencatat seluruh perubahan poin.
9. Level Management menggunakan transaksi Earn untuk menentukan level pengguna.
10. Badge Management menggunakan penyelesaian event dan transaksi Earn untuk mengevaluasi badge.

## 7. Gambaran Alur Data Utama

### 7.1 Alur Akun

1. Pengguna melakukan registrasi.
2. Email diverifikasi.
3. Sistem menyimpan akun pengguna.
4. Pengguna melengkapi profil.
5. Pengguna Business dapat mengajukan Partner.
6. Admin meninjau pengajuan Partner.

### 7.2 Alur Kegiatan

1. Admin atau Partner membuat kegiatan.
2. Kegiatan Partner harus melalui proses peninjauan Admin.
3. Kegiatan yang diterbitkan dapat didaftarkan oleh User.
4. User mengikuti kegiatan.
5. User mengunggah bukti partisipasi.
6. Bukti diperiksa.
7. Bukti yang disetujui menghasilkan status registrasi Completed.
8. Sistem memberikan Earn.

### 7.3 Alur Reward

1. Admin atau Partner membuat reward.
2. Reward Partner melalui proses peninjauan Admin.
3. Reward aktif dapat ditukarkan oleh User.
4. Sistem memeriksa saldo dan persyaratan.
5. Sistem mencatat transaksi redemption.
6. Sistem mengurangi saldo dan stok jika terbatas.
7. Sistem menerbitkan kode untuk setiap unit reward.
8. Kode diverifikasi oleh pihak yang berwenang.

### 7.4 Alur Poin dan Pencapaian

1. User mendapatkan Earn setelah menyelesaikan kegiatan.
2. User dapat menggunakan poin untuk redemption.
3. User dapat memperoleh Refund ketika item redemption dibatalkan.
4. Admin dapat melakukan Adjustment.
5. Level dievaluasi berdasarkan lifetime earned points.
6. Badge dievaluasi berdasarkan kriteria pencapaian.

## 8. Prinsip Umum Perancangan Database

Perancangan database Terranova menggunakan prinsip berikut:

### 8.1 Normalisasi

Tabel dipisahkan berdasarkan tanggung jawab data untuk mengurangi redundansi dan menjaga konsistensi.

### 8.2 Primary Key dan Foreign Key

Setiap tabel memiliki primary key dan menggunakan foreign key untuk menjaga integritas relasi.

### 8.3 Unique Constraint

Unique constraint digunakan untuk mencegah duplikasi data yang tidak diperbolehkan.

### 8.4 Check Constraint dan Validasi

Aturan nilai dan status menggunakan constraint database jika memungkinkan serta validasi aplikasi untuk aturan lintas tabel.

### 8.5 Histori Data

Histori transaksi dan perubahan penting dipertahankan untuk kebutuhan penelusuran.

### 8.6 Konsistensi Transaksi

Proses yang mengubah beberapa tabel terkait harus dijalankan secara atomik menggunakan transaksi database.

### 8.7 Pengelolaan Poin

Saldo poin disimpan pada `users.points_balance`, sedangkan seluruh perubahan saldo dicatat pada `points_transactions`.

### 8.8 Pengelolaan Waktu

Waktu kegiatan disimpan dalam UTC menggunakan DATETIME, sedangkan zona waktu kegiatan dicatat menggunakan nama zona waktu IANA.

Terranova pada MVP mendukung zona waktu Indonesia:

- `Asia/Jakarta`
- `Asia/Makassar`
- `Asia/Jayapura`

Aplikasi bertanggung jawab melakukan konversi waktu lokal dan UTC.

Koneksi database dikonfigurasi menggunakan zona waktu UTC untuk konsistensi penggunaan TIMESTAMP.

### 8.9 Pengelolaan Status

Status setiap entitas dikelola secara terpisah sesuai tanggung jawab masing-masing tabel.

Status kegiatan tidak disamakan dengan status registrasi, dan status transaksi redemption tidak disimpan sebagai status keseluruhan apabila dapat diturunkan dari status item.

## 9. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi Target   | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |

## 10. Cakupan Dokumentasi Database

Dokumentasi database Terranova terdiri dari:

| File                                      | Modul                               |
| ----------------------------------------- | ----------------------------------- |
| `00-database-design-overview.md`          | Database Design Overview            |
| `01-authentication-account-management.md` | Authentication & Account Management |
| `02-user-profile-partner-profile.md`      | User Profile & Partner Profile      |
| `03-event-management.md`                  | Event Management                    |
| `04-event-registration-participation.md`  | Event Registration & Participation  |
| `05-reward-management.md`                 | Reward Management                   |
| `06-reward-redemption.md`                 | Reward Redemption                   |
| `07-points-management.md`                 | Points Management                   |
| `08-level-management.md`                  | Level Management                    |
| `09-badge-management.md`                  | Badge Management                    |

Dokumentasi ini menjadi acuan perancangan struktur database Terranova sebelum dilanjutkan ke tahap implementasi SQL dan pengembangan aplikasi.
