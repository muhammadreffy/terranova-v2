# Reward Redemption

## 1. Gambaran Umum

Modul Reward Redemption bertanggung jawab mengelola proses penukaran reward oleh pengguna menggunakan poin yang dimiliki.

Pengguna dapat menukarkan satu atau beberapa unit reward dalam satu transaksi.

Setiap unit redemption menghasilkan satu kode unik yang dapat digunakan sesuai metode pemenuhan reward.

Modul ini memiliki tiga tabel:

1. `reward_redemptions`
2. `reward_redemption_items`
3. `reward_redemption_item_histories`

## 2. Prinsip Pengelolaan Redemption

### 2.1 Transaksi Redemption

Satu transaksi redemption disimpan dalam `reward_redemptions`.

Satu transaksi dapat memiliki beberapa item pada `reward_redemption_items`.

Contoh:

Pengguna menukarkan tiga unit reward dalam satu transaksi.

- Satu baris pada `reward_redemptions`.
- Tiga baris pada `reward_redemption_items`.
- Tiga kode redemption yang berbeda.

Dengan struktur ini, setiap unit dapat dikelola secara terpisah.

### 2.2 Snapshot Informasi Reward

Informasi reward yang relevan disimpan sebagai snapshot ketika redemption berhasil.

Atribut snapshot meliputi:

- Nama reward.
- Jenis reward.
- Gambar reward.
- Harga dalam poin per unit.
- Syarat dan ketentuan.
- Metode pemenuhan.
- Instruksi pemenuhan.

Snapshot digunakan agar histori transaksi tidak berubah ketika informasi reward diperbarui.

### 2.3 Kode Redemption

Setiap item redemption memiliki kode unik.

Ketentuan:

- Satu item memiliki satu kode.
- Kode tidak boleh duplikat.
- Setiap kode memiliki masa berlaku sendiri.
- Kode hanya dapat digunakan sesuai reward dan provider terkait.
- Kode yang sudah digunakan tidak dapat digunakan kembali.

Partner hanya dapat memverifikasi kode untuk reward miliknya sendiri.

Admin dapat memverifikasi reward resmi Terranova.

### 2.4 Status Item Redemption

Setiap item memiliki empat status:

| Status      | Keterangan                         |
| ----------- | ---------------------------------- |
| `Available` | Kode tersedia dan belum digunakan. |
| `Used`      | Kode sudah digunakan.              |
| `Expired`   | Kode telah melewati masa berlaku.  |
| `Cancelled` | Item redemption dibatalkan.        |

Status berlaku per item, bukan per transaksi redemption secara keseluruhan.

### 2.5 Pembatalan Redemption

Pengguna dapat membatalkan item redemption selama item belum digunakan.

Ketentuan:

- Pembatalan dapat dilakukan sebelum maupun setelah kode kedaluwarsa, selama item belum digunakan atau dibatalkan.
- Pembatalan dapat dilakukan per unit.
- Pembatalan tidak mengharuskan seluruh transaksi dibatalkan.
- Poin dikembalikan berdasarkan harga snapshot per unit.
- Stok dikembalikan jika reward memiliki stok terbatas.
- Pembatalan tidak dapat dilakukan terhadap item berstatus Used atau Cancelled.

Admin juga dapat membatalkan item redemption dengan alasan yang jelas.

Partner tidak dapat membatalkan redemption secara langsung. Partner harus menghubungi Admin jika terdapat masalah pemenuhan.

### 2.6 Masa Berlaku Kode

Masa berlaku kode dihitung berdasarkan `voucher_validity_days` pada saat redemption.

Setiap item memiliki `expires_at`.

Ketentuan:

- Kode berstatus Available dapat berubah menjadi Expired setelah masa berlaku berakhir.
- Sistem dapat menggunakan proses terjadwal untuk memperbarui status.
- Sistem tetap memeriksa `expires_at` ketika kode diverifikasi.
- Kode yang sudah kedaluwarsa tidak boleh digunakan meskipun proses terjadwal belum berjalan.
- Kode Expired masih dapat dibatalkan dan mendapatkan Refund sesuai ketentuan.

### 2.7 Histori Item Redemption

Setiap perubahan status item dicatat pada `reward_redemption_item_histories`.

Histori mencatat:

- Status sebelumnya.
- Status baru.
- Sumber perubahan.
- Pengguna yang melakukan perubahan jika ada.
- Alasan perubahan jika diperlukan.
- Waktu perubahan.

Histori awal dibuat ketika item pertama kali diterbitkan.

### 2.8 Status Transaksi Redemption

Tabel `reward_redemptions` tidak memiliki atribut status tersendiri.

Status keseluruhan transaksi dapat diketahui berdasarkan status seluruh item yang dimilikinya.

Contoh:

- Seluruh item Available: seluruh unit masih tersedia.
- Sebagian Used dan sebagian Available: redemption sebagian telah digunakan.
- Seluruh item Cancelled: seluruh unit telah dibatalkan.
- Seluruh item Expired: seluruh unit telah kedaluwarsa.

Tidak diperlukan status tambahan pada tabel header.

## 3. Alur Sistem

### 3.1 Proses Redemption

1. Pengguna memilih reward.
2. Sistem memeriksa kelayakan redemption.
3. Sistem memeriksa saldo poin.
4. Sistem memeriksa stok.
5. Sistem memeriksa batas penukaran.
6. Sistem memeriksa level pengguna.
7. Sistem memeriksa periode promosi.
8. Pengguna menentukan jumlah unit.
9. Sistem membuat satu baris `reward_redemptions`.
10. Sistem menyimpan snapshot reward.
11. Sistem membuat item redemption sesuai jumlah unit.
12. Setiap item memperoleh kode unik.
13. Setiap item memiliki `expires_at`.
14. Sistem membuat histori awal item.
15. Sistem mencatat transaksi Redeem pada Points Management.
16. Sistem mengurangi saldo poin.
17. Sistem mengurangi stok jika stok terbatas.

Seluruh proses perubahan database harus konsisten dalam satu transaksi.

### 3.2 Verifikasi Kode

1. Pengguna menunjukkan kode redemption.
2. Admin atau Partner yang berwenang memeriksa kode.
3. Sistem memeriksa kepemilikan reward.
4. Sistem memeriksa status item.
5. Sistem memeriksa masa berlaku kode.
6. Jika valid, status berubah menjadi Used.
7. Sistem menyimpan histori perubahan status.

Kode yang tidak valid atau tidak memenuhi ketentuan tidak boleh digunakan.

### 3.3 Pembatalan Item oleh Pengguna

1. Pengguna memilih item redemption.
2. Sistem memeriksa kepemilikan item.
3. Sistem memeriksa status item.
4. Jika item memenuhi ketentuan, sistem mengubah status menjadi Cancelled.
5. Sistem mencatat histori.
6. Sistem mengembalikan poin berdasarkan snapshot harga per unit.
7. Sistem mengembalikan stok jika terbatas.

Seluruh perubahan dilakukan secara atomik.

### 3.4 Pembatalan Item oleh Admin

1. Admin memilih item redemption.
2. Admin memasukkan alasan pembatalan.
3. Sistem memeriksa status item.
4. Jika memenuhi ketentuan, sistem mengubah status menjadi Cancelled.
5. Sistem mencatat histori.
6. Sistem mengembalikan poin.
7. Sistem mengembalikan stok jika terbatas.

### 3.5 Kedaluwarsa Kode

1. Masa berlaku kode berakhir.
2. Sistem menjalankan proses pemeriksaan kode.
3. Item Available yang sudah melewati `expires_at` berubah menjadi Expired.
4. Sistem mencatat histori perubahan.
5. Stok tidak dikembalikan.
6. Poin tidak otomatis dikembalikan.

Pengguna masih dapat membatalkan item Expired sesuai ketentuan pembatalan.

## 4. Daftar Tabel

| No. | Nama Tabel                         | Fungsi                                                |
| --- | ---------------------------------- | ----------------------------------------------------- |
| 1   | `reward_redemptions`               | Menyimpan transaksi utama dan snapshot reward.        |
| 2   | `reward_redemption_items`          | Menyimpan unit redemption beserta kode dan statusnya. |
| 3   | `reward_redemption_item_histories` | Menyimpan histori perubahan status item.              |

## 5. Struktur Tabel

### 5.1 Tabel `reward_redemptions`

**Fungsi:** Menyimpan transaksi utama redemption dan snapshot informasi reward.

```text
reward_redemptions
------------------
id                              BIGINT UNSIGNED     PK
user_id                         BIGINT UNSIGNED     NOT NULL, FK
reward_id                       BIGINT UNSIGNED     NOT NULL, FK
reward_name_snapshot            VARCHAR(150)        NOT NULL
reward_type_snapshot            VARCHAR(30)         NOT NULL
reward_image_snapshot           VARCHAR(255)        NOT NULL
unit_points_snapshot            BIGINT UNSIGNED     NOT NULL
terms_conditions_snapshot       TEXT                NOT NULL
fulfillment_method_snapshot     VARCHAR(50)         NOT NULL
fulfillment_instructions_snapshot TEXT              NULL
created_at                      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `user_id` → `users.id`
- `reward_id` → `rewards.id`

**Penjelasan atribut:**

| Atribut                             | Keterangan                           |
| ----------------------------------- | ------------------------------------ |
| `id`                                | Identitas transaksi redemption.      |
| `user_id`                           | Pengguna yang melakukan redemption.  |
| `reward_id`                         | Reward yang ditukarkan.              |
| `reward_name_snapshot`              | Nama reward saat transaksi.          |
| `reward_type_snapshot`              | Jenis reward saat transaksi.         |
| `reward_image_snapshot`             | Gambar reward saat transaksi.        |
| `unit_points_snapshot`              | Harga poin per unit saat transaksi.  |
| `terms_conditions_snapshot`         | Syarat dan ketentuan saat transaksi. |
| `fulfillment_method_snapshot`       | Metode pemenuhan saat transaksi.     |
| `fulfillment_instructions_snapshot` | Instruksi pemenuhan saat transaksi.  |
| `created_at`                        | Waktu transaksi dibuat.              |

**Ketentuan:**

- Satu baris mewakili satu transaksi redemption.
- Satu transaksi dapat memiliki beberapa item.
- `unit_points_snapshot` harus lebih besar dari nol.
- Nilai snapshot tidak berubah ketika informasi reward diperbarui.
- Tidak diperlukan atribut quantity karena jumlah unit dapat dihitung dari tabel item.
- Tidak diperlukan atribut total_points karena total dapat dihitung dari jumlah item dikalikan harga snapshot.
- Tidak diperlukan atribut status transaksi.

### 5.2 Tabel `reward_redemption_items`

**Fungsi:** Menyimpan setiap unit reward yang berhasil ditukarkan.

```text
reward_redemption_items
-----------------------
id              BIGINT UNSIGNED     PK
redemption_id   BIGINT UNSIGNED     NOT NULL, FK
code            VARCHAR(100)        NOT NULL, UNIQUE
expires_at      TIMESTAMP           NOT NULL
status          VARCHAR(20)         NOT NULL
created_at      TIMESTAMP           NOT NULL
updated_at      TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `redemption_id` → `reward_redemptions.id`

**Unique Constraint:**

- `code`

**Penjelasan atribut:**

| Atribut         | Keterangan                               |
| --------------- | ---------------------------------------- |
| `id`            | Identitas unik item redemption.          |
| `redemption_id` | Transaksi redemption yang memiliki item. |
| `code`          | Kode unik untuk satu unit reward.        |
| `expires_at`    | Waktu kedaluwarsa kode.                  |
| `status`        | Status item redemption.                  |
| `created_at`    | Waktu item dibuat.                       |
| `updated_at`    | Waktu terakhir item diperbarui.          |

**Ketentuan:**

- Setiap item wajib memiliki transaksi redemption.
- Setiap item memiliki satu kode unik.
- Status hanya boleh Available, Used, Expired, atau Cancelled.
- Item yang sudah Used tidak dapat dibatalkan.
- Item yang sudah Cancelled tidak dapat berubah status kembali.
- Item Expired masih dapat berubah menjadi Cancelled.
- Setiap item memiliki masa berlaku sendiri.

### 5.3 Tabel `reward_redemption_item_histories`

**Fungsi:** Menyimpan histori perubahan status setiap item redemption.

```text
reward_redemption_item_histories
--------------------------------
id                  BIGINT UNSIGNED     PK
redemption_item_id  BIGINT UNSIGNED     NOT NULL, FK
old_status          VARCHAR(20)         NULL
new_status          VARCHAR(20)         NOT NULL
change_source       VARCHAR(20)         NOT NULL
changed_by          BIGINT UNSIGNED     NULL, FK
reason              VARCHAR(255)        NULL
created_at          TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `redemption_item_id` → `reward_redemption_items.id`
- `changed_by` → `users.id`

**Penjelasan atribut:**

| Atribut              | Keterangan                                  |
| -------------------- | ------------------------------------------- |
| `id`                 | Identitas unik histori.                     |
| `redemption_item_id` | Item yang mengalami perubahan.              |
| `old_status`         | Status sebelum perubahan.                   |
| `new_status`         | Status setelah perubahan.                   |
| `change_source`      | Sumber perubahan status.                    |
| `changed_by`         | Pengguna yang melakukan perubahan jika ada. |
| `reason`             | Alasan perubahan jika diperlukan.           |
| `created_at`         | Waktu perubahan.                            |

**Nilai `change_source`:**

- `User`
- `Admin`
- `System`

**Ketentuan:**

- Histori awal menggunakan `old_status = NULL` dan `new_status = Available`.
- Perubahan oleh pengguna menggunakan sumber User.
- Perubahan oleh Admin menggunakan sumber Admin.
- Perubahan otomatis menggunakan sumber System.
- `changed_by` wajib diisi untuk User dan Admin.
- `changed_by` harus NULL untuk System.
- Histori tidak dihapus.

## 6. Relasi Antar Tabel

| Tabel Asal                | Tabel Tujuan                       | Relasi      | Keterangan                                                |
| ------------------------- | ---------------------------------- | ----------- | --------------------------------------------------------- |
| `users`                   | `reward_redemptions`               | One-to-Many | Satu pengguna dapat memiliki banyak transaksi redemption. |
| `rewards`                 | `reward_redemptions`               | One-to-Many | Satu reward dapat ditukarkan berkali-kali.                |
| `reward_redemptions`      | `reward_redemption_items`          | One-to-Many | Satu transaksi dapat memiliki banyak item.                |
| `reward_redemption_items` | `reward_redemption_item_histories` | One-to-Many | Satu item dapat memiliki banyak histori.                  |
| `users`                   | `reward_redemption_item_histories` | One-to-Many | Satu pengguna dapat melakukan banyak perubahan status.    |

## 7. Constraint dan Aturan Bisnis

### 7.1 Constraint Redemption

- Setiap transaksi wajib memiliki pengguna.
- Setiap transaksi wajib memiliki reward.
- Snapshot informasi wajib diisi sesuai ketentuan.
- Harga snapshot harus lebih besar dari nol.
- Harga snapshot mengikuti batas operasional signed BIGINT.
- Setiap transaksi harus memiliki minimal satu item.

### 7.2 Constraint Item Redemption

- Setiap item wajib memiliki transaksi.
- Kode harus unik.
- Status hanya boleh Available, Used, Expired, atau Cancelled.
- Masa berlaku wajib diisi.
- Satu item mewakili satu unit reward.

### 7.3 Aturan Perubahan Status

Transisi status yang diperbolehkan:

| Status Awal | Status Tujuan | Keterangan                            |
| ----------- | ------------- | ------------------------------------- |
| NULL        | Available     | Penerbitan item pertama kali.         |
| Available   | Used          | Kode berhasil diverifikasi.           |
| Available   | Expired       | Masa berlaku berakhir.                |
| Available   | Cancelled     | Item dibatalkan.                      |
| Expired     | Cancelled     | Item kedaluwarsa kemudian dibatalkan. |

Transisi lainnya tidak diperbolehkan.

### 7.4 Aturan Refund

- Refund hanya dilakukan untuk item yang berhasil dibatalkan.
- Satu item hanya dapat menghasilkan satu Refund.
- Refund menggunakan `unit_points_snapshot`.
- Refund tidak menggunakan harga reward terbaru.
- Refund tidak diberikan untuk item Used.
- Pembatalan seluruh transaksi dilakukan dengan membatalkan item satu per satu.

### 7.5 Aturan Stok

- Stok dikembalikan ketika item dibatalkan jika reward memiliki stok terbatas.
- Stok tidak dikembalikan ketika item kedaluwarsa.
- Stok tidak dikembalikan ketika kode digunakan.
- Pengembalian stok tidak boleh terjadi dua kali.

### 7.6 Aturan Verifikasi Kode

- Kode harus tersedia.
- Kode harus belum kedaluwarsa.
- Kode tidak boleh sudah digunakan.
- Pengguna yang memverifikasi harus memiliki kewenangan terhadap reward.
- Verifikasi berhasil mengubah status menjadi Used.
- Verifikasi gagal tidak mengubah status item.

### 7.7 Aturan Histori

- Setiap perubahan status menghasilkan histori.
- Histori awal mencatat NULL menjadi Available.
- Histori perubahan tidak boleh dihapus.
- Histori harus sesuai dengan status aktual item.

## 8. Indeks dan Constraint Tambahan

Indeks yang diperlukan:

| Tabel                              | Kolom                | Tujuan                                              |
| ---------------------------------- | -------------------- | --------------------------------------------------- |
| `reward_redemptions`               | `user_id`            | Mempercepat pencarian transaksi pengguna.           |
| `reward_redemptions`               | `reward_id`          | Mempercepat pencarian transaksi berdasarkan reward. |
| `reward_redemption_items`          | `redemption_id`      | Mempercepat pencarian item transaksi.               |
| `reward_redemption_items`          | `status`             | Mempercepat pencarian item berdasarkan status.      |
| `reward_redemption_items`          | `expires_at`         | Mendukung pemeriksaan kedaluwarsa.                  |
| `reward_redemption_item_histories` | `redemption_item_id` | Mempercepat pencarian histori item.                 |
| `reward_redemption_item_histories` | `changed_by`         | Mempercepat pencarian histori berdasarkan pengguna. |

Unique constraint:

| Tabel                     | Kolom  | Tujuan                         |
| ------------------------- | ------ | ------------------------------ |
| `reward_redemption_items` | `code` | Menjamin kode redemption unik. |

## 9. Ketentuan Integritas dan Transaksi

### 9.1 Proses Redemption

Proses redemption harus memastikan:

- Saldo poin mencukupi.
- Reward aktif.
- Stok mencukupi.
- Level pengguna memenuhi persyaratan.
- Batas penukaran belum terlampaui.
- Periode promosi valid.

Pembuatan header, item, histori awal, transaksi Redeem, perubahan saldo, dan stok harus dilakukan dalam satu transaksi.

### 9.2 Proses Verifikasi

Proses verifikasi harus memastikan:

- Kode benar.
- Item masih Available.
- Item belum kedaluwarsa.
- Pemeriksa memiliki kewenangan.
- Status berubah hanya satu kali.

### 9.3 Proses Pembatalan

Proses pembatalan harus memastikan:

- Item memenuhi syarat pembatalan.
- Status berubah menjadi Cancelled.
- Histori perubahan tersimpan.
- Refund berhasil dicatat.
- Saldo pengguna diperbarui.
- Stok dikembalikan jika terbatas.

Seluruh operasi harus dilakukan secara atomik.

### 9.4 Proses Kedaluwarsa

Proses kedaluwarsa harus memastikan:

- Item masih Available.
- Waktu kedaluwarsa telah tercapai.
- Item belum digunakan atau dibatalkan.
- Histori perubahan tersimpan.
- Tidak ada Refund atau pengembalian stok otomatis.

### 9.5 Pencegahan Transaksi Ganda

Perubahan status item harus dilakukan dengan penguncian transaksi yang sesuai.

Unique constraint pada transaksi Refund di Modul Points Management menjadi perlindungan tambahan terhadap pengembalian poin ganda.

## 10. Prinsip Normalisasi dan Integritas Data

Modul Reward Redemption memisahkan transaksi utama, item transaksi, dan histori perubahan item.

`reward_redemptions` menyimpan informasi transaksi dan snapshot reward.

`reward_redemption_items` menyimpan setiap unit redemption.

`reward_redemption_item_histories` menyimpan perubahan status setiap unit.

Pemisahan tersebut memungkinkan pembatalan sebagian tanpa mengubah item lainnya.

Harga per unit disimpan sebagai snapshot agar nilai Refund tetap benar meskipun harga reward berubah.

Tidak diperlukan tabel tambahan untuk status keseluruhan transaksi karena status dapat ditentukan dari item-itemnya.

## 11. Ketergantungan Modul

Modul Reward Redemption memiliki ketergantungan dengan:

- **Authentication & Account Management:** Menyediakan identitas pengguna.
- **Reward Management:** Menyediakan informasi reward, harga, stok, dan metode pemenuhan.
- **Points Management:** Mencatat transaksi Redeem dan Refund serta memperbarui saldo.
- **Level Management:** Menyediakan informasi level untuk pemeriksaan persyaratan reward.

## 12. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
