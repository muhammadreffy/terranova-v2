# User Profile & Partner Profile

## 1. Gambaran Umum

Modul User Profile & Partner Profile bertanggung jawab menyimpan informasi tambahan mengenai identitas pribadi pengguna dan informasi bisnis Partner pada platform Terranova.

Informasi akun utama seperti email, nomor telepon, jenis akun, dan role disimpan pada tabel `users` dalam modul Authentication & Account Management.

Sementara itu, informasi profil yang lebih lengkap disimpan secara terpisah pada modul ini.

Modul ini memiliki dua jenis profil:

- **User Profile:** Menyimpan informasi pribadi pengguna yang berperan sebagai Volunteer.
- **Partner Profile:** Menyimpan informasi bisnis milik akun yang mendaftar sebagai Partner.

Setiap profil memiliki hubungan one-to-one dengan satu akun pada tabel `users`.

## 2. Alur Sistem

### 2.1 User Profile

1. Pengguna berhasil melakukan registrasi dan akun dibuat.
2. Sistem menyediakan profil pengguna yang terhubung dengan akun tersebut.
3. Pengguna dapat melengkapi informasi profilnya.
4. Informasi profil disimpan pada tabel `user_profiles`.
5. Pengguna dapat memperbarui informasi profilnya.
6. Pengguna wajib melengkapi profil sebelum dapat mendaftar event.

Profil pengguna boleh belum lengkap setelah registrasi.

### 2.2 Partner Profile

1. Pengguna memilih jenis akun Business saat registrasi.
2. Setelah akun dibuat, pengguna melengkapi informasi bisnis.
3. Informasi bisnis disimpan pada tabel `partner_profiles`.
4. Profil bisnis harus dilengkapi sebelum pengguna mengajukan Partner Application.
5. Sebelum disetujui sebagai Partner, pemilik akun Business dapat memperbarui informasi profil bisnisnya.
6. Setelah akun memperoleh role Partner, perubahan informasi profil bisnis hanya dapat dilakukan oleh Admin.

Profil bisnis tetap disimpan meskipun pengajuan Partner ditolak, sehingga pengguna dapat memperbaiki informasi dan mengajukan kembali.

## 3. Daftar Tabel

Modul User Profile & Partner Profile memiliki dua tabel:

| No. | Nama Tabel         | Fungsi                                       |
| --- | ------------------ | -------------------------------------------- |
| 1   | `user_profiles`    | Menyimpan informasi profil pribadi pengguna. |
| 2   | `partner_profiles` | Menyimpan informasi profil bisnis Partner.   |

## 4. Struktur Tabel

### 4.1 Tabel `user_profiles`

**Fungsi:** Menyimpan informasi tambahan mengenai identitas pribadi pengguna.

Struktur atribut:

```text
user_profiles
-------------
user_id          BIGINT UNSIGNED     PK, FK
full_name        VARCHAR(150)        NULL
profile_photo    VARCHAR(255)        NULL
created_at       TIMESTAMP           NOT NULL
updated_at       TIMESTAMP           NOT NULL
```

**Primary Key:** `user_id`

**Foreign Key:**

- `user_id` → `users.id`

**Relasi:**

- Satu akun pengguna memiliki maksimal satu profil pengguna.
- Satu profil pengguna hanya dimiliki oleh satu akun.

**Ketentuan:**

- Profil dapat dibuat dalam keadaan belum lengkap setelah registrasi.
- `full_name` boleh bernilai NULL ketika akun baru dibuat.
- `full_name` wajib dilengkapi sebelum pengguna mendaftar event.
- `profile_photo` bersifat opsional.
- Pengguna dapat memperbarui nama dan foto profilnya.

### 4.2 Tabel `partner_profiles`

**Fungsi:** Menyimpan informasi identitas dan informasi bisnis milik akun Business yang mengajukan diri sebagai Partner.

Struktur atribut:

```text
partner_profiles
----------------
user_id             BIGINT UNSIGNED     PK, FK
business_name       VARCHAR(150)        NOT NULL
description         TEXT                NOT NULL
logo                VARCHAR(255)        NULL
address             VARCHAR(255)        NOT NULL
village             VARCHAR(100)        NOT NULL
district            VARCHAR(100)        NOT NULL
city                VARCHAR(100)        NOT NULL
province            VARCHAR(100)        NOT NULL
postal_code         VARCHAR(10)         NULL
website_url         VARCHAR(255)        NULL
social_media_url    VARCHAR(255)        NULL
created_at          TIMESTAMP           NOT NULL
updated_at          TIMESTAMP           NOT NULL
```

**Primary Key:** `user_id`

**Foreign Key:**

- `user_id` → `users.id`

**Relasi:**

- Satu akun pengguna memiliki maksimal satu profil Partner.
- Satu profil Partner hanya dimiliki oleh satu akun.

**Ketentuan:**

- Profil bisnis harus dilengkapi sebelum pengajuan Partner Application.
- `logo`, `postal_code`, `website_url`, dan `social_media_url` bersifat opsional.
- Informasi alamat disimpan dalam beberapa kolom agar setiap bagian alamat dapat dikelola secara terpisah.
- `social_media_url` hanya menyimpan satu tautan media sosial untuk kebutuhan MVP.
- Sebelum akun disetujui sebagai Partner, pemilik akun Business dapat melengkapi dan memperbarui profil bisnisnya.
- Setelah akun memperoleh role Partner, perubahan profil bisnis hanya dapat dilakukan oleh Admin.
- Profil bisnis tetap tersimpan meskipun pengajuan Partner ditolak.

## 5. Relasi Antar Tabel

| Tabel Asal | Tabel Tujuan       | Relasi     | Keterangan                                        |
| ---------- | ------------------ | ---------- | ------------------------------------------------- |
| `users`    | `user_profiles`    | One-to-One | Satu akun memiliki maksimal satu profil pengguna. |
| `users`    | `partner_profiles` | One-to-One | Satu akun memiliki maksimal satu profil bisnis.   |

Kedua tabel profil menggunakan `user_id` sebagai primary key sekaligus foreign key yang mengacu pada `users.id`.

## 6. Ketentuan dan Constraint Umum

1. Setiap profil harus terhubung dengan akun yang valid pada tabel `users`.
2. Satu akun tidak boleh memiliki lebih dari satu baris pada masing-masing tabel profil.
3. Profil pengguna boleh belum lengkap setelah registrasi.
4. Nama lengkap pengguna wajib dilengkapi sebelum pendaftaran event.
5. Profil bisnis wajib dilengkapi sebelum pengajuan Partner.
6. Partner tidak dapat mengubah informasi profil bisnisnya secara langsung setelah disetujui Admin.
7. Admin memiliki kewenangan untuk mengubah informasi profil bisnis Partner.
8. Penghapusan akun belum termasuk cakupan fitur MVP.
9. Informasi profil pribadi dan profil bisnis dipisahkan dari tabel `users` agar data autentikasi dan data profil memiliki tanggung jawab masing-masing.

## 7. Ketergantungan Modul

Modul User Profile & Partner Profile memiliki ketergantungan dan hubungan dengan modul lain:

- **Authentication & Account Management:** Menyediakan identitas akun melalui tabel `users` dan menentukan jenis akun serta role.
- **Event Management:** Informasi profil Partner digunakan sebagai identitas pemilik atau penyelenggara event.
- **Event Registration & Participation:** Kelengkapan User Profile menjadi prasyarat pendaftaran event.
- **Reward Management:** Informasi profil Partner digunakan sebagai identitas pemilik reward.

## 8. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
