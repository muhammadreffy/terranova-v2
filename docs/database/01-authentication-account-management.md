# Authentication & Account Management

## 1. Gambaran Umum

Modul Authentication & Account Management bertanggung jawab mengelola proses autentikasi, pembuatan akun, verifikasi email, serta pengaturan role pengguna di platform Terranova.

Sistem autentikasi Terranova menggunakan Email OTP (One-Time Password), sehingga pengguna tidak perlu menggunakan password untuk melakukan registrasi maupun login.

Modul ini memiliki lima tabel:

1. `roles`
2. `account_role_types`
3. `users`
4. `email_otps`
5. `partner_applications`

Modul ini juga mengatur tiga jenis akun:

- `personal`: akun pribadi.
- `business`: akun bisnis.
- `admin`: akun administrator.

Satu akun hanya memiliki satu role pada satu waktu.

## 2. Role dan Jenis Akun

Terranova memiliki tiga role utama:

| Role    | Keterangan                                                                        |
| ------- | --------------------------------------------------------------------------------- |
| User    | Pengguna yang dapat mengikuti kegiatan lingkungan dan menggunakan fitur platform. |
| Partner | Mitra bisnis yang dapat mengelola event dan reward miliknya sendiri.              |
| Admin   | Administrator yang memiliki kewenangan pengelolaan platform.                      |

Jenis akun dan role memiliki hubungan yang dibatasi sebagai berikut:

| Account Type | Role yang Diperbolehkan |
| ------------ | ----------------------- |
| personal     | User                    |
| business     | User                    |
| business     | Partner                 |
| admin        | Admin                   |

**Ketentuan:**

1. Setiap akun hanya memiliki satu jenis akun.
2. Setiap akun hanya memiliki satu role aktif.
3. Akun `personal` hanya dapat memiliki role `User`.
4. Akun `business` dapat memiliki role `User` atau `Partner`.
5. Akun `admin` hanya dapat memiliki role `Admin`.
6. Perubahan role dari `User` menjadi `Partner` dilakukan setelah pengajuan Partner disetujui Admin.
7. Akun Admin dibuat melalui proses khusus dan bukan melalui registrasi pengguna biasa.

Kombinasi jenis akun dan role yang diperbolehkan disimpan dalam tabel `account_role_types` dan dijaga menggunakan composite foreign key pada tabel `users`.

## 3. Alur Sistem

### 3.1 Registrasi Akun

1. Pengguna memasukkan alamat email.
2. Sistem membuat OTP dan mengirimkannya ke email pengguna.
3. Sistem menyimpan OTP dalam bentuk hash ke tabel `email_otps`.
4. Pengguna memasukkan OTP yang diterima.
5. Sistem memvalidasi OTP, termasuk masa berlaku dan status penggunaannya.
6. Jika valid, sistem membuat akun pada tabel `users`.
7. Sistem menetapkan jenis akun dan role awal sesuai pilihan registrasi.
8. Sistem menetapkan Level 1 sebagai level awal pengguna.
9. Sistem mencatat waktu verifikasi email pada `email_verified_at`.
10. Sistem membuat data profil pengguna pada `user_profiles`.

Untuk akun bisnis, pembuatan `partner_profiles` dilakukan setelah informasi bisnis yang diwajibkan dilengkapi.

### 3.2 Login

1. Pengguna memasukkan alamat email.
2. Sistem membuat dan mengirim OTP.
3. Sistem menyimpan OTP dalam bentuk hash.
4. Pengguna memasukkan OTP.
5. Sistem memvalidasi OTP.
6. Jika valid, sistem mengizinkan pengguna masuk ke akun sesuai role yang tersimpan pada tabel `users`.

### 3.3 Pengajuan Menjadi Partner

1. Pengguna dengan jenis akun `business` melengkapi profil bisnis.
2. Pengguna mengajukan permohonan menjadi Partner.
3. Sistem membuat data pengajuan pada `partner_applications` dengan status `Pending`.
4. Admin memeriksa pengajuan.
5. Admin dapat menyetujui atau menolak pengajuan.
6. Jika disetujui, role pengguna berubah dari `User` menjadi `Partner`.
7. Jika ditolak, role pengguna tetap `User`.
8. Pengguna yang ditolak dapat memperbaiki informasi dan mengajukan permohonan kembali.

Perubahan role dan keputusan pengajuan harus dilakukan dalam satu transaksi database.

## 4. Daftar Tabel

| No. | Nama Tabel             | Fungsi                                                       |
| --- | ---------------------- | ------------------------------------------------------------ |
| 1   | `roles`                | Menyimpan daftar role pengguna.                              |
| 2   | `account_role_types`   | Menentukan kombinasi jenis akun dan role yang diperbolehkan. |
| 3   | `users`                | Menyimpan informasi utama akun pengguna.                     |
| 4   | `email_otps`           | Menyimpan data OTP untuk registrasi dan login.               |
| 5   | `partner_applications` | Menyimpan riwayat pengajuan menjadi Partner.                 |

## 5. Struktur Tabel

### 5.1 Tabel `roles`

**Fungsi:** Menyimpan daftar role yang tersedia pada platform Terranova.

Struktur atribut:

```text
roles
-----
id          BIGINT UNSIGNED     PK
name        VARCHAR(50)         NOT NULL, UNIQUE
description VARCHAR(255)        NULL
created_at  TIMESTAMP           NOT NULL
updated_at  TIMESTAMP           NOT NULL
```

**Primary Key:** `id`

**Ketentuan:**

1. Nama role harus unik.
2. Role hanya dapat dikelola oleh Admin melalui pengaturan sistem.
3. Role yang sudah digunakan oleh akun tidak boleh dihapus secara fisik.
4. Role yang tersedia dalam MVP adalah `User`, `Partner`, dan `Admin`.

### 5.2 Tabel `account_role_types`

**Fungsi:** Menyimpan daftar kombinasi jenis akun dan role yang diperbolehkan dalam sistem.

Tabel ini berfungsi sebagai referensi validasi hubungan antara jenis akun dan role.

Struktur atribut:

```text
account_role_types
------------------
account_type VARCHAR(20)         NOT NULL, PK
role_id      BIGINT UNSIGNED     NOT NULL, PK
```

**Composite Primary Key:**

- `account_type`
- `role_id`

**Foreign Key:**

- `role_id` → `roles.id`

**Data kombinasi yang diperbolehkan:**

| account_type | role_id (referensi roles) |
| ------------ | ------------------------- |
| personal     | User                      |
| business     | User                      |
| business     | Partner                   |
| admin        | Admin                     |

**Ketentuan:**

1. Setiap kombinasi `account_type` dan `role_id` harus unik.
2. Setiap `role_id` harus mengacu pada role yang tersedia dalam tabel `roles`.
3. Hanya kombinasi yang terdaftar pada tabel ini yang boleh digunakan oleh tabel `users`.
4. Data kombinasi dikelola melalui konfigurasi sistem oleh Admin.
5. Kombinasi jenis akun dan role yang tidak terdaftar tidak boleh digunakan untuk membuat atau memperbarui akun.

**Catatan desain:**

Tabel ini menggunakan composite primary key karena keunikan data ditentukan oleh kombinasi dua atribut, bukan oleh salah satu atribut saja.

### 5.3 Tabel `users`

**Fungsi:** Menyimpan informasi utama akun pengguna Terranova.

Struktur atribut:

```text
users
-----
id              BIGINT UNSIGNED     PK
email           VARCHAR(255)        NOT NULL, UNIQUE
phone_number    VARCHAR(20)         NULL, UNIQUE
role_id         BIGINT UNSIGNED     NOT NULL
account_type    VARCHAR(20)         NOT NULL
email_verified_at TIMESTAMP         NULL
points_balance  BIGINT UNSIGNED     NOT NULL DEFAULT 0
level_id        BIGINT UNSIGNED     NOT NULL, FK
created_at      TIMESTAMP           NOT NULL
updated_at      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `(account_type, role_id)` → `account_role_types(account_type, role_id)`
- `level_id` → `levels.id`

**Composite Foreign Key:**

Tabel `users` menggunakan composite foreign key yang menghubungkan dua atribut sekaligus:

```text
users(account_type, role_id)
    REFERENCES account_role_types(account_type, role_id)
```

Dengan hubungan ini, database hanya menerima kombinasi jenis akun dan role yang sudah terdaftar pada `account_role_types`.

Foreign key langsung dari `users.role_id` ke `roles.id` tidak diperlukan karena:

1. `users.role_id` merupakan bagian dari composite foreign key ke `account_role_types`.
2. `account_role_types.role_id` memiliki foreign key ke `roles.id`.
3. Dengan demikian, validitas role tetap dijamin melalui hubungan tersebut.

**Penjelasan atribut:**

| Atribut             | Keterangan                                              |
| ------------------- | ------------------------------------------------------- |
| `id`                | Identitas unik akun pengguna.                           |
| `email`             | Alamat email yang digunakan untuk registrasi dan login. |
| `phone_number`      | Nomor telepon pengguna, bersifat opsional.              |
| `role_id`           | Role yang dimiliki pengguna.                            |
| `account_type`      | Jenis akun pengguna.                                    |
| `email_verified_at` | Waktu ketika email berhasil diverifikasi.               |
| `points_balance`    | Saldo poin pengguna saat ini.                           |
| `level_id`          | Level pengguna saat ini.                                |
| `created_at`        | Waktu pembuatan akun.                                   |
| `updated_at`        | Waktu terakhir perubahan data akun.                     |

**Ketentuan:**

1. Email harus unik.
2. Nomor telepon bersifat opsional, tetapi jika diisi harus unik.
3. Setiap akun wajib memiliki satu jenis akun dan satu role.
4. Kombinasi jenis akun dan role wajib tersedia pada `account_role_types`.
5. Akun yang baru didaftarkan harus memiliki email terverifikasi.
6. `points_balance` dimulai dari 0.
7. `level_id` wajib diisi dengan referensi Level 1 ketika akun dibuat.
8. Saldo poin harus diperbarui melalui transaksi yang sesuai pada modul Points Management.
9. Level pengguna diperbarui berdasarkan ketentuan modul Level Management.
10. Akun Admin dibuat melalui proses khusus.
11. Akun tidak dihapus secara fisik dalam cakupan MVP.

### 5.4 Tabel `email_otps`

**Fungsi:** Menyimpan informasi OTP yang digunakan untuk registrasi dan login.

Struktur atribut:

```text
email_otps
----------
id              BIGINT UNSIGNED     PK
email           VARCHAR(255)        NOT NULL
otp_hash        VARCHAR(255)        NOT NULL
expires_at      TIMESTAMP           NOT NULL
used_at         TIMESTAMP           NULL
invalidated_at  TIMESTAMP           NULL
active_email    VARCHAR(255)        GENERATED, NULL, UNIQUE
created_at      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Generated Column:**

- `active_email`

Generated column digunakan untuk memastikan hanya terdapat satu OTP aktif untuk setiap alamat email.

Secara konseptual:

- Jika OTP belum digunakan dan belum dibatalkan, `active_email` berisi alamat email.
- Jika OTP sudah digunakan atau dibatalkan, `active_email` bernilai NULL.

Unique constraint pada `active_email` memastikan satu alamat email tidak memiliki lebih dari satu OTP aktif.

**Ketentuan:**

1. OTP digunakan untuk registrasi dan login.
2. OTP disimpan dalam bentuk hash, bukan plaintext.
3. OTP memiliki masa berlaku.
4. OTP hanya dapat digunakan satu kali.
5. OTP yang sudah digunakan tidak dapat digunakan kembali.
6. OTP yang sudah kedaluwarsa tidak dapat digunakan.
7. Setiap email hanya boleh memiliki satu OTP aktif.
8. Pembuatan OTP baru harus membatalkan OTP aktif sebelumnya untuk email yang sama.
9. OTP yang sudah digunakan atau dibatalkan tetap disimpan sebagai riwayat.
10. Pembuatan OTP baru dan pembatalan OTP sebelumnya harus dilakukan dalam satu transaksi.
11. OTP yang sudah kedaluwarsa tetapi belum ditandai batal harus dinyatakan tidak aktif ketika sistem menerbitkan OTP baru.
12. Tabel ini tidak menggunakan foreign key ke `users`, karena OTP diperlukan sebelum akun pengguna dibuat.

### 5.5 Tabel `partner_applications`

**Fungsi:** Menyimpan riwayat permohonan pengguna bisnis untuk menjadi Partner Terranova.

Struktur atribut:

```text
partner_applications
--------------------
id              BIGINT UNSIGNED     PK
user_id         BIGINT UNSIGNED     NOT NULL, FK
status          VARCHAR(20)         NOT NULL
pending_user_id BIGINT UNSIGNED     GENERATED, NULL, UNIQUE
reviewed_by     BIGINT UNSIGNED     NULL, FK
reviewed_at     TIMESTAMP           NULL
rejection_reason TEXT               NULL
created_at      TIMESTAMP           NOT NULL
updated_at      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `user_id` → `users.id`
- `reviewed_by` → `users.id`

**Status pengajuan:**

- `Pending`
- `Approved`
- `Rejected`

**Generated Column:**

`pending_user_id` digunakan untuk memastikan setiap pengguna hanya memiliki satu pengajuan berstatus `Pending`.

Secara konseptual:

- Jika status `Pending`, `pending_user_id` berisi `user_id`.
- Jika status bukan `Pending`, `pending_user_id` bernilai NULL.

Unique constraint pada `pending_user_id` mencegah satu pengguna memiliki beberapa pengajuan yang masih menunggu keputusan Admin.

**Ketentuan:**

1. Pengajuan hanya dapat dilakukan oleh akun dengan `account_type = business` dan role `User`.
2. Pengguna harus melengkapi profil bisnis sebelum mengajukan permohonan.
3. Satu pengguna hanya boleh memiliki satu pengajuan berstatus `Pending`.
4. Pengguna dapat mengajukan permohonan kembali setelah pengajuan sebelumnya berstatus `Rejected`.
5. Pengajuan yang ditolak tidak diubah menjadi pengajuan baru; pengajuan ulang dibuat sebagai baris baru.
6. Pengajuan yang sudah disetujui atau ditolak tidak dapat diproses ulang.
7. Keputusan pengajuan hanya dapat dilakukan oleh Admin.
8. Jika pengajuan disetujui, role pengguna berubah dari `User` menjadi `Partner`.
9. Perubahan role harus menggunakan kombinasi `business` dan `Partner` yang tersedia di `account_role_types`.
10. Jika pengajuan ditolak, role pengguna tetap `User`.
11. Pengajuan berstatus `Pending` harus memiliki `reviewed_by`, `reviewed_at`, dan `rejection_reason` bernilai NULL.
12. Pengajuan berstatus `Approved` harus memiliki `reviewed_by` dan `reviewed_at`, sedangkan `rejection_reason` bernilai NULL.
13. Pengajuan berstatus `Rejected` harus memiliki `reviewed_by`, `reviewed_at`, dan `rejection_reason`.
14. Riwayat pengajuan tidak dihapus secara fisik.

## 6. Relasi Antar Tabel

| Tabel Asal           | Tabel Tujuan           | Relasi      | Keterangan                                                               |
| -------------------- | ---------------------- | ----------- | ------------------------------------------------------------------------ |
| `roles`              | `account_role_types`   | One-to-Many | Satu role dapat digunakan oleh beberapa jenis akun yang diperbolehkan.   |
| `account_role_types` | `users`                | One-to-Many | Satu kombinasi jenis akun dan role dapat digunakan oleh banyak pengguna. |
| `levels`             | `users`                | One-to-Many | Satu level dapat dimiliki banyak pengguna.                               |
| `users`              | `partner_applications` | One-to-Many | Satu pengguna dapat memiliki beberapa riwayat pengajuan Partner.         |
| `users`              | `partner_applications` | One-to-Many | Satu Admin dapat meninjau banyak pengajuan melalui `reviewed_by`.        |

**Catatan:**

Tabel `email_otps` tidak memiliki relasi foreign key dengan `users`, karena OTP harus dapat dibuat sebelum akun pengguna tersedia.

## 7. Constraint dan Aturan Bisnis

### 7.1 Constraint Akun

1. Email wajib diisi dan unik.
2. Nomor telepon boleh NULL, tetapi harus unik jika diisi.
3. Setiap akun hanya memiliki satu jenis akun.
4. Setiap akun hanya memiliki satu role.
5. Kombinasi jenis akun dan role harus terdaftar di `account_role_types`.
6. Akun baru harus menggunakan Level 1.
7. Saldo poin awal adalah 0.

### 7.2 Constraint Role

1. Role yang tersedia adalah User, Partner, dan Admin.
2. Personal hanya dapat memiliki role User.
3. Business dapat memiliki role User atau Partner.
4. Admin hanya dapat memiliki role Admin.
5. Perubahan role hanya dapat dilakukan melalui proses yang memiliki kewenangan.
6. Perubahan role pengguna bisnis menjadi Partner harus dilakukan setelah pengajuan disetujui.

### 7.3 Constraint OTP

1. OTP wajib disimpan dalam bentuk hash.
2. OTP memiliki masa berlaku.
3. OTP hanya dapat digunakan satu kali.
4. OTP yang kedaluwarsa tidak dapat digunakan.
5. Satu email hanya boleh memiliki satu OTP aktif.
6. OTP sebelumnya harus dibatalkan ketika OTP baru diterbitkan.
7. OTP yang telah digunakan atau dibatalkan tetap dipertahankan sebagai riwayat.

### 7.4 Constraint Partner Application

1. Hanya akun bisnis dengan role User yang dapat mengajukan permohonan Partner.
2. Satu pengguna hanya boleh memiliki satu pengajuan Pending.
3. Pengajuan yang ditolak dapat diajukan kembali melalui baris baru.
4. Pengajuan yang disetujui mengubah role menjadi Partner.
5. Pengajuan yang ditolak tidak mengubah role.
6. Keputusan harus mencatat Admin yang melakukan peninjauan dan waktu peninjauan.
7. Alasan penolakan wajib diisi jika status Rejected.

## 8. Ketentuan Integritas dan Transaksi

### 8.1 Pembuatan Akun

Proses pembuatan akun harus memastikan bahwa:

- OTP valid dan belum digunakan.
- Email belum terdaftar.
- Kombinasi jenis akun dan role diperbolehkan.
- Level awal tersedia.
- Akun dibuat dengan saldo poin 0.
- OTP ditandai sudah digunakan.
- Data akun dan perubahan status OTP dilakukan secara konsisten.

### 8.2 Penerbitan OTP

Penerbitan OTP baru harus:

1. Mengidentifikasi OTP aktif untuk email terkait.
2. Membatalkan OTP aktif sebelumnya.
3. Membuat OTP baru dan menyimpan hash-nya.
4. Menetapkan waktu kedaluwarsa.

Seluruh perubahan database dilakukan dalam satu transaksi.

### 8.3 Persetujuan Partner

Persetujuan pengajuan Partner harus:

1. Memastikan pengajuan masih berstatus Pending.
2. Memastikan pengguna masih memiliki jenis akun business dan role User.
3. Mengubah status pengajuan menjadi Approved.
4. Mengisi Admin yang meninjau dan waktu peninjauan.
5. Mengubah role pengguna menjadi Partner.
6. Memastikan kombinasi business dan Partner tersedia di `account_role_types`.

Perubahan status pengajuan dan role pengguna harus dilakukan dalam satu transaksi.

### 8.4 Penolakan Partner

Penolakan pengajuan harus:

1. Memastikan pengajuan masih berstatus Pending.
2. Mengubah status menjadi Rejected.
3. Mengisi Admin yang meninjau.
4. Mengisi waktu peninjauan.
5. Mengisi alasan penolakan.
6. Mempertahankan role pengguna sebagai User.

## 9. Ketergantungan Modul

Modul Authentication & Account Management memiliki ketergantungan dengan modul lain:

- **User Profile & Partner Profile:** Menyediakan informasi profil pengguna dan profil bisnis.
- **Level Management:** Menyediakan data level awal yang diberikan ketika akun dibuat.
- **Points Management:** Mengelola saldo poin pengguna yang disimpan pada tabel `users`.

Modul ini menjadi dasar autentikasi dan identifikasi pengguna bagi seluruh modul Terranova.

## 10. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
