# Event Management

## 1. Gambaran Umum

Modul Event Management bertanggung jawab mengelola seluruh kegiatan lingkungan yang tersedia di platform Terranova.

Event merupakan aktivitas utama yang dapat diikuti pengguna, seperti:

- Penanaman pohon.
- Pembersihan lingkungan.
- Pengelolaan sampah.
- Daur ulang.
- Konservasi lingkungan.
- Kegiatan sosial dan lingkungan lainnya.

Event dapat dibuat oleh Admin maupun Partner yang telah disetujui.

Event yang dibuat Partner harus melalui proses pemeriksaan dan persetujuan Admin sebelum dipublikasikan.

Modul ini memiliki empat tabel:

1. `events`
2. `event_categories`
3. `event_category`
4. `event_reviews`

## 2. Prinsip Pengelolaan Event

### 2.1 Pembuat Event

Event dapat dibuat oleh:

- Admin: membuat dan mengelola event resmi Terranova.
- Partner: membuat dan mengelola event milik bisnisnya sendiri.

Ketentuan:

- Partner hanya dapat mengelola event yang dibuat oleh akunnya sendiri.
- Admin dapat mengelola seluruh event.
- Event yang dibuat Admin dapat langsung dipublikasikan.
- Event yang dibuat Partner harus melalui persetujuan Admin.

### 2.2 Informasi Event

Setiap event memiliki informasi:

- Judul event.
- Deskripsi.
- Gambar utama.
- Alamat lokasi.
- Desa atau kelurahan.
- Kecamatan.
- Kota atau kabupaten.
- Provinsi.
- Kode pos.
- Kuota peserta.
- Poin yang diberikan.
- Jadwal mulai dan selesai.
- Batas akhir pendaftaran.
- Batas akhir pengumpulan bukti.
- Zona waktu lokasi event.
- Status event.

Event pada MVP merupakan kegiatan offline sehingga alamat fisik wajib tersedia.

Setiap event hanya menggunakan satu gambar utama.

### 2.3 Lokasi Event

Lokasi event disimpan menggunakan atribut alamat yang terpisah:

- `address`
- `village`
- `district`
- `city`
- `province`
- `postal_code`

Pemisahan ini memudahkan pencarian dan pengelompokan event berdasarkan wilayah.

Terranova hanya beroperasi di Indonesia.

### 2.4 Zona Waktu Event

Seluruh waktu event disimpan dalam UTC.

Setiap event memiliki atribut `timezone` untuk menyimpan zona waktu lokasi event menggunakan format IANA Time Zone.

Zona waktu yang didukung pada MVP:

| Wilayah | Time Zone       |
| ------- | --------------- |
| WIB     | `Asia/Jakarta`  |
| WITA    | `Asia/Makassar` |
| WIT     | `Asia/Jayapura` |

Ketentuan:

- Pengguna memasukkan jadwal berdasarkan waktu lokal lokasi event.
- Aplikasi mengonversi waktu lokal menjadi UTC sebelum menyimpannya.
- Aplikasi mengonversi UTC menjadi waktu lokal event ketika menampilkan jadwal.
- `timezone` menyimpan zona waktu lokasi event, bukan zona waktu perangkat pengguna.
- Seluruh koneksi database menggunakan konfigurasi zona waktu UTC.
- Seluruh perbandingan batas waktu menggunakan nilai waktu yang sudah disimpan dalam UTC.

### 2.5 Kuota Event

Event memiliki atribut `quota`.

Ketentuan:

- `quota` bernilai NULL berarti kuota tidak terbatas.
- Jika memiliki nilai, kuota merupakan jumlah maksimal peserta aktif.
- Jumlah peserta dihitung berdasarkan registrasi dengan status `Registered`.
- Registrasi yang dibatalkan tidak lagi menggunakan kuota.
- Registrasi yang dibatalkan oleh sistem akibat pembatalan event juga tidak menggunakan kuota.

Jumlah peserta tidak disimpan sebagai atribut terpisah karena dapat dihitung dari tabel `event_registrations`.

### 2.6 Poin Event

Setiap event memiliki nilai poin yang akan diberikan kepada peserta ketika berhasil menyelesaikan kegiatan dan bukti partisipasinya disetujui.

Ketentuan:

- Poin ditentukan ketika event dibuat.
- Poin dapat ditentukan oleh Admin atau Partner sesuai kewenangannya.
- Poin tidak dapat diubah setelah terdapat registrasi pertama.
- Poin hanya diberikan setelah bukti partisipasi disetujui.
- Satu registrasi hanya dapat menghasilkan satu transaksi Earn.

Nilai poin menggunakan `BIGINT UNSIGNED` dengan batas operasional maksimal yang sama dengan Modul Points Management, yaitu 9,223,372,036,854,775,807.

### 2.7 Jadwal Event

Setiap event memiliki empat informasi waktu utama:

- `start_at`: waktu mulai event.
- `end_at`: waktu selesai event.
- `registration_deadline`: batas akhir pendaftaran.
- `proof_submission_deadline`: batas akhir pengumpulan bukti partisipasi.

Ketentuan:

- `end_at` harus lebih besar daripada `start_at`.
- `registration_deadline` harus lebih kecil atau sama dengan `start_at`.
- `proof_submission_deadline` harus lebih besar atau sama dengan `start_at`.
- Seluruh nilai waktu disimpan dalam UTC.

### 2.8 Status Event

Event memiliki tujuh status:

| Status      | Keterangan                                        |
| ----------- | ------------------------------------------------- |
| `Draft`     | Event masih dalam tahap penyusunan.               |
| `Pending`   | Event menunggu pemeriksaan Admin.                 |
| `Rejected`  | Event ditolak oleh Admin.                         |
| `Published` | Event telah dipublikasikan dan dapat didaftarkan. |
| `Completed` | Waktu pelaksanaan event telah selesai.            |
| `Cancelled` | Event dibatalkan.                                 |
| `Archived`  | Event tidak lagi ditampilkan sebagai event aktif. |

### 2.9 Publikasi Event

Ketentuan publikasi:

**Event Admin:**

- Admin membuat event.
- Event dapat langsung berstatus `Published`.

**Event Partner:**

- Partner membuat event dengan status `Pending`.
- Admin melakukan pemeriksaan.
- Jika disetujui, status menjadi `Published`.
- Jika ditolak, status menjadi `Rejected`.

Setiap keputusan pemeriksaan disimpan pada tabel `event_reviews`.

### 2.10 Perubahan Informasi Event

Informasi event dan kategori event dikunci setelah terdapat registrasi pertama.

Informasi yang dikunci meliputi:

- Judul.
- Deskripsi.
- Gambar.
- Lokasi.
- Kuota.
- Poin.
- Jadwal.
- Kategori event.

Ketentuan ini bertujuan menjaga konsistensi informasi yang telah digunakan peserta ketika melakukan pendaftaran.

### 2.11 Penyelesaian Event

Event berubah menjadi `Completed` setelah waktu `end_at` tercapai dan proses penyelesaian event dijalankan oleh sistem.

Status `Completed` pada event tidak berarti seluruh peserta sudah menyelesaikan kewajiban partisipasinya.

Sebagai contoh:

- Event sudah `Completed`.
- Peserta A masih `Registered` karena bukti belum diperiksa.
- Peserta B sudah `Completed` karena bukti disetujui.
- Peserta C sudah `Failed` karena bukti ditolak sesuai ketentuan.

Dengan demikian, status event dan status registrasi peserta merupakan dua hal yang berbeda.

### 2.12 Pembatalan Event

Admin dapat membatalkan event.

Ketentuan:

- Admin dapat membatalkan event yang masih berstatus `Published`.
- Sistem menyimpan identitas Admin yang membatalkan.
- Sistem menyimpan waktu pembatalan.
- Sistem menyimpan alasan pembatalan.
- Seluruh registrasi aktif berubah menjadi `Cancelled` dengan sumber pembatalan `System`.
- Submission yang masih `Pending` berubah menjadi `Cancelled`.
- Submission yang sudah `Approved` atau `Rejected` tetap dipertahankan.
- Tidak ada poin Earn yang diberikan untuk registrasi yang dibatalkan akibat pembatalan event.
- Histori registrasi dan submission tetap dipertahankan.

### 2.13 Pengarsipan Event

Ketentuan pengarsipan:

- Event Draft dapat diarsipkan oleh pembuatnya apabila belum memiliki registrasi.
- Event Rejected dapat diarsipkan oleh pembuatnya.
- Event Completed dapat diarsipkan oleh Admin.
- Event Cancelled dan Archived merupakan status terminal.
- Event yang sudah memiliki histori registrasi tidak dihapus secara fisik.

## 3. Alur Sistem

### 3.1 Pembuatan Event oleh Admin

1. Admin membuka fitur pembuatan event.
2. Admin memasukkan informasi event.
3. Admin menentukan lokasi event.
4. Admin menentukan zona waktu lokasi.
5. Admin menentukan jadwal event berdasarkan waktu lokal.
6. Aplikasi mengonversi jadwal ke UTC.
7. Admin menentukan kuota dan poin.
8. Admin memilih kategori event.
9. Sistem memvalidasi informasi.
10. Sistem menyimpan event.
11. Event dapat langsung dipublikasikan dengan status `Published`.

### 3.2 Pembuatan Event oleh Partner

1. Partner membuka fitur pembuatan event.
2. Partner memasukkan informasi event.
3. Partner menentukan lokasi dan zona waktu.
4. Partner menentukan jadwal event.
5. Partner menentukan kuota dan poin.
6. Partner memilih kategori event.
7. Sistem memvalidasi informasi.
8. Sistem menyimpan event dengan status `Pending`.
9. Admin memeriksa pengajuan.
10. Admin menyetujui atau menolak event.
11. Keputusan disimpan dalam `event_reviews`.
12. Status event diperbarui sesuai hasil pemeriksaan.

### 3.3 Pemeriksaan Event oleh Admin

1. Admin membuka daftar event Pending.
2. Admin memilih event.
3. Admin memeriksa informasi event.
4. Admin menentukan keputusan.
5. Jika disetujui, event berubah menjadi `Published`.
6. Jika ditolak, event berubah menjadi `Rejected`.
7. Sistem mencatat hasil pemeriksaan pada `event_reviews`.

Setiap pengajuan ulang setelah penolakan menghasilkan catatan pemeriksaan baru.

### 3.4 Penyelesaian Event

1. Waktu `end_at` tercapai.
2. Sistem menjalankan proses pemeriksaan event yang telah berakhir.
3. Event berstatus `Published` berubah menjadi `Completed`.
4. Peserta tetap mengikuti proses pengumpulan dan pemeriksaan bukti sesuai Modul Event Registration & Participation.
5. Status setiap registrasi diperbarui secara terpisah.

### 3.5 Pembatalan Event

1. Admin memilih event.
2. Admin memasukkan alasan pembatalan.
3. Sistem memeriksa status event.
4. Sistem mengubah status event menjadi `Cancelled`.
5. Sistem mencatat `cancelled_by`, `cancelled_at`, dan `cancellation_reason`.
6. Sistem mengubah seluruh registrasi aktif menjadi `Cancelled` dengan sumber `System`.
7. Submission Pending diubah menjadi `Cancelled`.
8. Histori tetap dipertahankan.

### 3.6 Pengarsipan Event

1. Pengguna yang memiliki kewenangan memilih event.
2. Sistem memeriksa status event.
3. Sistem memeriksa apakah pengarsipan diperbolehkan.
4. Jika memenuhi ketentuan, status menjadi `Archived`.
5. Data dan histori tetap tersimpan.

## 4. Daftar Tabel

| No. | Nama Tabel         | Fungsi                                             |
| --- | ------------------ | -------------------------------------------------- |
| 1   | `events`           | Menyimpan informasi utama event.                   |
| 2   | `event_categories` | Menyimpan kategori event.                          |
| 3   | `event_category`   | Menyimpan relasi event dengan kategori.            |
| 4   | `event_reviews`    | Menyimpan histori pemeriksaan dan keputusan event. |

## 5. Struktur Tabel

### 5.1 Tabel `events`

**Fungsi:** Menyimpan seluruh informasi event yang dibuat Admin atau Partner.

Struktur atribut:

```text
events
------
id                          BIGINT UNSIGNED     PK
created_by                  BIGINT UNSIGNED     NOT NULL, FK
title                       VARCHAR(150)        NOT NULL
description                 TEXT                NOT NULL
image                       VARCHAR(255)        NOT NULL
address                     VARCHAR(255)        NOT NULL
village                     VARCHAR(100)        NOT NULL
district                    VARCHAR(100)        NOT NULL
city                        VARCHAR(100)        NOT NULL
province                    VARCHAR(100)        NOT NULL
postal_code                 VARCHAR(10)         NULL
timezone                    VARCHAR(50)         NOT NULL
quota                       INT UNSIGNED        NULL
points                      BIGINT UNSIGNED     NOT NULL
start_at                    DATETIME            NOT NULL
end_at                      DATETIME            NOT NULL
registration_deadline       DATETIME            NOT NULL
proof_submission_deadline   DATETIME            NOT NULL
published_at                TIMESTAMP           NULL
status                      VARCHAR(20)         NOT NULL
cancelled_by                BIGINT UNSIGNED     NULL, FK
cancelled_at                TIMESTAMP           NULL
cancellation_reason         TEXT                NULL
created_at                  TIMESTAMP           NOT NULL
updated_at                  TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `created_by` → `users.id`
- `cancelled_by` → `users.id`

**Penjelasan atribut:**

| Atribut                     | Keterangan                                                |
| --------------------------- | --------------------------------------------------------- |
| `id`                        | Identitas unik event.                                     |
| `created_by`                | Pengguna yang membuat event.                              |
| `title`                     | Judul event.                                              |
| `description`               | Deskripsi kegiatan.                                       |
| `image`                     | Referensi gambar utama event.                             |
| `address`                   | Alamat lokasi event.                                      |
| `village`                   | Desa atau kelurahan lokasi event.                         |
| `district`                  | Kecamatan lokasi event.                                   |
| `city`                      | Kota atau kabupaten lokasi event.                         |
| `province`                  | Provinsi lokasi event.                                    |
| `postal_code`               | Kode pos lokasi event.                                    |
| `timezone`                  | Zona waktu lokal lokasi event menggunakan IANA Time Zone. |
| `quota`                     | Kuota maksimal peserta; NULL berarti tidak terbatas.      |
| `points`                    | Jumlah poin yang diberikan setelah partisipasi disetujui. |
| `start_at`                  | Waktu mulai event dalam UTC.                              |
| `end_at`                    | Waktu selesai event dalam UTC.                            |
| `registration_deadline`     | Batas pendaftaran dalam UTC.                              |
| `proof_submission_deadline` | Batas pengumpulan bukti dalam UTC.                        |
| `published_at`              | Waktu pertama kali event dipublikasikan.                  |
| `status`                    | Status event.                                             |
| `cancelled_by`              | Admin yang membatalkan event.                             |
| `cancelled_at`              | Waktu pembatalan event.                                   |
| `cancellation_reason`       | Alasan pembatalan event.                                  |
| `created_at`                | Waktu event dibuat.                                       |
| `updated_at`                | Waktu terakhir event diperbarui.                          |

**Ketentuan:**

- `created_by` wajib mengacu kepada pengguna yang terdaftar.
- Pengguna dengan role Partner hanya boleh membuat dan mengelola event miliknya.
- Admin dapat mengelola seluruh event.
- `timezone` wajib menggunakan zona waktu Indonesia yang valid.
- Seluruh nilai `DATETIME` disimpan dalam UTC.
- `quota` boleh NULL.
- `points` harus lebih besar dari nol.
- `points` tidak boleh melebihi batas operasional signed BIGINT.
- `end_at` harus lebih besar daripada `start_at`.
- `registration_deadline` harus lebih kecil atau sama dengan `start_at`.
- `proof_submission_deadline` harus lebih besar atau sama dengan `start_at`.
- `published_at` mencatat publikasi pertama dan tidak diubah ketika event dipublikasikan ulang.
- Jika event belum dibatalkan, `cancelled_by`, `cancelled_at`, dan `cancellation_reason` harus NULL.
- Jika event dibatalkan, ketiga atribut pembatalan wajib diisi.

### 5.2 Tabel `event_categories`

**Fungsi:** Menyimpan kategori kegiatan lingkungan.

Struktur atribut:

```text
event_categories
----------------
id          BIGINT UNSIGNED     PK
name        VARCHAR(100)        NOT NULL, UNIQUE
description VARCHAR(255)        NULL
is_active   BOOLEAN             NOT NULL DEFAULT TRUE
created_at  TIMESTAMP           NOT NULL
updated_at  TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Unique Constraint:**

- `name`

**Penjelasan atribut:**

| Atribut       | Keterangan                                  |
| ------------- | ------------------------------------------- |
| `id`          | Identitas unik kategori event.              |
| `name`        | Nama kategori event.                        |
| `description` | Deskripsi kategori.                         |
| `is_active`   | Menentukan apakah kategori dapat digunakan. |
| `created_at`  | Waktu kategori dibuat.                      |
| `updated_at`  | Waktu terakhir kategori diperbarui.         |

**Ketentuan:**

- Kategori hanya dikelola Admin.
- Nama kategori harus unik.
- Kategori dapat dinonaktifkan.
- Kategori tidak aktif tidak dapat dipilih untuk event baru atau perubahan kategori.
- Relasi kategori dengan event lama tetap dipertahankan.

### 5.3 Tabel `event_category`

**Fungsi:** Menyimpan hubungan antara event dan kategori event.

Satu event dapat memiliki beberapa kategori, dan satu kategori dapat digunakan oleh banyak event.

Struktur atribut:

```text
event_category
--------------
event_id    BIGINT UNSIGNED     PK, FK
category_id BIGINT UNSIGNED     PK, FK
```

**Composite Primary Key:**

- `(event_id, category_id)`

**Foreign Key:**

- `event_id` → `events.id`
- `category_id` → `event_categories.id`

**Ketentuan:**

- Satu kombinasi event dan kategori hanya boleh muncul satu kali.
- Satu event wajib memiliki minimal satu kategori.
- Kategori yang tidak aktif tidak dapat digunakan untuk event baru atau perubahan kategori.
- Relasi kategori yang sudah ada tidak otomatis dihapus ketika kategori dinonaktifkan.
- Kategori event dikunci setelah event memiliki registrasi pertama.

### 5.4 Tabel `event_reviews`

**Fungsi:** Menyimpan histori pemeriksaan event oleh Admin.

Setiap proses pemeriksaan atau pengajuan ulang menghasilkan catatan baru.

Struktur atribut:

```text
event_reviews
-------------
id              BIGINT UNSIGNED     PK
event_id        BIGINT UNSIGNED     NOT NULL, FK
reviewed_by     BIGINT UNSIGNED     NOT NULL, FK
status          VARCHAR(20)         NOT NULL
rejection_reason TEXT               NULL
created_at      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `event_id` → `events.id`
- `reviewed_by` → `users.id`

**Penjelasan atribut:**

| Atribut            | Keterangan                           |
| ------------------ | ------------------------------------ |
| `id`               | Identitas unik pemeriksaan.          |
| `event_id`         | Event yang diperiksa.                |
| `reviewed_by`      | Admin yang melakukan pemeriksaan.    |
| `status`           | Hasil pemeriksaan.                   |
| `rejection_reason` | Alasan penolakan jika event ditolak. |
| `created_at`       | Waktu pemeriksaan dilakukan.         |

**Ketentuan:**

- `reviewed_by` wajib mengacu kepada Admin.
- `status` hanya boleh `Approved` atau `Rejected`.
- `rejection_reason` wajib diisi jika status `Rejected`.
- `rejection_reason` harus NULL jika status `Approved`.
- Setiap pemeriksaan menghasilkan baris baru.
- Histori pemeriksaan tidak diperbarui atau dihapus untuk menggantikan keputusan sebelumnya.

## 6. Relasi Antar Tabel

| Tabel Asal         | Tabel Tujuan     | Relasi      | Keterangan                                            |
| ------------------ | ---------------- | ----------- | ----------------------------------------------------- |
| `users`            | `events`         | One-to-Many | Satu pengguna dapat membuat banyak event.             |
| `users`            | `events`         | One-to-Many | Satu Admin dapat membatalkan banyak event.            |
| `events`           | `event_category` | One-to-Many | Satu event dapat memiliki beberapa kategori.          |
| `event_categories` | `event_category` | One-to-Many | Satu kategori dapat digunakan banyak event.           |
| `events`           | `event_reviews`  | One-to-Many | Satu event dapat memiliki banyak histori pemeriksaan. |
| `users`            | `event_reviews`  | One-to-Many | Satu Admin dapat memeriksa banyak event.              |

## 7. Constraint dan Aturan Bisnis

### 7.1 Constraint Informasi Event

- Judul wajib diisi.
- Deskripsi wajib diisi.
- Gambar utama wajib diisi.
- Alamat fisik wajib diisi.
- Informasi wilayah wajib diisi.
- Zona waktu wajib menggunakan zona waktu Indonesia yang valid.
- Kuota boleh NULL.
- Poin wajib lebih besar dari nol.
- Poin harus mengikuti batas operasional signed BIGINT.

### 7.2 Constraint Jadwal Event

- `end_at` harus lebih besar daripada `start_at`.
- `registration_deadline` harus lebih kecil atau sama dengan `start_at`.
- `proof_submission_deadline` harus lebih besar atau sama dengan `start_at`.
- Seluruh waktu disimpan dalam UTC.
- Konversi waktu lokal dan UTC dilakukan oleh aplikasi.

### 7.3 Constraint Status Event

Status yang diperbolehkan:

- `Draft`
- `Pending`
- `Rejected`
- `Published`
- `Completed`
- `Cancelled`
- `Archived`

Transisi status yang diperbolehkan:

| Status Awal | Status Tujuan | Keterangan                                              |
| ----------- | ------------- | ------------------------------------------------------- |
| Draft       | Pending       | Partner mengajukan event untuk diperiksa.               |
| Draft       | Published     | Admin mempublikasikan event.                            |
| Draft       | Archived      | Event Draft diarsipkan oleh pembuatnya.                 |
| Pending     | Published     | Event disetujui Admin.                                  |
| Pending     | Rejected      | Event ditolak Admin.                                    |
| Rejected    | Pending       | Partner mengajukan ulang event.                         |
| Rejected    | Archived      | Event ditolak dan diarsipkan pembuatnya.                |
| Published   | Completed     | Waktu event selesai dan proses penyelesaian dijalankan. |
| Published   | Cancelled     | Event dibatalkan Admin.                                 |
| Completed   | Archived      | Event diarsipkan Admin.                                 |

Status `Cancelled` dan `Archived` merupakan status terminal.

### 7.4 Constraint Event Review

- Pemeriksaan hanya dilakukan Admin.
- Status pemeriksaan hanya `Approved` atau `Rejected`.
- Penolakan wajib memiliki alasan.
- Persetujuan tidak boleh memiliki alasan penolakan.
- Setiap pengajuan ulang membuat histori baru.

### 7.5 Constraint Kategori Event

- Nama kategori wajib unik.
- Kategori hanya dikelola Admin.
- Kategori tidak aktif tidak dapat digunakan pada event baru atau perubahan kategori.
- Relasi kategori lama tetap dipertahankan.
- Event wajib memiliki minimal satu kategori.

### 7.6 Aturan Kuota

- NULL berarti kuota tidak terbatas.
- Jumlah peserta dihitung dari registrasi aktif.
- Sistem harus mengunci proses pemeriksaan kuota agar tidak terjadi kelebihan peserta akibat pendaftaran bersamaan.
- Registrasi yang dibatalkan tidak dihitung sebagai peserta aktif.

### 7.7 Aturan Penguncian Informasi

Setelah terdapat registrasi pertama:

- Informasi utama event tidak dapat diubah.
- Poin tidak dapat diubah.
- Jadwal tidak dapat diubah.
- Kuota tidak dapat diubah.
- Kategori tidak dapat diubah.

### 7.8 Aturan Pembatalan Event

- Pembatalan dilakukan Admin.
- Alasan pembatalan wajib diisi.
- Seluruh registrasi aktif dibatalkan oleh sistem.
- Submission Pending dibatalkan.
- Submission Approved dan Rejected dipertahankan.
- Registrasi yang dibatalkan akibat pembatalan event tidak menghasilkan Earn.
- Histori tetap dipertahankan.

### 7.9 Aturan Penyelesaian Event

- Event menjadi Completed setelah `end_at` tercapai dan proses penyelesaian dijalankan.
- Penyelesaian event tidak otomatis menyelesaikan registrasi peserta.
- Registrasi peserta tetap mengikuti proses pemeriksaan bukti pada Modul Event Registration & Participation.
- Pemeriksaan bukti tetap diperbolehkan setelah event berstatus Completed.

## 8. Indeks dan Constraint Tambahan

Indeks yang diperlukan:

| Tabel              | Kolom                   | Tujuan                                               |
| ------------------ | ----------------------- | ---------------------------------------------------- |
| `events`           | `created_by`            | Mempercepat pencarian event milik pengguna.          |
| `events`           | `status`                | Mempercepat pencarian berdasarkan status event.      |
| `events`           | `start_at`              | Mendukung pencarian dan pengurutan jadwal event.     |
| `events`           | `registration_deadline` | Mendukung pemeriksaan batas pendaftaran.             |
| `events`           | `city, province`        | Mendukung pencarian event berdasarkan wilayah.       |
| `event_categories` | `is_active`             | Mempercepat pencarian kategori aktif.                |
| `event_category`   | `category_id`           | Mempercepat pencarian event berdasarkan kategori.    |
| `event_reviews`    | `event_id`              | Mempercepat pencarian histori pemeriksaan event.     |
| `event_reviews`    | `reviewed_by`           | Mempercepat pencarian pemeriksaan berdasarkan Admin. |

Unique constraint:

| Tabel              | Kolom                   | Tujuan                                       |
| ------------------ | ----------------------- | -------------------------------------------- |
| `event_categories` | `name`                  | Mencegah nama kategori duplikat.             |
| `event_category`   | `event_id, category_id` | Mencegah relasi event dan kategori duplikat. |

## 9. Ketentuan Integritas dan Transaksi

### 9.1 Pembuatan Event

Penyimpanan event harus memastikan:

- Pembuat event memiliki kewenangan.
- Seluruh informasi wajib tersedia.
- Zona waktu valid.
- Konversi jadwal ke UTC benar.
- Jadwal memenuhi seluruh aturan.
- Kategori yang digunakan aktif.
- Event memiliki minimal satu kategori.

Pembuatan event dan penyimpanan relasi kategorinya harus konsisten.

### 9.2 Pemeriksaan Event

Pemeriksaan event harus memastikan:

- Event berada pada status yang dapat diperiksa.
- Pemeriksa memiliki role Admin.
- Hasil pemeriksaan valid.
- Alasan penolakan tersedia jika diperlukan.
- Histori pemeriksaan tersimpan.
- Perubahan status event dan histori pemeriksaan dilakukan secara atomik.

### 9.3 Pembatalan Event

Pembatalan event harus memastikan:

- Event masih berstatus Published.
- Admin memiliki kewenangan.
- Alasan pembatalan tersedia.
- Status event berubah menjadi Cancelled.
- Registrasi aktif dibatalkan.
- Submission Pending dibatalkan.
- Tidak ada Earn yang diberikan untuk registrasi yang dibatalkan.

Operasi pembatalan harus mencegah proses persetujuan bukti berjalan bersamaan dan menghasilkan transaksi yang bertentangan.

### 9.4 Penyelesaian Event

Proses penyelesaian event harus memastikan:

- Event berstatus Published.
- Waktu `end_at` sudah tercapai.
- Event belum dibatalkan.
- Perubahan status tidak mengubah status registrasi peserta secara otomatis.

Proses harus aman dijalankan ulang tanpa membuat perubahan ganda yang tidak diperlukan.

## 10. Prinsip Normalisasi dan Integritas Data

Modul Event Management memisahkan informasi event, kategori, relasi kategori, dan histori pemeriksaan.

`events` menyimpan informasi utama event.

`event_categories` menyimpan daftar kategori.

`event_category` menyimpan hubungan many-to-many antara event dan kategori.

`event_reviews` menyimpan histori keputusan pemeriksaan.

Data jumlah peserta tidak disimpan dalam tabel event karena dapat dihitung berdasarkan registrasi aktif.

Data histori pemeriksaan dipisahkan agar setiap keputusan dapat dipertahankan.

Informasi zona waktu disimpan pada event agar jadwal dapat ditampilkan berdasarkan lokasi pelaksanaan tanpa mengandalkan zona waktu perangkat pengguna.

## 11. Ketergantungan Modul

Modul Event Management memiliki ketergantungan dengan:

- **Authentication & Account Management:** Menyediakan identitas pengguna, Admin, dan Partner.
- **User Profile & Partner Profile:** Menyediakan informasi bisnis Partner.
- **Event Registration & Participation:** Menggunakan informasi event untuk pendaftaran dan partisipasi pengguna.
- **Points Management:** Menggunakan nilai poin event untuk transaksi Earn setelah bukti partisipasi disetujui.
- **Badge Management:** Menyediakan kategori event dan informasi event untuk perhitungan kriteria badge.

## 12. Teknologi Database

| Komponen                  | Teknologi                  |
| ------------------------- | -------------------------- |
| DBMS                      | MySQL                      |
| Versi                     | MySQL 9.7                  |
| Storage Engine            | InnoDB                     |
| Character Set             | utf8mb4                    |
| Collation                 | utf8mb4_0900_ai_ci         |
| Model Database            | Relational Database        |
| Standar Penyimpanan Waktu | UTC                        |
| Zona Waktu Operasional    | Indonesia (WIB, WITA, WIT) |
