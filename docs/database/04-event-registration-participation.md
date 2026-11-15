# Event Registration & Participation

## 1. Gambaran Umum

Modul Event Registration & Participation bertanggung jawab mengelola proses pendaftaran pengguna ke event, pengumpulan bukti partisipasi, pemeriksaan bukti, dan penyelesaian partisipasi.

Modul ini menghubungkan pengguna dengan event yang tersedia di platform Terranova.

Setiap pengguna dapat mendaftar ke event yang memenuhi persyaratan pendaftaran. Setelah mengikuti event, pengguna wajib mengirimkan bukti partisipasi agar dapat memperoleh poin.

Modul ini memiliki dua tabel:

1. `event_registrations`
2. `event_attendance_submissions`

## 2. Prinsip Pengelolaan Pendaftaran

### 2.1 Persyaratan Pendaftaran

Pengguna dapat mendaftar ke event jika memenuhi seluruh ketentuan berikut:

- Event berstatus `Published`.
- Waktu pendaftaran belum melewati `registration_deadline`.
- Kuota event masih tersedia jika event memiliki batas kuota.
- Profil pengguna telah memenuhi persyaratan.
- Pengguna belum memiliki pendaftaran aktif untuk event tersebut.
- Jadwal event tidak bertabrakan dengan event lain yang masih aktif diikuti.
- Pengguna belum mencapai batas maksimal pendaftaran untuk event tersebut.

### 2.2 Batas Maksimal Pendaftaran

Setiap pengguna memiliki batas maksimal dua kali pendaftaran untuk satu event.

Ketentuan:

1. Maksimal dua pendaftaran yang dihitung untuk setiap kombinasi pengguna dan event.
2. Pendaftaran yang dibatalkan sendiri oleh pengguna tetap menghabiskan satu jatah.
3. Pendaftaran yang dibatalkan oleh sistem tidak menghabiskan jatah.
4. Pendaftaran berstatus `Completed` menghabiskan satu jatah.
5. Pendaftaran berstatus `Failed` menghabiskan satu jatah.
6. Pendaftaran berstatus `Registered` juga dihitung sebagai satu jatah.
7. Pengguna hanya dapat memiliki satu pendaftaran aktif untuk event yang sama.

Dengan demikian, pembatalan sendiri oleh pengguna tetap dihitung sebagai percobaan pendaftaran, sedangkan pembatalan akibat keputusan sistem tidak dihitung.

Jumlah pendaftaran yang menghabiskan jatah dihitung dari seluruh baris pendaftaran pengguna untuk event tersebut, kecuali baris yang berstatus `Cancelled` dengan `cancellation_source = System`.

Pemeriksaan batas pendaftaran harus dilakukan secara aman terhadap permintaan bersamaan.

### 2.3 Pembatalan Pendaftaran

Pembatalan pendaftaran dibedakan menjadi dua sumber:

- `User`: pembatalan dilakukan oleh pengguna.
- `System`: pembatalan dilakukan oleh sistem, misalnya ketika event dibatalkan Admin.

Ketentuan:

- Pengguna hanya dapat membatalkan pendaftaran miliknya sendiri.
- Pembatalan oleh pengguna hanya diperbolehkan sebelum event dimulai.
- Pembatalan oleh sistem dapat dilakukan ketika event dibatalkan, termasuk jika event sudah dimulai.
- Pembatalan oleh pengguna menghabiskan satu jatah pendaftaran.
- Pembatalan oleh sistem tidak menghabiskan jatah pendaftaran.
- Pendaftaran yang sudah `Completed` atau `Failed` tidak dapat dibatalkan.
- Pendaftaran yang sudah `Cancelled` tidak dapat dibatalkan kembali.

### 2.4 Pendaftaran Aktif

Pendaftaran dianggap aktif jika statusnya `Registered`.

Setiap pengguna hanya boleh memiliki satu pendaftaran aktif untuk event yang sama.

Pendaftaran yang berstatus `Cancelled`, `Completed`, atau `Failed` bukan pendaftaran aktif.

## 3. Prinsip Pengelolaan Partisipasi

### 3.1 Pengumpulan Bukti

Setelah mengikuti event, pengguna wajib mengirimkan bukti partisipasi.

Bukti dikirim melalui gambar atau foto yang disimpan sebagai referensi lokasi file.

Setiap pendaftaran memiliki maksimal tiga kali pengumpulan bukti.

Ketentuan:

- Pengumpulan bukti hanya dapat dilakukan jika pendaftaran berstatus `Registered`.
- Pengumpulan bukti hanya dapat dilakukan mulai dari waktu `start_at`.
- Pengumpulan bukti hanya dapat dilakukan sampai dengan `proof_submission_deadline`.
- Setiap pengiriman bukti menghasilkan satu baris baru.
- Bukti yang sudah dikirim tidak diubah untuk menggantikan pengiriman sebelumnya.
- Nomor percobaan dimulai dari 1 dan maksimal 3.

### 3.2 Pemeriksaan Bukti

Bukti partisipasi diperiksa oleh penyelenggara event:

- Event resmi Terranova diperiksa oleh Admin.
- Event Partner diperiksa oleh Partner pemilik event.

Partner hanya dapat memeriksa bukti partisipasi pada event miliknya sendiri.

Pemeriksa hanya dapat memberikan keputusan terhadap submission yang masih berstatus `Pending`.

### 3.3 Status Pengumpulan Bukti

Status pada `event_attendance_submissions`:

| Status      | Keterangan                                                  |
| ----------- | ----------------------------------------------------------- |
| `Pending`   | Bukti menunggu pemeriksaan.                                 |
| `Approved`  | Bukti disetujui.                                            |
| `Rejected`  | Bukti ditolak.                                              |
| `Cancelled` | Pemeriksaan dibatalkan oleh sistem karena event dibatalkan. |

Status `Cancelled` hanya digunakan ketika event dibatalkan dan submission masih menunggu pemeriksaan.

Bukti yang sudah dikirim tetap disimpan sebagai histori meskipun pemeriksaannya dibatalkan.

### 3.4 Status Pendaftaran

Status pada `event_registrations`:

| Status       | Keterangan                                                          |
| ------------ | ------------------------------------------------------------------- |
| `Registered` | Pengguna berhasil mendaftar dan belum menyelesaikan partisipasi.    |
| `Cancelled`  | Pendaftaran dibatalkan oleh pengguna atau sistem.                   |
| `Completed`  | Bukti partisipasi telah disetujui dan pengguna menyelesaikan event. |
| `Failed`     | Pengguna gagal menyelesaikan persyaratan partisipasi.               |

## 4. Alur Sistem

### 4.1 Proses Pendaftaran Event

1. Pengguna memilih event.
2. Sistem memeriksa kelengkapan profil pengguna.
3. Sistem memeriksa status event.
4. Sistem memeriksa batas waktu pendaftaran.
5. Sistem memeriksa kuota event.
6. Sistem memeriksa jadwal event pengguna.
7. Sistem memeriksa jumlah pendaftaran sebelumnya untuk event tersebut.
8. Sistem memeriksa apakah pengguna sudah memiliki pendaftaran aktif.
9. Jika seluruh persyaratan terpenuhi, sistem membuat pendaftaran baru.
10. Status pendaftaran menjadi `Registered`.

Pemeriksaan dan pembuatan pendaftaran harus dilakukan secara aman terhadap permintaan bersamaan.

### 4.2 Proses Pembatalan oleh Pengguna

1. Pengguna membuka pendaftaran miliknya.
2. Sistem memeriksa status pendaftaran.
3. Sistem memastikan waktu pembatalan masih sebelum `start_at`.
4. Pengguna melakukan pembatalan.
5. Sistem mengubah status menjadi `Cancelled`.
6. Sistem mengisi `cancellation_source` dengan `User`.
7. Sistem mengisi `cancelled_by` dengan ID pengguna.
8. Sistem mencatat waktu pembatalan.
9. Jatah pendaftaran pengguna untuk event tersebut tetap dianggap telah digunakan.

### 4.3 Proses Pembatalan oleh Sistem

Pembatalan oleh sistem dapat terjadi ketika Admin membatalkan event.

Alur:

1. Admin membatalkan event.
2. Sistem mengubah status event menjadi `Cancelled`.
3. Sistem mencari seluruh pendaftaran yang masih berstatus `Registered`.
4. Sistem mengubah seluruh pendaftaran tersebut menjadi `Cancelled`.
5. Sistem mengisi `cancellation_source` dengan `System`.
6. Sistem mengisi `cancelled_by` dengan NULL.
7. Sistem mencatat waktu pembatalan.
8. Submission yang masih `Pending` diubah menjadi `Cancelled`.
9. Submission yang sudah `Approved` atau `Rejected` tetap dipertahankan.
10. Pembatalan tidak menghabiskan jatah pendaftaran pengguna.
11. Tidak ada transaksi Earn yang dibuat untuk pendaftaran yang dibatalkan.

Proses pembatalan event, pendaftaran aktif, dan submission yang masih menunggu pemeriksaan harus dijalankan secara konsisten.

### 4.4 Proses Pengumpulan Bukti

1. Pengguna mengikuti event.
2. Pengguna mengirimkan bukti mulai dari waktu `start_at` hingga `proof_submission_deadline`.
3. Sistem memeriksa status event.
4. Sistem memeriksa status pendaftaran.
5. Sistem memeriksa batas waktu pengumpulan.
6. Sistem menghitung jumlah pengumpulan bukti sebelumnya.
7. Jika jumlahnya belum mencapai tiga, sistem menerima bukti baru.
8. Sistem menentukan nomor percobaan berikutnya.
9. Sistem menyimpan bukti dengan status `Pending`.

Pengguna tidak dapat mengirimkan bukti jika event sudah dibatalkan atau pendaftarannya tidak lagi berstatus `Registered`.

### 4.5 Proses Pemeriksaan Bukti

1. Admin atau Partner membuka bukti yang menunggu pemeriksaan.
2. Sistem memeriksa kewenangan pemeriksa.
3. Pemeriksa memeriksa bukti partisipasi.
4. Pemeriksa menyetujui atau menolak bukti.
5. Sistem mengisi `reviewed_by`.
6. Sistem mengisi `reviewed_at`.
7. Sistem memperbarui status submission.

Jika bukti disetujui:

- Status submission menjadi `Approved`.
- Status pendaftaran menjadi `Completed`.
- Sistem membuat transaksi Earn.
- Pengguna memperoleh poin sesuai nilai poin event.
- Sistem mengevaluasi kenaikan level dan pencapaian badge jika memenuhi kriteria.

Jika bukti ditolak:

- Status submission menjadi `Rejected`.
- Sistem menyimpan alasan penolakan.
- Pengguna dapat mengirimkan bukti kembali jika masih memiliki jatah pengumpulan dan tenggat belum berakhir.
- Jika sudah mencapai tiga kali penolakan, pendaftaran menjadi `Failed`.

### 4.6 Proses Kegagalan Partisipasi

Pendaftaran berubah menjadi `Failed` jika:

1. Pengguna telah menggunakan tiga kali pengumpulan bukti dan seluruhnya ditolak.
2. Batas pengumpulan bukti telah berakhir dan tidak terdapat submission yang disetujui maupun submission yang masih menunggu pemeriksaan.

Jika batas pengumpulan bukti telah berakhir sementara masih terdapat submission `Pending`, sistem tidak langsung mengubah pendaftaran menjadi `Failed`.

Submission yang masih `Pending` harus diselesaikan melalui pemeriksaan terlebih dahulu.

Jika seluruh submission yang masih `Pending` kemudian ditolak dan tidak ada lagi kesempatan pengumpulan bukti, pendaftaran berubah menjadi `Failed`.

Pendaftaran yang telah `Failed` tidak dapat mengirimkan bukti tambahan.

## 5. Daftar Tabel

| No. | Nama Tabel                     | Fungsi                                                        |
| --- | ------------------------------ | ------------------------------------------------------------- |
| 1   | `event_registrations`          | Menyimpan data pendaftaran pengguna ke event.                 |
| 2   | `event_attendance_submissions` | Menyimpan seluruh bukti partisipasi dan hasil pemeriksaannya. |

## 6. Struktur Tabel

### 6.1 Tabel `event_registrations`

**Fungsi:** Menyimpan pendaftaran pengguna ke event.

Struktur atribut:

```text
event_registrations
-------------------
id                  BIGINT UNSIGNED     PK
user_id             BIGINT UNSIGNED     NOT NULL, FK
event_id            BIGINT UNSIGNED     NOT NULL, FK
status              VARCHAR(20)         NOT NULL
active_flag         TINYINT             GENERATED, NULL
cancellation_source VARCHAR(20)         NULL
cancelled_by        BIGINT UNSIGNED     NULL, FK
cancelled_at        TIMESTAMP           NULL
cancellation_reason TEXT                NULL
created_at          TIMESTAMP           NOT NULL
updated_at          TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `user_id` → `users.id`
- `event_id` → `events.id`
- `cancelled_by` → `users.id`

**Unique Constraint:**

- `(user_id, event_id, active_flag)`

**Penjelasan atribut:**

| Atribut               | Keterangan                                                                              |
| --------------------- | --------------------------------------------------------------------------------------- |
| `id`                  | Identitas unik pendaftaran.                                                             |
| `user_id`             | Pengguna yang mendaftar.                                                                |
| `event_id`            | Event yang diikuti.                                                                     |
| `status`              | Status pendaftaran.                                                                     |
| `active_flag`         | Generated column untuk menjamin maksimal satu pendaftaran aktif per pengguna dan event. |
| `cancellation_source` | Sumber pembatalan pendaftaran.                                                          |
| `cancelled_by`        | Pengguna yang melakukan pembatalan. NULL jika pembatalan dilakukan sistem.              |
| `cancelled_at`        | Waktu pembatalan.                                                                       |
| `cancellation_reason` | Alasan pembatalan jika tersedia.                                                        |
| `created_at`          | Waktu pendaftaran dibuat.                                                               |
| `updated_at`          | Waktu terakhir pendaftaran diperbarui.                                                  |

**Ketentuan `active_flag`:**

- Jika `status = Registered`, nilai `active_flag` adalah 1.
- Jika status selain `Registered`, nilai `active_flag` adalah NULL.

Unique constraint `(user_id, event_id, active_flag)` memastikan hanya terdapat satu pendaftaran aktif untuk setiap kombinasi pengguna dan event.

### 6.2 Tabel `event_attendance_submissions`

**Fungsi:** Menyimpan seluruh bukti partisipasi yang dikirimkan pengguna beserta hasil pemeriksaannya.

Struktur atribut:

```text
event_attendance_submissions
-----------------------------
id                  BIGINT UNSIGNED     PK
registration_id     BIGINT UNSIGNED     NOT NULL, FK
attempt_number      TINYINT UNSIGNED    NOT NULL
proof_image         VARCHAR(255)        NOT NULL
status              VARCHAR(20)         NOT NULL
pending_flag        TINYINT             GENERATED, NULL
approved_flag       TINYINT             GENERATED, NULL
reviewed_by         BIGINT UNSIGNED     NULL, FK
reviewed_at         TIMESTAMP           NULL
rejection_reason    TEXT                NULL
created_at          TIMESTAMP           NOT NULL
```

**Primary Key:**

- `id`

**Foreign Key:**

- `registration_id` → `event_registrations.id`
- `reviewed_by` → `users.id`

**Unique Constraint:**

- `(registration_id, attempt_number)`
- `(registration_id, pending_flag)`
- `(registration_id, approved_flag)`

**Penjelasan atribut:**

| Atribut            | Keterangan                                                                 |
| ------------------ | -------------------------------------------------------------------------- |
| `id`               | Identitas unik pengumpulan bukti.                                          |
| `registration_id`  | Pendaftaran event yang terkait dengan bukti.                               |
| `attempt_number`   | Nomor percobaan pengumpulan bukti.                                         |
| `proof_image`      | Referensi file gambar bukti partisipasi.                                   |
| `status`           | Status pemeriksaan bukti.                                                  |
| `pending_flag`     | Generated column untuk membatasi satu submission Pending per pendaftaran.  |
| `approved_flag`    | Generated column untuk membatasi satu submission Approved per pendaftaran. |
| `reviewed_by`      | Admin atau Partner yang memeriksa bukti.                                   |
| `reviewed_at`      | Waktu pemeriksaan dilakukan.                                               |
| `rejection_reason` | Alasan penolakan bukti.                                                    |
| `created_at`       | Waktu bukti dikirimkan.                                                    |

**Ketentuan `attempt_number`:**

- Dimulai dari 1.
- Maksimal bernilai 3.
- Setiap nomor percobaan hanya dapat digunakan satu kali untuk satu pendaftaran.
- Nomor percobaan tidak boleh digunakan kembali setelah submission ditolak atau dibatalkan.

**Ketentuan `pending_flag`:**

- Jika `status = Pending`, nilai `pending_flag` adalah 1.
- Jika status selain `Pending`, nilai `pending_flag` adalah NULL.

**Ketentuan `approved_flag`:**

- Jika `status = Approved`, nilai `approved_flag` adalah 1.
- Jika status selain `Approved`, nilai `approved_flag` adalah NULL.

Unique constraint memungkinkan beberapa submission dengan status `Rejected` atau `Cancelled`, tetapi hanya satu submission `Pending` dan satu submission `Approved` untuk setiap pendaftaran.

## 7. Relasi Antar Tabel

| Tabel Asal            | Tabel Tujuan                   | Relasi      | Keterangan                                                                  |
| --------------------- | ------------------------------ | ----------- | --------------------------------------------------------------------------- |
| `users`               | `event_registrations`          | One-to-Many | Satu pengguna dapat memiliki banyak pendaftaran event.                      |
| `events`              | `event_registrations`          | One-to-Many | Satu event dapat memiliki banyak pendaftaran.                               |
| `event_registrations` | `event_attendance_submissions` | One-to-Many | Satu pendaftaran dapat memiliki maksimal tiga pengumpulan bukti.            |
| `users`               | `event_attendance_submissions` | One-to-Many | Satu Admin atau Partner dapat memeriksa banyak bukti melalui `reviewed_by`. |

## 8. Constraint dan Aturan Bisnis

### 8.1 Constraint Pendaftaran

1. Setiap pendaftaran wajib memiliki pengguna.
2. Setiap pendaftaran wajib memiliki event.
3. Satu pengguna hanya dapat memiliki satu pendaftaran aktif untuk event yang sama.
4. Setiap pendaftaran harus memiliki status yang valid.
5. Setiap pengguna maksimal memiliki dua pendaftaran yang dihitung untuk event yang sama.
6. Pembatalan oleh pengguna menghabiskan jatah pendaftaran.
7. Pembatalan oleh sistem tidak menghabiskan jatah pendaftaran.
8. Pendaftaran yang `Completed` atau `Failed` menghabiskan jatah pendaftaran.
9. Pendaftaran `Registered` menghabiskan satu jatah.
10. Pendaftaran `Cancelled` yang dibatalkan oleh pengguna tetap dihitung dalam batas dua kali pendaftaran.

### 8.2 Constraint Pembatalan

Jika status pendaftaran adalah `Cancelled`:

- `cancellation_source` wajib diisi.
- `cancelled_at` wajib diisi.

Jika `cancellation_source = User`:

- `cancelled_by` wajib diisi.
- `cancelled_by` harus sama dengan `user_id`.
- Pembatalan hanya boleh dilakukan sebelum event dimulai.

Jika `cancellation_source = System`:

- `cancelled_by` harus NULL.
- Pembatalan dilakukan melalui proses sistem.

Jika status pendaftaran bukan `Cancelled`:

- `cancellation_source` harus NULL.
- `cancelled_by` harus NULL.
- `cancelled_at` harus NULL.
- `cancellation_reason` harus NULL.

### 8.3 Constraint Pengumpulan Bukti

1. Setiap bukti harus mengacu pada pendaftaran yang valid.
2. Setiap bukti wajib memiliki gambar.
3. Nomor percobaan dimulai dari 1.
4. Nomor percobaan maksimal 3.
5. Nomor percobaan tidak boleh duplikat dalam pendaftaran yang sama.
6. Setiap submission memiliki status yang valid.
7. Setiap submission yang sudah dikirimkan tetap disimpan sebagai histori.
8. Setiap pendaftaran hanya boleh memiliki satu submission `Pending`.
9. Setiap pendaftaran hanya boleh memiliki satu submission `Approved`.

### 8.4 Constraint Pemeriksaan Bukti

Jika status submission adalah `Pending`:

- `reviewed_by` harus NULL.
- `reviewed_at` harus NULL.
- `rejection_reason` harus NULL.

Jika status submission adalah `Approved`:

- `reviewed_by` wajib diisi.
- `reviewed_at` wajib diisi.
- `rejection_reason` harus NULL.

Jika status submission adalah `Rejected`:

- `reviewed_by` wajib diisi.
- `reviewed_at` wajib diisi.
- `rejection_reason` wajib diisi.

Jika status submission adalah `Cancelled`:

- `reviewed_by` harus NULL.
- `reviewed_at` harus NULL.
- `rejection_reason` harus NULL.
- Status ini hanya boleh ditetapkan oleh sistem ketika event dibatalkan.

### 8.5 Aturan Kewenangan Pemeriksa

- Bukti event resmi Terranova diperiksa oleh Admin.
- Bukti event Partner diperiksa oleh Partner pemilik event.
- Partner tidak dapat memeriksa bukti event milik Partner lain.
- Pengguna tidak dapat memeriksa bukti partisipasinya sendiri.
- Pemeriksa hanya dapat memeriksa submission berstatus `Pending`.

Pemeriksaan kepemilikan event dan kewenangan pemeriksa dilakukan melalui validasi sistem.

### 8.6 Aturan Status Pendaftaran

Transisi status pendaftaran:

| Status Awal | Status Tujuan | Kondisi                                 |
| ----------- | ------------- | --------------------------------------- |
| -           | Registered    | Pendaftaran berhasil dibuat.            |
| Registered  | Cancelled     | Dibatalkan oleh User atau System.       |
| Registered  | Completed     | Bukti partisipasi disetujui.            |
| Registered  | Failed        | Persyaratan partisipasi gagal dipenuhi. |

Status `Cancelled`, `Completed`, dan `Failed` merupakan status akhir.

Pendaftaran yang sudah mencapai status akhir tidak dapat diaktifkan kembali.

Jika pengguna masih memiliki jatah pendaftaran, pengguna harus membuat pendaftaran baru.

### 8.7 Aturan Status Submission

Transisi status submission:

| Status Awal | Status Tujuan | Kondisi                       |
| ----------- | ------------- | ----------------------------- |
| -           | Pending       | Bukti baru dikirimkan.        |
| Pending     | Approved      | Bukti disetujui pemeriksa.    |
| Pending     | Rejected      | Bukti ditolak pemeriksa.      |
| Pending     | Cancelled     | Event dibatalkan oleh sistem. |

Submission yang sudah `Approved`, `Rejected`, atau `Cancelled` tidak dapat diubah kembali.

Jika pengguna mengirimkan bukti baru, sistem membuat baris submission baru dengan nomor percobaan berikutnya.

### 8.8 Aturan Bentrok Jadwal

Pengguna tidak dapat memiliki dua pendaftaran aktif pada event dengan jadwal yang saling bertabrakan.

Pendaftaran baru harus diperiksa terhadap seluruh event lain yang masih berstatus `Registered`.

Pemeriksaan menggunakan rentang:

- `start_at`
- `end_at`

Dua event dianggap bertabrakan jika:

`new_event.start_at < existing_event.end_at`

dan

`new_event.end_at > existing_event.start_at`

Pendaftaran event yang sudah dibatalkan, diselesaikan, atau gagal tidak menjadi penghalang jadwal untuk pendaftaran baru.

### 8.9 Aturan Tenggat Pengumpulan dan Pemeriksaan

1. Pengguna hanya dapat mengirimkan submission sampai `proof_submission_deadline`.
2. Submission yang sudah dikirim sebelum tenggat tetap dapat diperiksa setelah tenggat.
3. Jika masih ada submission `Pending`, sistem tidak boleh langsung mengubah pendaftaran menjadi `Failed`.
4. Jika submission `Pending` disetujui, pendaftaran menjadi `Completed`.
5. Jika submission `Pending` ditolak dan masih terdapat jatah percobaan serta tenggat belum berakhir, pengguna dapat mengirimkan bukti berikutnya.
6. Jika submission ditolak setelah tenggat berakhir dan tidak ada submission lain yang masih `Pending` atau `Approved`, pendaftaran menjadi `Failed`.
7. Jika seluruh tiga submission ditolak, pendaftaran langsung menjadi `Failed`.
8. Jika tenggat berakhir tanpa submission `Pending` atau `Approved`, pendaftaran menjadi `Failed`.

### 8.10 Aturan Pembatalan Event

Ketika event dibatalkan:

- Event berubah menjadi `Cancelled`.
- Seluruh pendaftaran yang masih `Registered` berubah menjadi `Cancelled`.
- Sumber pembatalan pendaftaran menjadi `System`.
- Submission yang masih `Pending` berubah menjadi `Cancelled`.
- Submission yang sudah `Approved` atau `Rejected` tetap dipertahankan.
- Tidak ada transaksi Earn yang dibuat untuk pendaftaran yang dibatalkan.
- Jatah pendaftaran pengguna tidak dikonsumsi oleh pembatalan sistem.

Proses ini harus dijalankan secara atomik atau melalui mekanisme pemrosesan yang menjamin seluruh perubahan akhirnya konsisten dan tidak ada proses pemeriksaan yang menyetujui submission setelah event dibatalkan.

## 9. Ketentuan Integritas dan Transaksi

### 9.1 Konsistensi Pendaftaran

Pembuatan pendaftaran harus dilakukan dengan memeriksa:

1. Status event.
2. Batas pendaftaran.
3. Kuota event.
4. Kelengkapan profil pengguna.
5. Jumlah pendaftaran yang telah dihitung.
6. Pendaftaran aktif.
7. Bentrok jadwal.

Pemeriksaan dan pembuatan pendaftaran harus dilakukan secara konsisten untuk mencegah pendaftaran ganda atau melebihi kuota.

### 9.2 Konsistensi Batas Dua Kali Pendaftaran

Pemeriksaan jumlah pendaftaran harus aman terhadap permintaan bersamaan.

Sistem harus mengunci baris pengguna yang relevan sebelum menghitung jatah pendaftaran dan membuat pendaftaran baru.

Penguncian tersebut membuat permintaan pendaftaran lain untuk pengguna yang sama harus menunggu sampai transaksi sebelumnya selesai.

Pendaftaran yang dibatalkan oleh sistem tidak dihitung dalam batas dua kali pendaftaran.

Pendaftaran yang dibatalkan pengguna, berstatus `Registered`, `Completed`, atau `Failed` tetap dihitung.

### 9.3 Konsistensi Kuota Event

Pemeriksaan kuota harus dilakukan secara transaksional.

Sistem harus mengunci baris event sebelum menghitung pendaftaran aktif dan membuat pendaftaran baru.

Dengan demikian, dua pengguna tidak dapat mengambil kuota terakhir secara bersamaan.

Jumlah peserta aktif dihitung dari pendaftaran yang berstatus `Registered`.

### 9.4 Konsistensi Pengumpulan Bukti

Pengumpulan bukti harus dilakukan dengan:

1. Mengunci data pendaftaran.
2. Memastikan status pendaftaran masih `Registered`.
3. Memastikan event belum dibatalkan.
4. Memastikan waktu pengumpulan masih diperbolehkan.
5. Menghitung jumlah percobaan sebelumnya.
6. Memastikan belum mencapai tiga percobaan.
7. Menentukan nomor percobaan berikutnya.
8. Membuat submission baru.

Dengan penguncian tersebut, dua permintaan pengumpulan bukti bersamaan tidak dapat menggunakan nomor percobaan yang sama.

### 9.5 Konsistensi Pemeriksaan Bukti

Pemeriksaan submission harus mengunci data submission dan pendaftaran terkait.

Sebelum memproses hasil pemeriksaan, sistem harus memastikan:

- Submission masih `Pending`.
- Pendaftaran masih `Registered`.
- Event belum dibatalkan.
- Belum ada submission `Approved` untuk pendaftaran tersebut.

Jika bukti disetujui, proses berikut harus dilakukan secara atomik:

1. Mengubah submission menjadi `Approved`.
2. Mengisi `reviewed_by`.
3. Mengisi `reviewed_at`.
4. Mengubah pendaftaran menjadi `Completed`.
5. Membuat transaksi Earn.
6. Memperbarui saldo poin pengguna.
7. Memeriksa kenaikan level jika memenuhi syarat.
8. Mengevaluasi kriteria badge jika relevan.

Jika salah satu proses gagal, perubahan harus di-rollback.

Setiap pendaftaran hanya boleh menghasilkan satu transaksi Earn.

### 9.6 Konsistensi Kegagalan Partisipasi

Penetapan status `Failed` harus dilakukan dengan memastikan:

- Pendaftaran masih `Registered`.
- Tidak ada submission `Pending`.
- Tidak ada submission `Approved`.
- Tenggat telah berakhir atau seluruh tiga percobaan telah ditolak.

Penetapan kegagalan tidak boleh dilakukan jika submission masih menunggu pemeriksaan.

### 9.7 Konsistensi Pembatalan Event

Ketika event dibatalkan:

- Sistem harus mencegah pengiriman bukti baru.
- Sistem harus mencegah pemeriksaan yang menghasilkan persetujuan baru.
- Seluruh pendaftaran aktif harus dibatalkan.
- Seluruh submission yang masih `Pending` harus dibatalkan.
- Tidak boleh ada transaksi Earn yang dibuat dari pendaftaran yang dibatalkan.

Proses pembatalan harus menggunakan transaksi atau mekanisme pemrosesan yang menjamin konsistensi seluruh data terkait.

## 10. Indeks dan Constraint Tambahan

Indeks yang diperlukan:

| Tabel                          | Kolom               | Tujuan                                                 |
| ------------------------------ | ------------------- | ------------------------------------------------------ |
| `event_registrations`          | `user_id`           | Mempercepat pencarian pendaftaran pengguna.            |
| `event_registrations`          | `event_id`          | Mempercepat pencarian peserta event.                   |
| `event_registrations`          | `status`            | Mempercepat pencarian pendaftaran berdasarkan status.  |
| `event_registrations`          | `user_id, event_id` | Mendukung pemeriksaan riwayat pendaftaran.             |
| `event_attendance_submissions` | `registration_id`   | Mempercepat pencarian bukti berdasarkan pendaftaran.   |
| `event_attendance_submissions` | `status`            | Mempercepat pencarian bukti yang menunggu pemeriksaan. |
| `event_attendance_submissions` | `reviewed_by`       | Mempercepat pencarian bukti berdasarkan pemeriksa.     |

Unique constraint:

| Tabel                          | Kolom                             | Tujuan                                              |
| ------------------------------ | --------------------------------- | --------------------------------------------------- |
| `event_registrations`          | `user_id, event_id, active_flag`  | Mencegah pendaftaran aktif ganda.                   |
| `event_attendance_submissions` | `registration_id, attempt_number` | Mencegah nomor percobaan bukti duplikat.            |
| `event_attendance_submissions` | `registration_id, pending_flag`   | Membatasi satu submission Pending per pendaftaran.  |
| `event_attendance_submissions` | `registration_id, approved_flag`  | Membatasi satu submission Approved per pendaftaran. |

## 11. Prinsip Normalisasi dan Integritas Data

Modul Event Registration & Participation memisahkan pendaftaran event dan pengumpulan bukti partisipasi.

Pemisahan dilakukan karena satu pendaftaran dapat memiliki beberapa pengumpulan bukti.

`event_registrations` menyimpan hubungan pengguna dengan event serta status pendaftarannya.

`event_attendance_submissions` menyimpan setiap bukti yang dikirimkan dan hasil pemeriksaannya.

Informasi event tidak disalin ke tabel pendaftaran karena sudah tersedia melalui relasi ke tabel `events`.

Informasi pengguna juga tidak disalin karena tersedia melalui relasi ke tabel `users`.

Setiap pengumpulan bukti tetap disimpan sebagai histori sehingga sistem dapat menelusuri seluruh percobaan pengguna.

Generated columns digunakan untuk menjaga aturan satu submission `Pending` dan satu submission `Approved` per pendaftaran tanpa memerlukan tabel tambahan.

## 12. Ketergantungan Modul

Modul Event Registration & Participation memiliki ketergantungan dengan:

- **Authentication & Account Management:** Menyediakan identitas pengguna dan Admin.
- **User Profile & Partner Profile:** Menyediakan informasi profil pengguna yang diperlukan sebelum pendaftaran.
- **Event Management:** Menyediakan informasi event, status, jadwal, kuota, dan penyelenggara.
- **Points Management:** Mencatat transaksi Earn setelah bukti partisipasi disetujui.
- **Level Management:** Mengevaluasi kenaikan level berdasarkan transaksi Earn.
- **Badge Management:** Mengevaluasi kriteria badge setelah penyelesaian event.

## 13. Teknologi Database

| Komponen       | Teknologi           |
| -------------- | ------------------- |
| DBMS           | MySQL               |
| Versi          | MySQL 9.7           |
| Storage Engine | InnoDB              |
| Character Set  | utf8mb4             |
| Collation      | utf8mb4_0900_ai_ci  |
| Model Database | Relational Database |
