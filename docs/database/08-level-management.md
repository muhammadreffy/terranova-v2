# Level Management

## 1. Gambaran Umum

Modul Level Management bertanggung jawab mengelola tingkatan pengguna berdasarkan total poin yang pernah diperoleh melalui aktivitas lingkungan.

Level merupakan bentuk apresiasi atas kontribusi pengguna di Terranova.

Perhitungan level menggunakan lifetime earned points, yaitu akumulasi seluruh transaksi Earn.

Modul ini memiliki dua tabel:

1. `levels`
2. `user_level_histories`

## 2. Prinsip Pengelolaan Level

### 2.1 Sistem Level

- Level dikelola oleh Admin.
- Setiap level memiliki nama, deskripsi, gambar, dan batas minimum poin.
- Level pengguna ditentukan berdasarkan total Earn.
- Level bersifat permanen.
- Pengguna tidak mengalami penurunan level.

### 2.2 Perhitungan Poin

Perhitungan level hanya menggunakan transaksi dengan jenis `Earn` pada `points_transactions`.

Rumus:

`Lifetime Earned Points = SUM(amount) WHERE type = 'Earn'`

Transaksi Redeem, Refund, dan Adjustment tidak memengaruhi perhitungan level.

### 2.3 Level Awal

- Level 1 merupakan level awal seluruh pengguna.
- Level 1 wajib tersedia.
- Level 1 harus aktif.
- Minimum poin Level 1 adalah 0.
- Level 1 tidak boleh dinonaktifkan atau dihapus.
- Pengguna mendapatkan Level 1 ketika akun dibuat.

### 2.4 Pencapaian Level

Ketika pengguna mendapatkan Earn, sistem mengevaluasi total lifetime earned points.

Jika pengguna memenuhi threshold level yang lebih tinggi, level pengguna diperbarui.

Jika pengguna melewati beberapa level sekaligus, sistem langsung menetapkan level tertinggi yang memenuhi syarat dan mencatat seluruh level aktif yang dilewati dalam histori.

### 2.5 Perubahan Konfigurasi Level

- Threshold level dikelola Admin.
- Level dapat diaktifkan atau dinonaktifkan.
- Level yang dinonaktifkan tidak dapat diperoleh oleh pengguna baru melalui proses level-up.
- Pengguna yang telah memiliki level tersebut tetap mempertahankannya.
- Pengguna dapat melewati level yang dinonaktifkan.
- Level yang diaktifkan kembali dapat diperoleh pada evaluasi Earn berikutnya.
- Perubahan threshold tidak langsung memicu evaluasi massal.
- Kenaikan threshold tidak menyebabkan pengguna turun level.
- Penurunan threshold baru dievaluasi ketika pengguna memperoleh Earn berikutnya.

## 3. Alur Sistem

### 3.1 Pembuatan Pengguna

1. Pengguna melakukan registrasi.
2. Sistem menetapkan Level 1.
3. Sistem menyimpan `level_id` pada tabel users.
4. Sistem membuat histori awal Level 1 dengan sumber transaksi NULL.

### 3.2 Evaluasi Level

1. Pengguna memperoleh Earn.
2. Sistem menghitung lifetime earned points.
3. Sistem mengambil konfigurasi level aktif.
4. Sistem menentukan level tertinggi yang memenuhi threshold.
5. Sistem membandingkan level baru dengan level pengguna saat ini.
6. Jika level baru lebih tinggi, sistem memperbarui `users.level_id`.
7. Sistem mencatat histori seluruh level aktif yang dilewati.

Seluruh perubahan dilakukan secara atomik bersama proses Earn.

## 4. Daftar Tabel

| No. | Nama Tabel             | Fungsi                                       |
| --- | ---------------------- | -------------------------------------------- |
| 1   | `levels`               | Menyimpan konfigurasi level.                 |
| 2   | `user_level_histories` | Menyimpan histori pencapaian level pengguna. |

## 5. Struktur Tabel

### 5.1 Tabel `levels`

**Fungsi:** Menyimpan konfigurasi level yang tersedia di Terranova.

```text
levels
------
id                       BIGINT UNSIGNED     PK
name                     VARCHAR(100)        NOT NULL, UNIQUE
description              VARCHAR(255)        NULL
image                    VARCHAR(255)        NOT NULL
min_total_points         BIGINT UNSIGNED     NOT NULL
is_active                BOOLEAN             NOT NULL DEFAULT TRUE
active_min_total_points   BIGINT UNSIGNED     GENERATED, NULL, UNIQUE
created_at               TIMESTAMP           NOT NULL
updated_at               TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Unique Constraint:**

- `name`
- `active_min_total_points`

**Penjelasan atribut:**

| Atribut                   | Keterangan                                                             |
| ------------------------- | ---------------------------------------------------------------------- |
| `id`                      | Identitas unik level.                                                  |
| `name`                    | Nama level.                                                            |
| `description`             | Deskripsi level.                                                       |
| `image`                   | Gambar level.                                                          |
| `min_total_points`        | Minimum lifetime earned points untuk memperoleh level.                 |
| `is_active`               | Menentukan apakah level dapat diperoleh.                               |
| `active_min_total_points` | Kolom generated untuk memastikan threshold level aktif tidak duplikat. |
| `created_at`              | Waktu pembuatan.                                                       |
| `updated_at`              | Waktu pembaruan.                                                       |

**Ketentuan:**

- Nama level harus unik.
- Threshold poin tidak boleh negatif.
- Threshold poin mengikuti batas operasional signed BIGINT.
- Level aktif tidak boleh memiliki threshold yang sama.
- `active_min_total_points` bernilai sama dengan `min_total_points` ketika aktif.
- `active_min_total_points` bernilai NULL ketika tidak aktif.
- Level 1 wajib memiliki threshold 0.
- Level 1 wajib aktif dan tidak dapat dinonaktifkan.

### 5.2 Tabel `user_level_histories`

**Fungsi:** Menyimpan histori pencapaian level pengguna.

```text
user_level_histories
--------------------
id                          BIGINT UNSIGNED     PK
user_id                     BIGINT UNSIGNED     NOT NULL, FK
level_id                    BIGINT UNSIGNED     NOT NULL, FK
source_points_transaction_id BIGINT UNSIGNED    NULL, FK
achieved_at                 TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `user_id` → `users.id`
- `level_id` → `levels.id`
- `source_points_transaction_id` → `points_transactions.id`

**Unique Constraint:**

- `(user_id, level_id)`

**Penjelasan atribut:**

| Atribut                        | Keterangan                                        |
| ------------------------------ | ------------------------------------------------- |
| `id`                           | Identitas unik histori.                           |
| `user_id`                      | Pengguna yang mencapai level.                     |
| `level_id`                     | Level yang dicapai.                               |
| `source_points_transaction_id` | Transaksi Earn yang menyebabkan pencapaian level. |
| `achieved_at`                  | Waktu pencapaian level.                           |

**Ketentuan:**

- Setiap pengguna mendapatkan histori awal Level 1.
- Histori awal Level 1 memiliki `source_points_transaction_id` NULL.
- Pencapaian level berikutnya wajib memiliki sumber transaksi Earn.
- Satu pengguna hanya boleh memiliki satu histori untuk setiap level.
- Satu transaksi Earn dapat menjadi sumber beberapa histori level jika pengguna melewati beberapa level sekaligus.
- Sumber transaksi harus berasal dari pengguna yang sama.

## 6. Relasi Antar Tabel

| Tabel Asal            | Tabel Tujuan           | Relasi      | Keterangan                                        |
| --------------------- | ---------------------- | ----------- | ------------------------------------------------- |
| `levels`              | `users`                | One-to-Many | Satu level dapat dimiliki banyak pengguna.        |
| `users`               | `user_level_histories` | One-to-Many | Satu pengguna memiliki banyak histori level.      |
| `levels`              | `user_level_histories` | One-to-Many | Satu level dapat dicapai banyak pengguna.         |
| `points_transactions` | `user_level_histories` | One-to-Many | Satu Earn dapat memicu beberapa pencapaian level. |

## 7. Constraint dan Aturan Bisnis

### 7.1 Constraint Level

- Nama level wajib unik.
- Threshold level wajib diisi.
- Threshold tidak boleh negatif.
- Threshold level aktif harus unik.
- Level 1 wajib tersedia, aktif, dan memiliki threshold 0.
- Level 1 tidak boleh dihapus atau dinonaktifkan.

### 7.2 Constraint Histori

- Setiap histori harus memiliki pengguna dan level.
- Satu pengguna hanya dapat memiliki satu histori untuk satu level.
- Histori awal Level 1 tidak memiliki sumber transaksi.
- Histori level berikutnya harus berasal dari transaksi Earn.
- Sumber transaksi harus berasal dari pengguna yang sama.

### 7.3 Aturan Evaluasi

- Evaluasi dilakukan ketika transaksi Earn berhasil dicatat.
- Hanya level aktif yang dipertimbangkan untuk pencapaian baru.
- Sistem memilih level tertinggi yang memenuhi threshold.
- Level pengguna tidak boleh turun.
- Seluruh level aktif yang dilewati tetap dicatat dalam histori.
- Perubahan konfigurasi tidak memicu evaluasi massal.

## 8. Indeks dan Constraint Tambahan

| Tabel                  | Kolom                          | Tujuan                                            |
| ---------------------- | ------------------------------ | ------------------------------------------------- |
| `levels`               | `name`                         | Menjamin nama level unik.                         |
| `levels`               | `active_min_total_points`      | Menjamin threshold level aktif unik.              |
| `user_level_histories` | `user_id, level_id`            | Mencegah histori level ganda.                     |
| `user_level_histories` | `source_points_transaction_id` | Mempercepat pencarian sumber pencapaian.          |
| `user_level_histories` | `level_id`                     | Mempercepat pencarian pengguna berdasarkan level. |

## 9. Ketentuan Integritas dan Transaksi

- Penetapan level awal dilakukan ketika pengguna dibuat.
- Evaluasi level dilakukan setelah Earn berhasil.
- Pembaruan `users.level_id` dan pencatatan histori harus atomik.
- Sumber histori harus sesuai dengan transaksi Earn.
- Sistem harus memeriksa kepemilikan transaksi Earn.
- Pengguna tidak dapat kehilangan level yang sudah diperoleh.
- Tidak diperlukan proses evaluasi massal ketika konfigurasi level berubah.

## 10. Prinsip Normalisasi dan Integritas Data

Tabel `levels` menyimpan konfigurasi level.

Tabel `users` menyimpan level terkini pengguna melalui `level_id`.

Tabel `user_level_histories` menyimpan histori pencapaian level.

Pemisahan ini menghindari duplikasi konfigurasi level pada setiap pengguna sekaligus mempertahankan histori pencapaian.

## 11. Ketergantungan Modul

Modul Level Management bergantung pada:

- **Authentication & Account Management:** Menyimpan level terkini pengguna.
- **Points Management:** Menyediakan transaksi Earn untuk menghitung lifetime earned points.

## 12. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
