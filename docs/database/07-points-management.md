# Points Management

## 1. Gambaran Umum

Modul Points Management bertanggung jawab mengelola seluruh transaksi poin pengguna di platform Terranova.

Poin diperoleh pengguna melalui penyelesaian kegiatan lingkungan yang telah disetujui.

Poin digunakan untuk menukarkan reward.

Modul ini juga menangani pengembalian poin dan penyesuaian saldo oleh Admin.

Modul ini memiliki satu tabel utama:

1. `points_transactions`

Saldo poin terkini disimpan pada tabel `users` melalui atribut `points_balance`.

## 2. Prinsip Pengelolaan Poin

### 2.1 Saldo Poin

Saldo poin pengguna disimpan pada:

`users.points_balance`

Ketentuan:

- Saldo awal pengguna adalah 0.
- Saldo bertambah melalui Earn, Refund, dan Adjustment positif.
- Saldo berkurang melalui Redeem dan Adjustment negatif.
- Saldo tidak boleh negatif.
- Saldo tidak boleh melebihi batas operasional signed BIGINT.

### 2.2 Jenis Transaksi

Terdapat empat jenis transaksi poin:

| Jenis        | Keterangan                                                |
| ------------ | --------------------------------------------------------- |
| `Earn`       | Poin yang diperoleh dari penyelesaian event.              |
| `Redeem`     | Poin yang digunakan untuk menukarkan reward.              |
| `Refund`     | Poin yang dikembalikan akibat pembatalan item redemption. |
| `Adjustment` | Penyesuaian saldo yang dilakukan Admin.                   |

### 2.3 Earn

Earn merupakan transaksi penambahan poin ketika pengguna berhasil menyelesaikan event.

Ketentuan:

- Earn diberikan setelah bukti partisipasi disetujui.
- Registrasi harus berubah menjadi Completed.
- Satu registrasi hanya boleh menghasilkan satu transaksi Earn.
- Jumlah Earn mengikuti nilai poin event.
- Registrasi yang dibatalkan tidak menghasilkan Earn.
- Earn tidak dapat diberikan dua kali untuk registrasi yang sama.

### 2.4 Redeem

Redeem merupakan transaksi pengurangan poin ketika pengguna menukarkan reward.

Ketentuan:

- Saldo harus mencukupi.
- Reward harus memenuhi seluruh persyaratan penukaran.
- Nilai transaksi mengikuti harga reward per unit pada saat redemption.
- Satu transaksi redemption menghasilkan satu transaksi Redeem.
- Jika redemption terdiri dari beberapa unit, total poin merupakan harga per unit dikalikan jumlah unit.
- Satu redemption hanya boleh menghasilkan satu transaksi Redeem.

### 2.5 Refund

Refund merupakan pengembalian poin ketika item redemption berhasil dibatalkan.

Ketentuan:

- Refund diberikan per item redemption.
- Nilai Refund mengikuti `unit_points_snapshot`.
- Harga reward terbaru tidak memengaruhi nilai Refund.
- Satu item redemption hanya boleh menghasilkan satu transaksi Refund.
- Item Used tidak dapat menghasilkan Refund.
- Item Expired dapat menghasilkan Refund jika berhasil dibatalkan sesuai aturan.
- Refund dan perubahan status item harus dilakukan secara atomik.

### 2.6 Adjustment

Adjustment merupakan penyesuaian saldo poin oleh Admin.

Ketentuan:

- Adjustment hanya dilakukan Admin.
- Adjustment dapat menambah atau mengurangi poin.
- Alasan penyesuaian wajib dicatat.
- Penyesuaian negatif tidak boleh menyebabkan saldo negatif.
- Penyesuaian tidak memengaruhi perhitungan level maupun total Earn.

### 2.7 Ledger Transaksi

`points_transactions` berfungsi sebagai ledger atau catatan permanen seluruh perubahan saldo poin.

Ketentuan:

- Setiap perubahan saldo harus menghasilkan transaksi.
- Transaksi yang sudah tercatat tidak dihapus.
- Transaksi yang sudah tercatat tidak diubah untuk menggantikan histori sebelumnya.
- Kesalahan saldo diperbaiki melalui Adjustment, bukan dengan mengubah transaksi lama.
- Setiap transaksi mencatat saldo sebelum dan sesudah perubahan.

### 2.8 Lifetime Earned Points

Total poin yang pernah diperoleh pengguna dihitung dari seluruh transaksi Earn.

Rumus:

`Lifetime Earned Points = SUM(amount) WHERE type = 'Earn'`

Ketentuan:

- Redeem tidak mengurangi lifetime earned points.
- Refund tidak menambah lifetime earned points.
- Adjustment tidak memengaruhi lifetime earned points.

Nilai tersebut digunakan oleh Modul Level Management dan Modul Badge Management.

## 3. Alur Sistem

### 3.1 Proses Earn

1. Pengguna menyelesaikan event.
2. Pengguna mengirimkan bukti partisipasi.
3. Admin atau Partner yang berwenang memeriksa bukti.
4. Bukti disetujui.
5. Registrasi berubah menjadi Completed.
6. Sistem memeriksa apakah transaksi Earn sudah ada.
7. Jika belum, sistem mengunci saldo pengguna.
8. Sistem menghitung saldo sebelum perubahan.
9. Sistem menambahkan poin Earn.
10. Sistem menyimpan transaksi Earn.
11. Sistem memperbarui `users.points_balance`.
12. Sistem mengevaluasi level dan badge sesuai ketentuan modul terkait.

### 3.2 Proses Redeem

1. Pengguna memilih reward.
2. Sistem memeriksa saldo.
3. Sistem memeriksa kelayakan redemption.
4. Sistem menghitung total poin yang dibutuhkan.
5. Sistem mengunci saldo pengguna.
6. Sistem memastikan saldo mencukupi.
7. Sistem mengurangi saldo.
8. Sistem membuat transaksi Redeem.
9. Sistem menyimpan saldo sebelum dan sesudah perubahan.

Seluruh perubahan dilakukan dalam satu transaksi bersama proses redemption.

### 3.3 Proses Refund

1. Pengguna atau Admin membatalkan item redemption.
2. Sistem memeriksa kelayakan pembatalan.
3. Sistem membaca `unit_points_snapshot`.
4. Sistem mengunci saldo pengguna.
5. Sistem memastikan Refund belum pernah dibuat.
6. Sistem menambahkan poin sesuai snapshot.
7. Sistem membuat transaksi Refund.
8. Sistem memperbarui saldo.
9. Sistem menyelesaikan perubahan status item dan stok secara konsisten.

### 3.4 Proses Adjustment

1. Admin membuka fitur penyesuaian poin.
2. Admin memilih pengguna.
3. Admin menentukan jumlah penyesuaian.
4. Admin memasukkan alasan.
5. Sistem memeriksa nilai penyesuaian.
6. Sistem mengunci saldo pengguna.
7. Sistem memastikan saldo baru valid.
8. Sistem mencatat transaksi Adjustment.
9. Sistem memperbarui saldo pengguna.

## 4. Daftar Tabel

| No. | Nama Tabel            | Fungsi                                               |
| --- | --------------------- | ---------------------------------------------------- |
| 1   | `points_transactions` | Menyimpan seluruh transaksi perubahan poin pengguna. |

Saldo terkini disimpan pada `users.points_balance`, bukan dalam tabel tambahan.

## 5. Struktur Tabel

### 5.1 Tabel `points_transactions`

**Fungsi:** Menyimpan seluruh histori transaksi poin pengguna.

Struktur atribut:

```text
points_transactions
-------------------
id                          BIGINT UNSIGNED     PK
user_id                     BIGINT UNSIGNED     NOT NULL, FK
type                        VARCHAR(20)         NOT NULL
amount                      BIGINT              NOT NULL
balance_before              BIGINT UNSIGNED     NOT NULL
balance_after               BIGINT UNSIGNED     NOT NULL
description                 VARCHAR(255)        NOT NULL
adjusted_by                 BIGINT UNSIGNED     NULL, FK
event_registration_id       BIGINT UNSIGNED     NULL, FK
reward_redemption_id        BIGINT UNSIGNED     NULL, FK
reward_redemption_item_id   BIGINT UNSIGNED     NULL, FK
created_at                  TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `user_id` → `users.id`
- `adjusted_by` → `users.id`
- `event_registration_id` → `event_registrations.id`
- `reward_redemption_id` → `reward_redemptions.id`
- `reward_redemption_item_id` → `reward_redemption_items.id`

**Unique Constraint:**

- `event_registration_id`
- `reward_redemption_id`
- `reward_redemption_item_id`

Unique constraint tersebut mencegah satu sumber transaksi menghasilkan transaksi dengan jenis yang sama lebih dari satu kali sesuai penggunaan kolom sumbernya.

**Penjelasan atribut:**

| Atribut                     | Keterangan                                   |
| --------------------------- | -------------------------------------------- |
| `id`                        | Identitas unik transaksi poin.               |
| `user_id`                   | Pengguna yang memiliki transaksi.            |
| `type`                      | Jenis transaksi poin.                        |
| `amount`                    | Jumlah perubahan poin, positif atau negatif. |
| `balance_before`            | Saldo sebelum transaksi.                     |
| `balance_after`             | Saldo setelah transaksi.                     |
| `description`               | Keterangan transaksi.                        |
| `adjusted_by`               | Admin yang melakukan Adjustment.             |
| `event_registration_id`     | Registrasi sumber Earn.                      |
| `reward_redemption_id`      | Transaksi sumber Redeem.                     |
| `reward_redemption_item_id` | Item sumber Refund.                          |
| `created_at`                | Waktu transaksi dicatat.                     |

### 5.2 Ketentuan Struktur Transaksi

Nilai `type` hanya boleh:

- `Earn`
- `Redeem`
- `Refund`
- `Adjustment`

Penggunaan atribut sumber:

| Jenis Transaksi | adjusted_by | event_registration_id | reward_redemption_id | reward_redemption_item_id |
| --------------- | ----------- | --------------------- | -------------------- | ------------------------- |
| Earn            | NULL        | Wajib                 | NULL                 | NULL                      |
| Redeem          | NULL        | NULL                  | Wajib                | NULL                      |
| Refund          | NULL        | NULL                  | NULL                 | Wajib                     |
| Adjustment      | Wajib       | NULL                  | NULL                 | NULL                      |

Ketentuan tambahan:

- Setiap transaksi hanya boleh memiliki satu sumber sesuai jenisnya.
- `description` wajib diisi.
- `amount` tidak boleh nol.
- Earn harus memiliki amount positif.
- Redeem harus memiliki amount negatif.
- Refund harus memiliki amount positif.
- Adjustment dapat positif atau negatif.
- `adjusted_by` hanya digunakan untuk Adjustment.

### 5.3 Ketentuan Numerik

Kolom `amount` menggunakan signed BIGINT.

Kolom `balance_before` dan `balance_after` menggunakan BIGINT UNSIGNED.

Batas operasional seluruh nilai poin adalah:

`9,223,372,036,854,775,807`

Ketentuan:

- `balance_before` tidak boleh melebihi batas tersebut.
- `balance_after` tidak boleh melebihi batas tersebut.
- Saldo tidak boleh negatif.
- Nilai Earn, Redeem, Refund, dan Adjustment harus dapat direpresentasikan dalam signed BIGINT.
- Perhitungan saldo harus mencegah overflow dan underflow.

Batas operasional tersebut juga berlaku pada atribut poin di modul lain, termasuk `users.points_balance`, `events.points`, `rewards.points_price`, dan `levels.min_total_points`.

## 6. Relasi Antar Tabel

| Tabel Asal                | Tabel Tujuan          | Relasi                  | Keterangan                                                |
| ------------------------- | --------------------- | ----------------------- | --------------------------------------------------------- |
| `users`                   | `points_transactions` | One-to-Many             | Satu pengguna dapat memiliki banyak transaksi poin.       |
| `users`                   | `points_transactions` | One-to-Many             | Satu Admin dapat melakukan banyak Adjustment.             |
| `event_registrations`     | `points_transactions` | One-to-One untuk Earn   | Satu registrasi hanya dapat menghasilkan satu Earn.       |
| `reward_redemptions`      | `points_transactions` | One-to-One untuk Redeem | Satu transaksi redemption hanya menghasilkan satu Redeem. |
| `reward_redemption_items` | `points_transactions` | One-to-One untuk Refund | Satu item hanya dapat menghasilkan satu Refund.           |

## 7. Constraint dan Aturan Bisnis

### 7.1 Constraint Transaksi

- Setiap transaksi wajib memiliki pengguna.
- Setiap transaksi wajib memiliki jenis.
- Setiap transaksi wajib memiliki amount.
- Amount tidak boleh nol.
- Description wajib diisi.
- Saldo sebelum dan sesudah harus valid.
- Transaksi tidak boleh dihapus untuk memperbaiki kesalahan.

### 7.2 Constraint Earn

- Amount harus positif.
- Sumber harus berasal dari registrasi event.
- Registrasi harus berstatus Completed.
- Satu registrasi hanya dapat menghasilkan satu Earn.
- User transaksi harus sama dengan pemilik registrasi.
- Tidak ada kolom sumber transaksi lainnya yang boleh diisi.

### 7.3 Constraint Redeem

- Amount harus negatif.
- Sumber harus berasal dari transaksi redemption.
- Satu redemption hanya dapat menghasilkan satu Redeem.
- User transaksi harus sama dengan pemilik redemption.
- Besarnya pengurangan harus sesuai total harga snapshot seluruh item.
- Tidak ada kolom sumber transaksi lainnya yang boleh diisi.

### 7.4 Constraint Refund

- Amount harus positif.
- Sumber harus berasal dari item redemption.
- Satu item hanya dapat menghasilkan satu Refund.
- User transaksi harus sama dengan pemilik redemption yang memiliki item tersebut.
- Besarnya Refund harus sama dengan `unit_points_snapshot`.
- Item harus memenuhi syarat pembatalan.
- Tidak ada kolom sumber transaksi lainnya yang boleh diisi.

### 7.5 Constraint Adjustment

- Hanya Admin yang boleh melakukan Adjustment.
- `adjusted_by` wajib diisi.
- Amount dapat positif atau negatif.
- Description wajib menjelaskan penyesuaian.
- Penyesuaian tidak boleh menyebabkan saldo negatif atau melebihi batas operasional.
- Tidak ada kolom sumber transaksi lainnya yang boleh diisi.

### 7.6 Konsistensi Saldo

Setiap transaksi harus memenuhi:

`balance_after = balance_before + amount`

Ketentuan:

- Saldo sebelum transaksi harus sama dengan saldo pengguna saat transaksi dimulai.
- Saldo sesudah transaksi harus sama dengan hasil perhitungan.
- Saldo tidak boleh negatif.
- Saldo tidak boleh melewati batas operasional.
- Setiap perubahan saldo harus memiliki transaksi yang sesuai.

### 7.7 Konsistensi Lifetime Earned Points

Lifetime earned points hanya menghitung transaksi Earn.

Rumus:

`SUM(amount) WHERE type = 'Earn'`

Transaksi lainnya tidak memengaruhi lifetime earned points.

### 7.8 Kepemilikan Sumber Transaksi

Sistem wajib memastikan bahwa sumber transaksi benar-benar dimiliki oleh pengguna yang tercatat pada `user_id`.

Ketentuan:

- Earn: pengguna harus sama dengan pemilik registrasi.
- Redeem: pengguna harus sama dengan pemilik redemption.
- Refund: pengguna harus sama dengan pemilik redemption yang memiliki item tersebut.
- Adjustment: pengguna adalah penerima penyesuaian, sedangkan `adjusted_by` adalah Admin yang melakukannya.

Foreign key biasa tidak cukup untuk memastikan seluruh hubungan kepemilikan tersebut. Pemeriksaan dilakukan oleh aplikasi dalam transaksi database.

## 8. Indeks dan Constraint Tambahan

Indeks yang diperlukan:

| Tabel                 | Kolom         | Tujuan                                             |
| --------------------- | ------------- | -------------------------------------------------- |
| `points_transactions` | `user_id`     | Mempercepat pencarian transaksi pengguna.          |
| `points_transactions` | `type`        | Mempercepat pencarian berdasarkan jenis transaksi. |
| `points_transactions` | `created_at`  | Mendukung pencarian dan pengurutan histori.        |
| `points_transactions` | `adjusted_by` | Mendukung pencarian Adjustment berdasarkan Admin.  |

Unique constraint:

| Tabel                 | Kolom                       | Tujuan                                       |
| --------------------- | --------------------------- | -------------------------------------------- |
| `points_transactions` | `event_registration_id`     | Mencegah Earn ganda untuk satu registrasi.   |
| `points_transactions` | `reward_redemption_id`      | Mencegah Redeem ganda untuk satu redemption. |
| `points_transactions` | `reward_redemption_item_id` | Mencegah Refund ganda untuk satu item.       |

Kolom sumber yang tidak digunakan harus bernilai NULL.

MySQL memperbolehkan beberapa nilai NULL pada unique index sehingga satu kolom sumber dapat digunakan untuk transaksi yang relevan tanpa menghalangi jenis transaksi lainnya.

## 9. Ketentuan Integritas dan Transaksi

### 9.1 Penguncian Saldo

Setiap proses perubahan saldo harus mengunci baris pengguna pada tabel `users`.

Penguncian dilakukan untuk mencegah dua transaksi bersamaan menggunakan saldo yang sama secara tidak konsisten.

### 9.2 Proses Earn

Proses Earn harus memastikan:

- Registrasi sudah Completed.
- Registrasi belum memiliki Earn.
- User memiliki saldo yang valid.
- Penambahan tidak menyebabkan overflow.
- Transaksi dan saldo diperbarui secara atomik.

### 9.3 Proses Redeem

Proses Redeem harus memastikan:

- Saldo mencukupi.
- Sumber redemption valid.
- Redemption belum memiliki transaksi Redeem.
- Total pengurangan sesuai snapshot.
- Saldo baru tidak negatif.
- Transaksi dan saldo diperbarui secara atomik.

### 9.4 Proses Refund

Proses Refund harus memastikan:

- Item memenuhi syarat pembatalan.
- Item belum memiliki Refund.
- Nilai Refund sesuai snapshot.
- Kepemilikan item sesuai pengguna.
- Saldo baru tidak melewati batas operasional.
- Transaksi dan saldo diperbarui secara atomik.

### 9.5 Proses Adjustment

Proses Adjustment harus memastikan:

- Pengguna yang melakukan penyesuaian merupakan Admin.
- Penerima penyesuaian valid.
- Alasan tersedia.
- Saldo baru valid.
- Transaksi dan saldo diperbarui secara atomik.

### 9.6 Rekonsiliasi Saldo

Saldo pada `users.points_balance` merupakan saldo terkini yang digunakan aplikasi.

Saldo tersebut harus dapat direkonsiliasi dengan total seluruh transaksi poin.

Rumus:

`SUM(amount) untuk seluruh transaksi milik pengguna`

Hasil perhitungan harus sama dengan `users.points_balance`.

Rekonsiliasi digunakan untuk mendeteksi ketidaksesuaian data.

### 9.7 Urutan Transaksi

Urutan pencatatan ledger menggunakan `id` transaksi sebagai urutan utama.

`created_at` digunakan untuk menunjukkan waktu transaksi, tetapi tidak dijadikan satu-satunya penentu urutan karena beberapa transaksi dapat memiliki timestamp yang sama.

### 9.8 Histori Transaksi

- Transaksi tidak dihapus.
- Transaksi tidak diubah untuk menggantikan histori lama.
- Kesalahan saldo diperbaiki melalui Adjustment.
- Seluruh perubahan saldo harus dapat ditelusuri melalui ledger.

## 10. Prinsip Normalisasi dan Integritas Data

Modul Points Management menggunakan satu tabel ledger untuk mencatat seluruh perubahan poin.

`points_transactions` menyimpan histori Earn, Redeem, Refund, dan Adjustment.

Saldo terkini disimpan pada `users.points_balance` untuk mempermudah pengambilan saldo tanpa harus menghitung ulang seluruh histori setiap kali dibutuhkan.

Dengan demikian, `users.points_balance` merupakan data saldo terkini yang harus selalu konsisten dengan ledger.

Tidak diperlukan tabel terpisah untuk setiap jenis transaksi.

Sumber transaksi dibedakan melalui atribut foreign key yang sesuai dengan jenis transaksi.

## 11. Ketergantungan Modul

Modul Points Management memiliki ketergantungan dengan:

- **Authentication & Account Management:** Menyimpan saldo terkini pengguna.
- **Event Registration & Participation:** Menyediakan sumber transaksi Earn.
- **Event Management:** Menyediakan nilai poin event.
- **Reward Management:** Menyediakan harga reward dalam poin.
- **Reward Redemption:** Menyediakan sumber transaksi Redeem dan Refund.
- **Level Management:** Menggunakan transaksi Earn untuk menghitung pencapaian level.
- **Badge Management:** Menggunakan transaksi Earn untuk menghitung kriteria badge.

## 12. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
