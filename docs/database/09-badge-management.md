# Badge Management

## 1. Gambaran Umum

Modul Badge Management bertanggung jawab mengelola badge sebagai bentuk apresiasi terhadap pencapaian dan kontribusi pengguna di Terranova.

Badge diberikan berdasarkan kriteria tertentu yang ditetapkan Admin.

Modul ini memiliki empat tabel:

1. `badge_categories`
2. `badges`
3. `badge_criteria`
4. `user_badges`

## 2. Prinsip Pengelolaan Badge

### 2.1 Kategori Badge

Badge dikelompokkan berdasarkan kategori.

Kategori digunakan untuk mengorganisasi badge agar lebih mudah ditampilkan dan dikelola.

Kategori badge dikelola oleh Admin.

### 2.2 Badge

Setiap badge memiliki nama, deskripsi, gambar, kategori, dan kriteria pencapaian.

Badge hanya dapat diberikan satu kali kepada pengguna.

### 2.3 Logika Kriteria

Setiap badge menggunakan salah satu logika:

- `AND`: seluruh kriteria harus terpenuhi.
- `OR`: minimal satu kriteria harus terpenuhi.

Logika berlaku untuk seluruh kriteria yang dimiliki badge tersebut.

### 2.4 Jenis Kriteria

Terranova menggunakan tiga jenis kriteria:

| Jenis                          | Keterangan                                         |
| ------------------------------ | -------------------------------------------------- |
| `completed_events`             | Jumlah event yang berhasil diselesaikan pengguna.  |
| `total_earned_points`          | Total poin yang diperoleh dari transaksi Earn.     |
| `completed_events_in_category` | Jumlah event selesai pada kategori event tertentu. |

Ketentuan:

- Threshold harus lebih besar dari nol.
- Kriteria kategori event wajib memiliki `event_category_id`.
- Kriteria selain kategori event tidak boleh memiliki `event_category_id`.

### 2.5 Pemberian Badge

Evaluasi badge dilakukan ketika:

- Registrasi event berubah menjadi Completed.
- Transaksi Earn berhasil dicatat.

Jika pengguna memenuhi seluruh atau salah satu kriteria sesuai logika badge, sistem memberikan badge.

Badge yang telah diberikan tidak dicabut.

### 2.6 Perubahan Konfigurasi

- Admin dapat mengubah konfigurasi badge.
- Badge dapat diaktifkan atau dinonaktifkan.
- Badge tidak aktif tidak dapat diperoleh melalui evaluasi baru.
- Badge yang sudah diperoleh pengguna tetap tersimpan.
- Perubahan kriteria berlaku pada evaluasi berikutnya.
- Tidak dilakukan evaluasi massal setelah konfigurasi berubah.

### 2.7 Progress Badge

Modul ini tidak menyimpan progres parsial badge.

Progres dapat dihitung dari data registrasi, transaksi Earn, dan kategori event.

Dengan demikian, tidak diperlukan tabel tambahan untuk menyimpan progress badge.

## 3. Alur Sistem

### 3.1 Pengelolaan Badge

1. Admin membuat kategori badge.
2. Admin membuat badge.
3. Admin menentukan logika kriteria.
4. Admin menambahkan satu atau beberapa kriteria.
5. Admin mengaktifkan badge setelah kriteria lengkap.

Badge aktif harus memiliki minimal satu kriteria.

### 3.2 Evaluasi Badge

1. Pengguna menyelesaikan event atau memperoleh Earn.
2. Sistem mengambil badge aktif.
3. Sistem memeriksa kriteria setiap badge.
4. Sistem menerapkan logika AND atau OR.
5. Jika memenuhi, sistem menyimpan pemberian badge.
6. Sistem memastikan pengguna belum memiliki badge tersebut.

## 4. Daftar Tabel

| No. | Nama Tabel         | Fungsi                                   |
| --- | ------------------ | ---------------------------------------- |
| 1   | `badge_categories` | Menyimpan kategori badge.                |
| 2   | `badges`           | Menyimpan informasi badge.               |
| 3   | `badge_criteria`   | Menyimpan kriteria pencapaian badge.     |
| 4   | `user_badges`      | Menyimpan badge yang diperoleh pengguna. |

## 5. Struktur Tabel

### 5.1 Tabel `badge_categories`

**Fungsi:** Menyimpan kategori badge.

```text
badge_categories
----------------
id              BIGINT UNSIGNED     PK
name            VARCHAR(100)        NOT NULL, UNIQUE
description     VARCHAR(255)        NULL
is_active       BOOLEAN             NOT NULL DEFAULT TRUE
created_at      TIMESTAMP           NOT NULL
updated_at      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Unique Constraint:**

- `name`

### 5.2 Tabel `badges`

**Fungsi:** Menyimpan informasi badge.

```text
badges
------
id              BIGINT UNSIGNED     PK
category_id     BIGINT UNSIGNED     NOT NULL, FK
name            VARCHAR(150)        NOT NULL
description     TEXT                NOT NULL
image           VARCHAR(255)        NOT NULL
criteria_logic  VARCHAR(10)         NOT NULL DEFAULT 'AND'
is_active       BOOLEAN             NOT NULL DEFAULT TRUE
created_at      TIMESTAMP           NOT NULL
updated_at      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `category_id` → `badge_categories.id`

**Ketentuan:**

- Badge harus memiliki kategori.
- Badge harus memiliki nama, deskripsi, dan gambar.
- `criteria_logic` hanya boleh AND atau OR.
- Badge aktif harus memiliki minimal satu kriteria.
- Badge dalam kategori tidak aktif tetap dapat dipertahankan.

### 5.3 Tabel `badge_criteria`

**Fungsi:** Menyimpan kriteria yang harus dipenuhi untuk memperoleh badge.

```text
badge_criteria
--------------
id                  BIGINT UNSIGNED     PK
badge_id            BIGINT UNSIGNED     NOT NULL, FK
criteria_type       VARCHAR(50)         NOT NULL
threshold           BIGINT UNSIGNED     NOT NULL
event_category_id   BIGINT UNSIGNED     NULL, FK
event_category_key  BIGINT UNSIGNED     GENERATED, NOT NULL
created_at          TIMESTAMP           NOT NULL
updated_at          TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `badge_id` → `badges.id`
- `event_category_id` → `event_categories.id`

**Unique Constraint:**

- `(badge_id, criteria_type, event_category_key)`

**Jenis kriteria:**

- `completed_events`
- `total_earned_points`
- `completed_events_in_category`

**Ketentuan atribut:**

| Atribut              | Keterangan                                        |
| -------------------- | ------------------------------------------------- |
| `id`                 | Identitas kriteria.                               |
| `badge_id`           | Badge yang menggunakan kriteria.                  |
| `criteria_type`      | Jenis kriteria.                                   |
| `threshold`          | Nilai minimum pencapaian.                         |
| `event_category_id`  | Kategori event untuk kriteria kategori.           |
| `event_category_key` | Kolom generated untuk membantu unique constraint. |
| `created_at`         | Waktu pembuatan.                                  |
| `updated_at`         | Waktu pembaruan.                                  |

**Aturan `event_category_id`:**

- `completed_events`: NULL.
- `total_earned_points`: NULL.
- `completed_events_in_category`: wajib diisi.

`event_category_key` bernilai 0 ketika `event_category_id` NULL, dan bernilai sama dengan `event_category_id` ketika tersedia.

ID kategori event harus menggunakan nilai positif sehingga 0 dapat digunakan sebagai sentinel.

### 5.4 Tabel `user_badges`

**Fungsi:** Menyimpan badge yang berhasil diperoleh pengguna.

```text
user_badges
-----------
id          BIGINT UNSIGNED     PK
user_id     BIGINT UNSIGNED     NOT NULL, FK
badge_id    BIGINT UNSIGNED     NOT NULL, FK
awarded_at  TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `user_id` → `users.id`
- `badge_id` → `badges.id`

**Unique Constraint:**

- `(user_id, badge_id)`

**Ketentuan:**

- Pengguna tidak dapat memperoleh badge yang sama lebih dari satu kali.
- Badge yang sudah diperoleh tidak dihapus ketika konfigurasi berubah.
- Waktu pemberian badge dicatat melalui `awarded_at`.

## 6. Relasi Antar Tabel

| Tabel Asal         | Tabel Tujuan     | Relasi      | Keterangan                                                 |
| ------------------ | ---------------- | ----------- | ---------------------------------------------------------- |
| `badge_categories` | `badges`         | One-to-Many | Satu kategori memiliki banyak badge.                       |
| `badges`           | `badge_criteria` | One-to-Many | Satu badge memiliki satu atau beberapa kriteria.           |
| `users`            | `user_badges`    | One-to-Many | Satu pengguna dapat memperoleh banyak badge.               |
| `badges`           | `user_badges`    | One-to-Many | Satu badge dapat dimiliki banyak pengguna.                 |
| `event_categories` | `badge_criteria` | One-to-Many | Satu kategori event dapat digunakan dalam banyak kriteria. |

## 7. Constraint dan Aturan Bisnis

### 7.1 Constraint Badge

- Badge wajib memiliki kategori.
- Badge wajib memiliki nama, deskripsi, dan gambar.
- Logika kriteria hanya AND atau OR.
- Badge aktif wajib memiliki minimal satu kriteria.

### 7.2 Constraint Kriteria

- Setiap kriteria harus memiliki badge.
- Threshold harus lebih besar dari nol.
- Jenis kriteria harus termasuk tiga jenis yang ditentukan.
- Kriteria kategori wajib memiliki kategori event.
- Kriteria selain kategori event harus memiliki kategori event NULL.
- Kombinasi badge, jenis kriteria, dan kategori tidak boleh duplikat.

### 7.3 Constraint Pemberian Badge

- Satu badge hanya dapat diberikan satu kali kepada pengguna.
- Badge hanya diberikan jika kriteria terpenuhi.
- Badge yang sudah diperoleh tidak dicabut.

### 7.4 Perhitungan Kriteria

**Completed Events**

Menghitung jumlah registrasi pengguna dengan status Completed.

**Total Earned Points**

Menghitung total amount transaksi Earn pengguna.

**Completed Events in Category**

Menghitung jumlah registrasi Completed pada event yang memiliki kategori yang ditentukan.

Jika satu event memiliki beberapa kategori, event tersebut dapat dihitung untuk masing-masing kategori yang sesuai.

### 7.5 Kategori Tidak Aktif

- Kategori event tidak aktif tidak dapat dipilih untuk kriteria baru atau perubahan kriteria.
- Kriteria lama tetap dapat menggunakan kategori yang tidak aktif.
- Event historis tetap dapat dihitung berdasarkan relasi kategorinya.

### 7.6 Kategori Badge Tidak Aktif

- Kategori badge tidak aktif tidak dapat digunakan untuk badge baru atau pemindahan badge.
- Badge yang sudah berada dalam kategori tersebut tetap dipertahankan.
- Badge yang sudah diperoleh pengguna tidak terpengaruh.

## 8. Indeks dan Constraint Tambahan

| Tabel              | Kolom               | Tujuan                                                     |
| ------------------ | ------------------- | ---------------------------------------------------------- |
| `badge_categories` | `name`              | Menjamin nama kategori unik.                               |
| `badges`           | `category_id`       | Mempercepat pencarian badge berdasarkan kategori.          |
| `badges`           | `is_active`         | Mempercepat pencarian badge aktif.                         |
| `badge_criteria`   | `badge_id`          | Mempercepat pencarian kriteria badge.                      |
| `badge_criteria`   | `event_category_id` | Mempercepat pencarian kriteria berdasarkan kategori event. |
| `user_badges`      | `user_id, badge_id` | Mencegah pemberian badge ganda.                            |
| `user_badges`      | `badge_id`          | Mempercepat pencarian pengguna berdasarkan badge.          |

## 9. Ketentuan Integritas dan Transaksi

- Badge aktif harus memiliki minimal satu kriteria.
- Evaluasi dilakukan setelah event Completed atau Earn berhasil.
- Sistem hanya mengevaluasi badge aktif.
- Sistem memeriksa logika AND atau OR sesuai konfigurasi.
- Pemberian badge dilakukan dengan memastikan tidak ada duplikasi.
- Unique constraint `(user_id, badge_id)` menjadi perlindungan terhadap pemberian badge ganda.
- Perubahan konfigurasi badge tidak menghapus badge yang sudah diperoleh.
- Evaluasi dan penyimpanan badge harus aman terhadap pemrosesan bersamaan.

## 10. Prinsip Normalisasi dan Integritas Data

Modul Badge Management memisahkan kategori badge, informasi badge, kriteria badge, dan pencapaian pengguna.

`badge_categories` menyimpan kategori.

`badges` menyimpan informasi badge.

`badge_criteria` menyimpan aturan pencapaian.

`user_badges` menyimpan badge yang telah diperoleh pengguna.

Pemisahan ini menghindari penyimpanan banyak kriteria dalam satu kolom dan memungkinkan satu badge memiliki beberapa kriteria.

Tidak diperlukan tabel progress badge karena progres dapat dihitung dari data registrasi dan transaksi poin.

## 11. Ketergantungan Modul

Modul Badge Management bergantung pada:

- **Event Management:** Menyediakan kategori event.
- **Event Registration & Participation:** Menyediakan status penyelesaian event.
- **Points Management:** Menyediakan transaksi Earn.
- **Authentication & Account Management:** Menyediakan identitas pengguna.

## 12. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
