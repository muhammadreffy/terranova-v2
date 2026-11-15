# Reward Management

## 1. Gambaran Umum

Modul Reward Management bertanggung jawab mengelola hadiah yang dapat ditukarkan pengguna menggunakan poin yang diperoleh dari kegiatan lingkungan.

Reward dapat disediakan oleh:

- Terranova melalui Admin.
- Partner yang telah disetujui.

Reward merupakan bentuk apresiasi kepada pengguna atas kontribusinya dalam kegiatan lingkungan.

Modul ini memiliki lima tabel:

1. `reward_categories`
2. `rewards`
3. `reward_reviews`
4. `reward_price_histories`
5. `reward_stock_histories`

## 2. Prinsip Pengelolaan Reward

### 2.1 Pembuat Reward

Reward dapat dibuat oleh Admin maupun Partner.

Ketentuan:

- Admin mengelola reward resmi Terranova.
- Partner hanya mengelola reward milik bisnisnya sendiri.
- Reward yang dibuat Admin dapat langsung diaktifkan.
- Reward yang dibuat Partner harus melalui persetujuan Admin.
- Partner tidak memiliki akses ke saldo maupun histori transaksi poin pengguna.

### 2.2 Kategori Reward

Reward dikelompokkan berdasarkan kategori.

Kategori dikelola oleh Admin.

Ketentuan:

- Nama kategori harus unik.
- Kategori dapat diaktifkan atau dinonaktifkan.
- Kategori tidak aktif tidak dapat digunakan untuk reward baru atau perubahan kategori.
- Reward yang sudah menggunakan kategori tetap mempertahankan relasinya.

### 2.3 Jenis Reward

Pada MVP terdapat tiga jenis reward:

| Jenis                  | Keterangan                                |
| ---------------------- | ----------------------------------------- |
| `Physical`             | Hadiah berupa barang fisik.               |
| `Discount`             | Hadiah berupa potongan harga.             |
| `Free_Product_Service` | Hadiah berupa produk atau layanan gratis. |

### 2.4 Metode Pemenuhan Reward

Metode pemenuhan reward disimpan dalam atribut `fulfillment_method`.

Untuk reward Partner, metode pemenuhan wajib menggunakan:

`partner_location`

Pengguna mengambil atau menggunakan reward pada lokasi Partner.

Untuk reward resmi Terranova, Admin dapat menentukan metode pemenuhan yang sesuai.

Informasi tambahan mengenai cara pemenuhan disimpan dalam `fulfillment_instructions`.

### 2.5 Informasi Reward

Setiap reward memiliki informasi:

- Nama reward.
- Deskripsi.
- Gambar utama.
- Syarat dan ketentuan.
- Jenis reward.
- Metode pemenuhan.
- Instruksi pemenuhan.
- Harga dalam poin.
- Stok.
- Batas penukaran per pengguna.
- Batas jumlah unit per transaksi.
- Level minimum.
- Masa berlaku kode.
- Periode promosi.
- Status reward.

Provider reward ditentukan berdasarkan pengguna pada atribut `created_by` dan profil pengguna terkait.

Tidak diperlukan atribut provider terpisah.

### 2.6 Harga Reward

Harga reward disimpan dalam atribut `points_price`.

Ketentuan:

- Harga ditentukan oleh pembuat reward.
- Partner menentukan harga reward miliknya.
- Admin menentukan harga reward resmi Terranova.
- Harga harus lebih besar dari nol.
- Harga tidak boleh melebihi batas operasional signed BIGINT, yaitu 9,223,372,036,854,775,807.
- Perubahan harga dicatat pada `reward_price_histories`.

Harga reward yang berlaku ketika redemption dilakukan harus disimpan sebagai snapshot pada Modul Reward Redemption.

Dengan demikian, perubahan harga berikutnya tidak mengubah nilai transaksi redemption sebelumnya.

### 2.7 Stok Reward

Stok disimpan dalam atribut `stock_quantity`.

Ketentuan:

- NULL berarti stok tidak terbatas.
- Nilai 0 berarti stok habis.
- Nilai positif menunjukkan jumlah unit yang tersedia.
- Stok berkurang ketika redemption berhasil.
- Stok bertambah kembali ketika item redemption dibatalkan.
- Stok tidak bertambah ketika kode kedaluwarsa.
- Stok yang sudah dialokasikan untuk redemption tetap menjadi kewajiban pemenuhan meskipun stok tersedia menjadi nol.

Perubahan stok dicatat pada `reward_stock_histories`.

### 2.8 Batas Penukaran

Terdapat dua atribut untuk mengatur batas penukaran:

**A. `max_redemptions_per_user`**

Mengatur maksimal jumlah unit reward yang dapat ditukarkan satu pengguna.

Ketentuan:

- NULL berarti tidak terbatas.
- Perhitungan berdasarkan jumlah unit, bukan jumlah transaksi redemption.
- Unit yang dibatalkan tidak dihitung.
- Unit yang digunakan atau kedaluwarsa tetap dihitung.

**B. `max_quantity_per_redemption`**

Mengatur maksimal jumlah unit reward dalam satu transaksi redemption.

Ketentuan:

- NULL berarti tidak ada batas tambahan.
- Jika memiliki nilai, jumlah unit dalam satu transaksi tidak boleh melebihi nilai tersebut.

### 2.9 Persyaratan Level

Reward dapat memiliki persyaratan level minimum melalui `min_level_id`.

Ketentuan:

- NULL berarti seluruh level dapat menukarkan reward.
- Jika memiliki nilai, pengguna harus memiliki level yang memenuhi persyaratan.
- Pemeriksaan dilakukan ketika redemption berlangsung.
- Perubahan persyaratan level tidak membatalkan redemption yang sudah berhasil.

### 2.10 Masa Berlaku Kode Reward

Setiap reward memiliki atribut `voucher_validity_days`.

Atribut ini menentukan masa berlaku kode yang diterbitkan setelah redemption.

Ketentuan:

- Nilai harus lebih besar dari nol.
- Masa berlaku dihitung sejak kode diterbitkan.
- Setiap item redemption memiliki `expires_at` masing-masing.
- Perubahan `voucher_validity_days` tidak mengubah kode yang sudah diterbitkan.
- Akhir periode promosi tidak memperpendek masa berlaku kode yang sudah diterbitkan.

### 2.11 Periode Promosi

Reward dapat memiliki periode promosi melalui:

- `starts_at`
- `ends_at`

Keduanya boleh NULL.

Ketentuan:

- NULL pada kedua atribut berarti tidak ada pembatasan periode promosi.
- Jika memiliki nilai, `ends_at` harus lebih besar daripada `starts_at`.
- Reward di luar periode promosi tidak dapat ditukarkan.
- Reward tetap dapat ditampilkan meskipun sedang di luar periode promosi.
- Kode yang sudah diterbitkan tetap mengikuti masa berlaku masing-masing.

### 2.12 Reward Unggulan

Atribut `is_featured` menentukan apakah reward ditampilkan sebagai reward unggulan.

Ketentuan:

- Default FALSE.
- Hanya Admin yang dapat mengatur reward sebagai unggulan.
- Partner tidak dapat mengubah atribut ini.
- Pengaturan ini tidak memengaruhi harga, stok, maupun kelayakan redemption.

### 2.13 Status Reward

Reward memiliki empat status:

| Status     | Keterangan                                                        |
| ---------- | ----------------------------------------------------------------- |
| `Pending`  | Menunggu pemeriksaan Admin.                                       |
| `Active`   | Reward tersedia untuk ditukarkan jika memenuhi ketentuan lainnya. |
| `Rejected` | Reward ditolak Admin.                                             |
| `Inactive` | Reward tidak tersedia untuk penukaran baru.                       |

Ketentuan:

- Reward Partner dibuat dengan status Pending.
- Reward Admin dapat langsung berstatus Active.
- Reward Partner menjadi Active setelah disetujui Admin.
- Reward yang ditolak dapat diperbaiki dan diajukan kembali.
- Reward Active dapat dinonaktifkan.
- Reward Inactive tidak dapat ditukarkan.
- Redemption yang sudah berhasil tetap dipertahankan meskipun reward kemudian menjadi Inactive.

## 3. Alur Sistem

### 3.1 Pembuatan Reward oleh Admin

1. Admin membuka fitur pengelolaan reward.
2. Admin memasukkan informasi reward.
3. Admin memilih kategori.
4. Admin menentukan jenis reward.
5. Admin menentukan metode pemenuhan.
6. Admin menentukan harga dalam poin.
7. Admin menentukan stok jika terbatas.
8. Admin menentukan masa berlaku kode.
9. Admin menentukan persyaratan level jika diperlukan.
10. Admin menyimpan reward.
11. Reward dapat langsung berstatus Active.

### 3.2 Pembuatan Reward oleh Partner

1. Partner membuka fitur pengelolaan reward.
2. Partner memasukkan informasi reward.
3. Partner memilih kategori aktif.
4. Partner menentukan jenis reward.
5. Partner menggunakan metode pemenuhan `partner_location`.
6. Partner menentukan harga dan stok.
7. Partner menentukan masa berlaku kode.
8. Partner menyimpan reward.
9. Sistem menyimpan reward dengan status Pending.
10. Admin melakukan pemeriksaan.
11. Reward disetujui atau ditolak.
12. Hasil pemeriksaan disimpan pada `reward_reviews`.

### 3.3 Pemeriksaan Reward

1. Admin membuka daftar reward Pending.
2. Admin memeriksa informasi reward.
3. Admin menentukan keputusan.
4. Jika disetujui, status reward berubah menjadi Active.
5. Jika ditolak, status reward berubah menjadi Rejected.
6. Sistem menyimpan histori pemeriksaan.
7. Jika reward diajukan kembali, sistem membuat histori pemeriksaan baru.

### 3.4 Perubahan Harga Reward

1. Pemilik reward mengubah harga sesuai kewenangannya.
2. Sistem mengambil harga sebelumnya.
3. Sistem menyimpan harga baru.
4. Sistem mencatat perubahan pada `reward_price_histories`.
5. Harga baru digunakan untuk redemption berikutnya.

Histori harga digunakan untuk mencatat perubahan harga reward.

### 3.5 Perubahan Stok Reward

1. Stok reward berubah akibat penukaran, pembatalan, atau penyesuaian manual oleh pihak yang berwenang.
2. Sistem mengambil stok sebelumnya.
3. Sistem menghitung stok baru.
4. Sistem menyimpan perubahan stok.
5. Sistem mencatat histori pada `reward_stock_histories`.

### 3.6 Penukaran Reward

1. Pengguna memilih reward.
2. Sistem memeriksa status reward.
3. Sistem memeriksa periode promosi.
4. Sistem memeriksa level pengguna.
5. Sistem memeriksa stok.
6. Sistem memeriksa batas penukaran pengguna.
7. Sistem memeriksa saldo poin.
8. Jika seluruh persyaratan terpenuhi, sistem memproses redemption.
9. Sistem mencatat snapshot informasi reward.
10. Sistem membuat item redemption dan kode unik.
11. Sistem mengurangi saldo poin.
12. Sistem mengurangi stok jika stok terbatas.
13. Sistem mencatat histori stok.

Detail transaksi dijelaskan pada Modul Reward Redemption dan Points Management.

## 4. Daftar Tabel

| No. | Nama Tabel               | Fungsi                                    |
| --- | ------------------------ | ----------------------------------------- |
| 1   | `reward_categories`      | Menyimpan kategori reward.                |
| 2   | `rewards`                | Menyimpan informasi utama reward.         |
| 3   | `reward_reviews`         | Menyimpan histori pemeriksaan reward.     |
| 4   | `reward_price_histories` | Menyimpan histori perubahan harga reward. |
| 5   | `reward_stock_histories` | Menyimpan histori perubahan stok reward.  |

## 5. Struktur Tabel

### 5.1 Tabel `reward_categories`

**Fungsi:** Menyimpan kategori untuk mengelompokkan reward.

Struktur atribut:

```text
reward_categories
-----------------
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
| `id`          | Identitas unik kategori reward.             |
| `name`        | Nama kategori.                              |
| `description` | Deskripsi kategori.                         |
| `is_active`   | Menentukan apakah kategori dapat digunakan. |
| `created_at`  | Waktu kategori dibuat.                      |
| `updated_at`  | Waktu terakhir kategori diperbarui.         |

### 5.2 Tabel `rewards`

**Fungsi:** Menyimpan seluruh informasi reward yang disediakan Terranova maupun Partner.

Struktur atribut:

```text
rewards
-------
id                          BIGINT UNSIGNED     PK
created_by                  BIGINT UNSIGNED     NOT NULL, FK
category_id                 BIGINT UNSIGNED     NOT NULL, FK
name                        VARCHAR(150)        NOT NULL
description                 TEXT                NOT NULL
image                       VARCHAR(255)        NOT NULL
terms_conditions            TEXT                NOT NULL
reward_type                 VARCHAR(30)         NOT NULL
fulfillment_method          VARCHAR(50)         NOT NULL
fulfillment_instructions    TEXT                NULL
points_price                BIGINT UNSIGNED     NOT NULL
stock_quantity              INT UNSIGNED        NULL
max_redemptions_per_user    INT UNSIGNED        NULL
max_quantity_per_redemption INT UNSIGNED        NULL
min_level_id                BIGINT UNSIGNED     NULL, FK
voucher_validity_days       INT UNSIGNED        NOT NULL
starts_at                   DATETIME            NULL
ends_at                     DATETIME            NULL
is_featured                 BOOLEAN             NOT NULL DEFAULT FALSE
status                      VARCHAR(20)         NOT NULL
created_at                  TIMESTAMP           NOT NULL
updated_at                  TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `created_by` → `users.id`
- `category_id` → `reward_categories.id`
- `min_level_id` → `levels.id`

**Penjelasan atribut:**

| Atribut                       | Keterangan                                  |
| ----------------------------- | ------------------------------------------- |
| `id`                          | Identitas unik reward.                      |
| `created_by`                  | Pengguna yang membuat reward.               |
| `category_id`                 | Kategori reward.                            |
| `name`                        | Nama reward.                                |
| `description`                 | Deskripsi reward.                           |
| `image`                       | Referensi gambar utama reward.              |
| `terms_conditions`            | Syarat dan ketentuan reward.                |
| `reward_type`                 | Jenis reward.                               |
| `fulfillment_method`          | Metode pemenuhan reward.                    |
| `fulfillment_instructions`    | Instruksi tambahan pemenuhan.               |
| `points_price`                | Harga reward dalam poin.                    |
| `stock_quantity`              | Stok tersedia; NULL berarti tidak terbatas. |
| `max_redemptions_per_user`    | Batas jumlah unit penukaran per pengguna.   |
| `max_quantity_per_redemption` | Batas unit dalam satu transaksi.            |
| `min_level_id`                | Level minimum untuk menukarkan reward.      |
| `voucher_validity_days`       | Masa berlaku kode sejak diterbitkan.        |
| `starts_at`                   | Awal periode promosi.                       |
| `ends_at`                     | Akhir periode promosi.                      |
| `is_featured`                 | Menentukan apakah reward menjadi unggulan.  |
| `status`                      | Status reward.                              |
| `created_at`                  | Waktu reward dibuat.                        |
| `updated_at`                  | Waktu terakhir reward diperbarui.           |

**Ketentuan:**

- `created_by` wajib mengacu kepada pengguna terdaftar.
- Partner hanya dapat mengelola reward miliknya.
- Admin dapat mengelola seluruh reward.
- `category_id` wajib mengacu kepada kategori yang tersedia.
- `name`, `description`, `image`, dan `terms_conditions` wajib diisi.
- `reward_type` hanya boleh `Physical`, `Discount`, atau `Free_Product_Service`.
- Partner wajib menggunakan `fulfillment_method = partner_location`.
- `points_price` harus lebih besar dari nol.
- `points_price` tidak boleh melebihi batas operasional signed BIGINT.
- `stock_quantity` boleh NULL.
- `max_redemptions_per_user` boleh NULL.
- `max_quantity_per_redemption` boleh NULL.
- Jika kedua atribut batas penukaran memiliki nilai, nilainya harus lebih besar dari nol.
- `min_level_id` boleh NULL.
- `voucher_validity_days` wajib lebih besar dari nol.
- `ends_at` harus lebih besar daripada `starts_at` jika keduanya diisi.
- `is_featured` hanya dapat diatur Admin.
- Reward Partner harus melalui pemeriksaan Admin.

### 5.3 Tabel `reward_reviews`

**Fungsi:** Menyimpan histori pemeriksaan reward oleh Admin.

Setiap pemeriksaan atau pengajuan ulang menghasilkan baris baru.

Struktur atribut:

```text
reward_reviews
--------------
id               BIGINT UNSIGNED     PK
reward_id        BIGINT UNSIGNED     NOT NULL, FK
reviewed_by      BIGINT UNSIGNED     NOT NULL, FK
status           VARCHAR(20)         NOT NULL
rejection_reason TEXT                NULL
created_at       TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `reward_id` → `rewards.id`
- `reviewed_by` → `users.id`

**Penjelasan atribut:**

| Atribut            | Keterangan                            |
| ------------------ | ------------------------------------- |
| `id`               | Identitas unik pemeriksaan.           |
| `reward_id`        | Reward yang diperiksa.                |
| `reviewed_by`      | Admin yang melakukan pemeriksaan.     |
| `status`           | Hasil pemeriksaan.                    |
| `rejection_reason` | Alasan penolakan jika reward ditolak. |
| `created_at`       | Waktu pemeriksaan dilakukan.          |

**Ketentuan:**

- Pemeriksaan hanya dilakukan Admin.
- `status` hanya boleh `Approved` atau `Rejected`.
- `rejection_reason` wajib diisi jika status Rejected.
- `rejection_reason` harus NULL jika status Approved.
- Setiap pengajuan ulang menghasilkan histori baru.
- Histori pemeriksaan tidak dihapus atau ditimpa.

### 5.4 Tabel `reward_price_histories`

**Fungsi:** Menyimpan histori perubahan harga reward dalam poin.

Struktur atribut:

```text
reward_price_histories
----------------------
id           BIGINT UNSIGNED     PK
reward_id    BIGINT UNSIGNED     NOT NULL, FK
old_price    BIGINT UNSIGNED     NOT NULL
new_price    BIGINT UNSIGNED     NOT NULL
changed_by   BIGINT UNSIGNED     NOT NULL, FK
reason       VARCHAR(255)        NULL
created_at   TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `reward_id` → `rewards.id`
- `changed_by` → `users.id`

**Penjelasan atribut:**

| Atribut      | Keterangan                             |
| ------------ | -------------------------------------- |
| `id`         | Identitas unik histori harga.          |
| `reward_id`  | Reward yang mengalami perubahan harga. |
| `old_price`  | Harga sebelum perubahan.               |
| `new_price`  | Harga setelah perubahan.               |
| `changed_by` | Pengguna yang melakukan perubahan.     |
| `reason`     | Alasan perubahan jika tersedia.        |
| `created_at` | Waktu perubahan dilakukan.             |

**Ketentuan:**

- Histori dibuat ketika harga berubah.
- `old_price` dan `new_price` wajib lebih besar dari nol.
- Kedua nilai mengikuti batas operasional signed BIGINT.
- `old_price` harus berbeda dari `new_price`.
- `changed_by` wajib mengacu kepada pengguna yang berwenang mengubah reward.
- Perubahan harga dan pencatatan histori harus dilakukan dalam satu transaksi.
- Histori harga tidak dihapus.

Harga awal reward tersimpan pada tabel `rewards` dan tidak perlu dibuatkan histori perubahan untuk proses pembuatan pertama.

### 5.5 Tabel `reward_stock_histories`

**Fungsi:** Menyimpan histori perubahan stok reward.

Struktur atribut:

```text
reward_stock_histories
----------------------
id            BIGINT UNSIGNED     PK
reward_id     BIGINT UNSIGNED     NOT NULL, FK
old_quantity  INT UNSIGNED        NULL
new_quantity  INT UNSIGNED        NULL
change_source VARCHAR(30)         NOT NULL
changed_by    BIGINT UNSIGNED     NULL, FK
reason        VARCHAR(255)        NULL
created_at    TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `reward_id` → `rewards.id`
- `changed_by` → `users.id`

**Penjelasan atribut:**

| Atribut         | Keterangan                                                                |
| --------------- | ------------------------------------------------------------------------- |
| `id`            | Identitas unik histori stok.                                              |
| `reward_id`     | Reward yang mengalami perubahan stok.                                     |
| `old_quantity`  | Jumlah stok sebelum perubahan.                                            |
| `new_quantity`  | Jumlah stok setelah perubahan.                                            |
| `change_source` | Sumber perubahan stok.                                                    |
| `changed_by`    | Pengguna yang melakukan perubahan jika perubahan dilakukan secara manual. |
| `reason`        | Alasan perubahan jika diperlukan.                                         |
| `created_at`    | Waktu perubahan stok dilakukan.                                           |

**Nilai `change_source`:**

- `Initial`
- `Manual_Adjustment`
- `Redemption`
- `Cancellation`

**Ketentuan:**

- Histori dibuat ketika stok berubah.
- NULL menunjukkan stok tidak terbatas.
- Nilai 0 menunjukkan stok habis.
- `old_quantity` dan `new_quantity` dapat NULL.
- `changed_by` wajib diisi untuk perubahan manual.
- `changed_by` harus NULL untuk perubahan otomatis oleh sistem.
- Perubahan stok akibat redemption dan cancellation harus konsisten dengan transaksi redemption.
- Histori stok tidak dihapus.

## 6. Relasi Antar Tabel

| Tabel Asal          | Tabel Tujuan             | Relasi      | Keterangan                                                    |
| ------------------- | ------------------------ | ----------- | ------------------------------------------------------------- |
| `users`             | `rewards`                | One-to-Many | Satu pengguna dapat membuat banyak reward.                    |
| `reward_categories` | `rewards`                | One-to-Many | Satu kategori dapat memiliki banyak reward.                   |
| `levels`            | `rewards`                | One-to-Many | Satu level dapat menjadi persyaratan bagi banyak reward.      |
| `rewards`           | `reward_reviews`         | One-to-Many | Satu reward dapat memiliki banyak histori pemeriksaan.        |
| `users`             | `reward_reviews`         | One-to-Many | Satu Admin dapat memeriksa banyak reward.                     |
| `rewards`           | `reward_price_histories` | One-to-Many | Satu reward dapat memiliki banyak histori harga.              |
| `users`             | `reward_price_histories` | One-to-Many | Satu pengguna dapat melakukan banyak perubahan harga.         |
| `rewards`           | `reward_stock_histories` | One-to-Many | Satu reward dapat memiliki banyak histori stok.               |
| `users`             | `reward_stock_histories` | One-to-Many | Satu pengguna dapat melakukan banyak penyesuaian stok manual. |

## 7. Constraint dan Aturan Bisnis

### 7.1 Constraint Informasi Reward

- Nama reward wajib diisi.
- Deskripsi wajib diisi.
- Gambar wajib diisi.
- Syarat dan ketentuan wajib diisi.
- Jenis reward harus sesuai nilai yang ditentukan.
- Harga harus lebih besar dari nol.
- Harga mengikuti batas operasional poin.
- Masa berlaku kode harus lebih besar dari nol.
- Kategori harus tersedia.

### 7.2 Constraint Metode Pemenuhan

- Reward Partner wajib menggunakan `partner_location`.
- Reward resmi Terranova dapat menggunakan metode yang ditentukan Admin.
- Instruksi pemenuhan boleh NULL.

### 7.3 Constraint Stok

- NULL berarti stok tidak terbatas.
- Nol berarti stok habis.
- Nilai positif berarti stok tersedia.
- Stok tidak boleh negatif.
- Redemption mengurangi stok jika stok terbatas.
- Cancellation menambah stok jika stok terbatas.
- Expiration tidak mengembalikan stok.
- Perubahan stok harus dicatat pada histori.

### 7.4 Constraint Batas Penukaran

- NULL pada `max_redemptions_per_user` berarti tidak terbatas.
- NULL pada `max_quantity_per_redemption` berarti tidak ada batas tambahan.
- Nilai yang diisi harus lebih besar dari nol.
- Unit yang dibatalkan tidak dihitung dalam batas penukaran pengguna.

### 7.5 Constraint Level

- `min_level_id` boleh NULL.
- Jika diisi, pengguna harus memenuhi persyaratan level.
- Perubahan level minimum tidak membatalkan transaksi yang sudah berhasil.

### 7.6 Constraint Periode Promosi

- `starts_at` boleh NULL.
- `ends_at` boleh NULL.
- Jika keduanya diisi, `ends_at` harus lebih besar daripada `starts_at`.
- Reward di luar periode promosi tidak dapat ditukarkan.
- Kode yang sudah diterbitkan tidak otomatis kedaluwarsa ketika periode promosi berakhir.

### 7.7 Constraint Status Reward

Status yang diperbolehkan:

- `Pending`
- `Active`
- `Rejected`
- `Inactive`

### 7.8 Constraint Reward Review

- Pemeriksaan dilakukan Admin.
- Status hanya Approved atau Rejected.
- Penolakan wajib memiliki alasan.
- Persetujuan tidak boleh memiliki alasan penolakan.
- Setiap pemeriksaan menghasilkan histori baru.

### 7.9 Constraint Histori Harga

- Perubahan harga harus mencatat harga sebelumnya.
- Perubahan harga harus mencatat harga baru.
- Harga sebelumnya dan harga baru harus berbeda.
- Perubahan harga harus mengikuti batas operasional poin.

### 7.10 Constraint Histori Stok

- Setiap perubahan stok harus dicatat.
- NULL berarti stok tidak terbatas.
- Nol berarti stok habis.
- Perubahan manual harus memiliki pengguna yang melakukan perubahan.
- Perubahan otomatis menggunakan `changed_by = NULL`.

## 8. Indeks dan Constraint Tambahan

Indeks yang diperlukan:

| Tabel                    | Kolom         | Tujuan                                               |
| ------------------------ | ------------- | ---------------------------------------------------- |
| `rewards`                | `created_by`  | Mempercepat pencarian reward milik pembuat.          |
| `rewards`                | `category_id` | Mempercepat pencarian reward berdasarkan kategori.   |
| `rewards`                | `status`      | Mempercepat pencarian berdasarkan status.            |
| `rewards`                | `is_featured` | Mendukung pencarian reward unggulan.                 |
| `reward_categories`      | `is_active`   | Mempercepat pencarian kategori aktif.                |
| `reward_reviews`         | `reward_id`   | Mempercepat pencarian histori pemeriksaan.           |
| `reward_reviews`         | `reviewed_by` | Mempercepat pencarian pemeriksaan berdasarkan Admin. |
| `reward_price_histories` | `reward_id`   | Mempercepat pencarian histori harga.                 |
| `reward_stock_histories` | `reward_id`   | Mempercepat pencarian histori stok.                  |

Unique constraint:

| Tabel               | Kolom  | Tujuan                           |
| ------------------- | ------ | -------------------------------- |
| `reward_categories` | `name` | Mencegah nama kategori duplikat. |

Tidak diperlukan unique constraint tambahan pada histori harga atau histori stok karena satu reward dapat mengalami banyak perubahan.

## 9. Ketentuan Integritas dan Transaksi

### 9.1 Pembuatan Reward

Pembuatan reward harus memastikan:

- Pembuat reward memiliki kewenangan.
- Kategori tersedia dan aktif.
- Informasi wajib lengkap.
- Jenis reward valid.
- Metode pemenuhan sesuai pembuat reward.
- Harga valid.
- Masa berlaku kode valid.
- Persyaratan level valid jika digunakan.
- Periode promosi valid jika digunakan.

### 9.2 Perubahan Harga

Perubahan harga harus memastikan:

- Pengguna memiliki kewenangan.
- Harga sebelumnya tersedia.
- Harga baru valid.
- Harga baru berbeda dari harga sebelumnya.
- Histori perubahan berhasil dicatat.

Perubahan harga dan pencatatan histori dilakukan secara atomik.

### 9.3 Perubahan Stok

Perubahan stok harus memastikan:

- Reward tersedia.
- Pengguna memiliki kewenangan jika perubahan dilakukan manual.
- Stok tidak menjadi negatif.
- Perubahan stok dan histori tersimpan secara konsisten.

### 9.4 Redemption

Proses redemption harus memastikan:

- Reward berstatus Active.
- Periode promosi memenuhi ketentuan.
- Level pengguna memenuhi persyaratan.
- Stok mencukupi jika stok terbatas.
- Batas penukaran belum terlampaui.
- Saldo poin mencukupi.

Pemeriksaan stok dan perubahan stok harus dilakukan secara transaksional untuk mencegah penukaran melebihi stok tersedia.

### 9.5 Cancellation

Jika item redemption dibatalkan sesuai aturan Modul Reward Redemption:

- Stok bertambah kembali jika stok terbatas.
- Histori stok dicatat.
- Poin dikembalikan melalui transaksi Refund.
- Nilai Refund menggunakan snapshot harga saat redemption.
- Perubahan status, stok, histori stok, dan Refund harus konsisten dalam satu transaksi.

### 9.6 Konsistensi Histori

Seluruh histori harga dan stok dipertahankan untuk kebutuhan pemeriksaan.

Data histori tidak dihapus ketika reward menjadi Inactive atau tidak lagi tersedia untuk penukaran baru.

## 10. Prinsip Normalisasi dan Integritas Data

Modul Reward Management memisahkan kategori, informasi reward, histori pemeriksaan, histori harga, dan histori stok.

`reward_categories` menyimpan kategori reward.

`rewards` menyimpan informasi utama reward.

`reward_reviews` menyimpan histori keputusan pemeriksaan.

`reward_price_histories` menyimpan perubahan harga.

`reward_stock_histories` menyimpan perubahan stok.

Informasi provider tidak diduplikasi pada tabel reward karena dapat diketahui melalui relasi `created_by` dengan tabel pengguna dan profil Partner.

Informasi harga dan stok saat redemption disimpan sebagai snapshot atau data transaksi pada Modul Reward Redemption.

Dengan demikian, perubahan informasi reward tidak mengubah histori transaksi yang sudah terjadi.

## 11. Ketergantungan Modul

Modul Reward Management memiliki ketergantungan dengan:

- **Authentication & Account Management:** Menyediakan identitas Admin dan Partner.
- **User Profile & Partner Profile:** Menyediakan informasi bisnis Partner.
- **Level Management:** Menyediakan level pengguna untuk persyaratan reward.
- **Reward Redemption:** Menggunakan informasi reward untuk proses penukaran.
- **Points Management:** Menggunakan harga reward dalam proses transaksi Redeem dan Refund.

## 12. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
