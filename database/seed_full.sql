-- =============================================================================
-- Terranova Full Database Seeder (seed_full.sql)
-- File gabungan dari seluruh seeder modular di folder database/seeders/
-- biar bisa langsung di-copy-paste ke tab SQL phpMyAdmin atau di-import sekali jalan.
-- Aman dijalankan berulang kali (idempoten).
-- =============================================================================

SET NAMES utf8mb4;
SET time_zone = '+00:00';
START TRANSACTION;

-- =============================================================================
-- Bagian 1: 001_seed_roles_and_account_types.sql
-- Master data untuk `roles` dan `account_role_types`
-- =============================================================================

INSERT IGNORE INTO `roles` (`name`, `description`) VALUES
('User', 'Pengguna masyarakat yang mengikuti aksi lingkungan, mengumpulkan poin, dan menukar reward.'),
('Partner', 'Mitra bisnis terverifikasi yang dapat mengajukan kegiatan dan katalog reward.'),
('Admin', 'Pengelola platform Terranova.');

INSERT IGNORE INTO `account_role_types` (`account_type`, `role_id`)
SELECT 'personal', `id` FROM `roles` WHERE `name` = 'User';

INSERT IGNORE INTO `account_role_types` (`account_type`, `role_id`)
SELECT 'business', `id` FROM `roles` WHERE `name` = 'User';

INSERT IGNORE INTO `account_role_types` (`account_type`, `role_id`)
SELECT 'business', `id` FROM `roles` WHERE `name` = 'Partner';

INSERT IGNORE INTO `account_role_types` (`account_type`, `role_id`)
SELECT 'admin', `id` FROM `roles` WHERE `name` = 'Admin';

-- =============================================================================
-- Bagian 2: 002_seed_levels.sql
-- Data bawaan tabel `levels` (Level 1 aktif dengan min_total_points = 0 wajib ada buat user baru)
-- =============================================================================

INSERT INTO `levels` (`id`, `name`, `description`, `image`, `min_total_points`, `is_active`) VALUES
(1, 'Tunas Hijau', 'Langkah awal relawan baru dalam memulai kebiasaan peduli lingkungan.', 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=400&q=80', 0, 1),
(2, 'Sahabat Alam', 'Aktif berpartisipasi dalam aksi nyata dan menjaga kelestarian sekitar.', 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80', 200, 1)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `description` = VALUES(`description`),
    `image` = VALUES(`image`),
    `min_total_points` = VALUES(`min_total_points`),
    `is_active` = VALUES(`is_active`);

-- =============================================================================
-- Bagian 3: 001_seed_users.sql
-- Catatan: Akun pengguna Terranova dibuat melalui alur registrasi passwordless Email OTP.
-- =============================================================================

SELECT 1;

-- =============================================================================
-- Bagian 4: 003_seed_admin_user.sql
-- Akun default Admin Terranova (muhammadreffyy@gmail.com)
-- =============================================================================

SET @admin_email = 'muhammadreffyy@gmail.com';

-- 1. Buat akun default Admin di tabel `users`
INSERT IGNORE INTO `users` (
    `email`,
    `phone_number`,
    `role_id`,
    `account_type`,
    `email_verified_at`,
    `points_balance`,
    `level_id`,
    `created_at`,
    `updated_at`
)
SELECT
    (@admin_email COLLATE utf8mb4_unicode_ci),
    NULL,
    `role`.`id`,
    'admin',
    NOW(),
    0,
    `initial_level`.`id`,
    NOW(),
    NOW()
FROM `roles` AS `role`
CROSS JOIN (
    SELECT `id`
    FROM `levels`
    WHERE `min_total_points` = 0 AND `is_active` = 1
    ORDER BY `id` ASC
    LIMIT 1
) AS `initial_level`
WHERE `role`.`name` = 'Admin'
LIMIT 1;

-- 2. Buat profil default Admin di tabel `user_profiles`
INSERT IGNORE INTO `user_profiles` (
    `user_id`,
    `full_name`,
    `profile_photo`,
    `created_at`,
    `updated_at`
)
SELECT
    `admin_user`.`id`,
    'Admin Terranova',
    NULL,
    NOW(),
    NOW()
FROM `users` AS `admin_user`
WHERE `admin_user`.`email` = (@admin_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

-- 3. Catat histori pencapaian awal Level 1 di tabel `user_level_histories`
INSERT IGNORE INTO `user_level_histories` (
    `user_id`,
    `level_id`,
    `source_points_transaction_id`,
    `achieved_at`
)
SELECT
    `admin_user`.`id`,
    `admin_user`.`level_id`,
    NULL,
    NOW()
FROM `users` AS `admin_user`
WHERE `admin_user`.`email` = (@admin_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

-- =============================================================================
-- Bagian 5: 004_seed_lecturer_demo_accounts.sql
-- Akun demo dosen (ivanjaya@usu.ac.id) buat ketiga role: Admin, Partner, dan Volunteer
-- =============================================================================

SET @demo_admin_email     = 'ivanjaya+admin@usu.ac.id';
SET @demo_partner_email   = 'ivanjaya+partner@usu.ac.id';
SET @demo_volunteer_email = 'ivanjaya+volunteer@usu.ac.id';
SET @main_admin_email     = 'muhammadreffyy@gmail.com';

-- 1. Akun Admin Demo (ivanjaya+admin@usu.ac.id)
INSERT IGNORE INTO `users` (
    `email`,
    `phone_number`,
    `role_id`,
    `account_type`,
    `email_verified_at`,
    `points_balance`,
    `level_id`,
    `created_at`,
    `updated_at`
)
SELECT
    (@demo_admin_email COLLATE utf8mb4_unicode_ci),
    NULL,
    `role`.`id`,
    'admin',
    NOW(),
    0,
    `initial_level`.`id`,
    NOW(),
    NOW()
FROM `roles` AS `role`
CROSS JOIN (
    SELECT `id`
    FROM `levels`
    WHERE `min_total_points` = 0 AND `is_active` = 1
    ORDER BY `id` ASC
    LIMIT 1
) AS `initial_level`
WHERE `role`.`name` = 'Admin'
LIMIT 1;

INSERT INTO `user_profiles` (
    `user_id`,
    `full_name`,
    `profile_photo`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'Ivan Jaya (Admin Demo)',
    NULL,
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@demo_admin_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `full_name`  = VALUES(`full_name`),
    `updated_at` = NOW();

INSERT IGNORE INTO `user_level_histories` (
    `user_id`,
    `level_id`,
    `source_points_transaction_id`,
    `achieved_at`
)
SELECT
    `u`.`id`,
    `u`.`level_id`,
    NULL,
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@demo_admin_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

-- 2. Akun Partner Demo (ivanjaya+partner@usu.ac.id)
INSERT IGNORE INTO `users` (
    `email`,
    `phone_number`,
    `role_id`,
    `account_type`,
    `email_verified_at`,
    `points_balance`,
    `level_id`,
    `created_at`,
    `updated_at`
)
SELECT
    (@demo_partner_email COLLATE utf8mb4_unicode_ci),
    '081260001122',
    `role`.`id`,
    'business',
    NOW(),
    0,
    `initial_level`.`id`,
    NOW(),
    NOW()
FROM `roles` AS `role`
CROSS JOIN (
    SELECT `id`
    FROM `levels`
    WHERE `min_total_points` = 0 AND `is_active` = 1
    ORDER BY `id` ASC
    LIMIT 1
) AS `initial_level`
WHERE `role`.`name` = 'Partner'
LIMIT 1;

INSERT INTO `user_profiles` (
    `user_id`,
    `full_name`,
    `profile_photo`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'Ivan Jaya (Mitra Demo)',
    NULL,
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@demo_partner_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `full_name`  = VALUES(`full_name`),
    `updated_at` = NOW();

INSERT INTO `partner_profiles` (
    `user_id`,
    `business_name`,
    `description`,
    `logo`,
    `address`,
    `village`,
    `district`,
    `city`,
    `province`,
    `postal_code`,
    `website_url`,
    `social_media_url`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'Komunitas Hijau USU Lestari',
    'Komunitas penggerak aksi pelestarian lingkungan, edukasi daur ulang, dan penghijauan kawasan kampus serta pesisir Sumatera Utara.',
    'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=600&q=80',
    'Jl. Dr. T. Mansur No. 9, Kampus Padang Bulan',
    'Padang Bulan',
    'Medan Baru',
    'Medan',
    'Sumatera Utara',
    '20155',
    'https://usu.ac.id',
    'https://instagram.com/komunitashijau.usu',
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@demo_partner_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `business_name`    = VALUES(`business_name`),
    `description`      = VALUES(`description`),
    `logo`             = VALUES(`logo`),
    `address`          = VALUES(`address`),
    `village`          = VALUES(`village`),
    `district`         = VALUES(`district`),
    `city`             = VALUES(`city`),
    `province`         = VALUES(`province`),
    `postal_code`      = VALUES(`postal_code`),
    `website_url`      = VALUES(`website_url`),
    `social_media_url` = VALUES(`social_media_url`),
    `updated_at`       = NOW();

-- Catat pengajuan mitra sudah Approved supaya status onboarding langsung lolos saat demo
INSERT INTO `partner_applications` (
    `user_id`,
    `status`,
    `reviewed_by`,
    `reviewed_at`,
    `rejection_reason`,
    `created_at`,
    `updated_at`
)
SELECT
    `partner_user`.`id`,
    'Approved',
    `reviewer`.`id`,
    NOW(),
    NULL,
    NOW(),
    NOW()
FROM `users` AS `partner_user`
INNER JOIN `users` AS `reviewer`
    ON `reviewer`.`email` = (@main_admin_email COLLATE utf8mb4_unicode_ci)
WHERE `partner_user`.`email` = (@demo_partner_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1
      FROM `partner_applications` AS `pa`
      WHERE `pa`.`user_id` = `partner_user`.`id`
        AND `pa`.`status` = 'Approved'
  )
LIMIT 1;

INSERT IGNORE INTO `user_level_histories` (
    `user_id`,
    `level_id`,
    `source_points_transaction_id`,
    `achieved_at`
)
SELECT
    `u`.`id`,
    `u`.`level_id`,
    NULL,
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@demo_partner_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

-- 3. Akun Volunteer Demo (ivanjaya+volunteer@usu.ac.id)
INSERT IGNORE INTO `users` (
    `email`,
    `phone_number`,
    `role_id`,
    `account_type`,
    `email_verified_at`,
    `points_balance`,
    `level_id`,
    `created_at`,
    `updated_at`
)
SELECT
    (@demo_volunteer_email COLLATE utf8mb4_unicode_ci),
    '081234567890',
    `role`.`id`,
    'personal',
    NOW(),
    0,
    `initial_level`.`id`,
    NOW(),
    NOW()
FROM `roles` AS `role`
CROSS JOIN (
    SELECT `id`
    FROM `levels`
    WHERE `min_total_points` = 0 AND `is_active` = 1
    ORDER BY `id` ASC
    LIMIT 1
) AS `initial_level`
WHERE `role`.`name` = 'User'
LIMIT 1;

INSERT INTO `user_profiles` (
    `user_id`,
    `full_name`,
    `profile_photo`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'Ivan Jaya (Relawan Demo)',
    'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=400&q=80',
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@demo_volunteer_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `full_name`     = VALUES(`full_name`),
    `profile_photo` = VALUES(`profile_photo`),
    `updated_at`    = NOW();

INSERT IGNORE INTO `user_level_histories` (
    `user_id`,
    `level_id`,
    `source_points_transaction_id`,
    `achieved_at`
)
SELECT
    `u`.`id`,
    `u`.`level_id`,
    NULL,
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@demo_volunteer_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

-- =============================================================================
-- Bagian 6: 005_seed_categories_and_gamification.sql
-- Master data level lengkap, kategori kegiatan, kategori reward, serta badge & kriterianya
-- =============================================================================

-- 1. Master Level (Tunas Hijau, Sahabat Alam, Penggerak Hijau, Penjaga Bumi)
INSERT INTO `levels` (`id`, `name`, `description`, `image`, `min_total_points`, `is_active`) VALUES
(1, 'Tunas Hijau', 'Langkah awal relawan baru dalam memulai kebiasaan peduli lingkungan.', 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=400&q=80', 0, 1),
(2, 'Sahabat Alam', 'Aktif berpartisipasi dalam aksi nyata dan menjaga kelestarian sekitar.', 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80', 200, 1),
(3, 'Penggerak Hijau', 'Konsisten menginspirasi komunitas lewat kegiatan lingkungan berkelanjutan.', 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=400&q=80', 500, 1),
(4, 'Penjaga Bumi', 'Relawan teladan dengan kontribusi tinggi untuk kelestarian bumi.', 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=400&q=80', 1000, 1)
ON DUPLICATE KEY UPDATE
    `name`             = VALUES(`name`),
    `description`      = VALUES(`description`),
    `image`            = VALUES(`image`),
    `min_total_points` = VALUES(`min_total_points`),
    `is_active`        = VALUES(`is_active`);

-- 2. Master Kategori Kegiatan (`event_categories`)
INSERT INTO `event_categories` (`id`, `name`, `description`, `is_active`) VALUES
(1, 'Konservasi Pesisir & Mangrove', 'Aksi bersih pantai, penanaman mangrove, dan perlindungan ekosistem pesisir.', 1),
(2, 'Pengelolaan Sampah & Daur Ulang', 'Edukasi pilah sampah, bank sampah, dan aksi bersih aliran sungai.', 1),
(3, 'Penghijauan Kota', 'Penanaman pohon pelindung, taman kota, dan ruang terbuka hijau.', 1)
ON DUPLICATE KEY UPDATE
    `name`        = VALUES(`name`),
    `description` = VALUES(`description`),
    `is_active`   = VALUES(`is_active`);

-- 3. Master Kategori Reward (`reward_categories`)
INSERT INTO `reward_categories` (`id`, `name`, `description`, `is_active`) VALUES
(1, 'Produk Ramah Lingkungan', 'Barang guna ulang seperti tumbler stainless dan tas kanvas ramah lingkungan.', 1),
(2, 'Voucher & Bibit Tanaman', 'Voucher mitra hijau serta paket bibit pohon dan kompos organik.', 1)
ON DUPLICATE KEY UPDATE
    `name`        = VALUES(`name`),
    `description` = VALUES(`description`),
    `is_active`   = VALUES(`is_active`);

-- 4. Master Kategori Badge, Badge & Kriteria (`GamificationService`)
INSERT INTO `badge_categories` (`id`, `name`, `description`, `is_active`) VALUES
(1, 'Pencapaian Aksi', 'Badge yang terbuka dari penyelesaian kegiatan lingkungan.', 1),
(2, 'Kontribusi Poin', 'Badge yang terbuka dari akumulasi poin Earn relawan.', 1)
ON DUPLICATE KEY UPDATE
    `name`        = VALUES(`name`),
    `description` = VALUES(`description`),
    `is_active`   = VALUES(`is_active`);

INSERT INTO `badges` (`id`, `category_id`, `name`, `description`, `image`, `criteria_logic`, `is_active`) VALUES
(1, 1, 'Langkah Pertama', 'Berhasil menyelesaikan 1 kegiatan lingkungan pertamamu di Terranova.', 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=400&q=80', 'AND', 1),
(2, 2, 'Pejuang Hijau 200 Poin', 'Berhasil mengumpulkan akumulasi 200 poin Earn dari aksi lingkungan.', 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?auto=format&fit=crop&w=400&q=80', 'AND', 1),
(3, 1, 'Sahabat Penghijauan Kota', 'Berhasil menyelesaikan minimal 1 kegiatan pada kategori Penghijauan Kota.', 'https://images.unsplash.com/photo-1618477461853-cf6ed80faba5?auto=format&fit=crop&w=400&q=80', 'AND', 1)
ON DUPLICATE KEY UPDATE
    `category_id`    = VALUES(`category_id`),
    `name`           = VALUES(`name`),
    `description`    = VALUES(`description`),
    `image`          = VALUES(`image`),
    `criteria_logic` = VALUES(`criteria_logic`),
    `is_active`      = VALUES(`is_active`);

INSERT INTO `badge_criteria` (`badge_id`, `criteria_type`, `threshold`, `event_category_id`) VALUES
(1, 'completed_events', 1, NULL),
(2, 'total_earned_points', 200, NULL),
(3, 'completed_events_in_category', 1, 3)
ON DUPLICATE KEY UPDATE
    `threshold` = VALUES(`threshold`);

-- =============================================================================
-- Bagian 7: 006_seed_demo_events_and_rewards.sql
-- Data awal kegiatan (Published) dan reward (Active) siap demo dengan URL gambar Unsplash
-- =============================================================================

SET @seed_admin_email   = 'muhammadreffyy@gmail.com';
SET @seed_partner_email = 'ivanjaya+partner@usu.ac.id';

-- 1. Data Awal Kegiatan (`events`) + Relasi Kategori (`event_category`)

-- Kegiatan 1: Gerakan Tanam 200 Pohon Pelindung Taman Cadika (Resmi Admin, WIB)
INSERT INTO `events` (
    `created_by`, `title`, `description`, `image`,
    `address`, `village`, `district`, `city`, `province`, `postal_code`,
    `timezone`, `quota`, `points`,
    `start_at`, `end_at`, `registration_deadline`, `proof_submission_deadline`,
    `published_at`, `status`
)
SELECT
    `u`.`id`,
    'Gerakan Tanam 200 Pohon Pelindung Taman Cadika',
    'Aksi penanaman 200 bibit pohon pelindung bersama relawan Terranova untuk memperluas area teduh dan resapan air di kawasan Taman Cadika Medan.',
    'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80',
    'Jl. Karya Wisata, Taman Cadika Pramuka',
    'Pangkalan Masyhur',
    'Medan Johor',
    'Medan',
    'Sumatera Utara',
    '20143',
    'Asia/Jakarta',
    15,
    250,
    DATE_ADD(NOW(), INTERVAL 7 DAY),
    DATE_ADD(DATE_ADD(NOW(), INTERVAL 7 DAY), INTERVAL 4 HOUR),
    DATE_ADD(NOW(), INTERVAL 5 DAY),
    DATE_ADD(NOW(), INTERVAL 10 DAY),
    NOW(),
    'Published'
FROM `users` AS `u`
WHERE `u`.`email` = (@seed_admin_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1 FROM `events` AS `e`
      WHERE `e`.`title` = 'Gerakan Tanam 200 Pohon Pelindung Taman Cadika'
  )
LIMIT 1;

INSERT IGNORE INTO `event_category` (`event_id`, `category_id`)
SELECT `e`.`id`, `ec`.`id`
FROM `events` AS `e`
INNER JOIN `event_categories` AS `ec` ON `ec`.`name` = 'Penghijauan Kota'
WHERE `e`.`title` = 'Gerakan Tanam 200 Pohon Pelindung Taman Cadika'
LIMIT 1;

-- Kegiatan 2: Aksi Bersih & Tanam Mangrove Pesisir Percut (Mitra, WITA)
INSERT INTO `events` (
    `created_by`, `title`, `description`, `image`,
    `address`, `village`, `district`, `city`, `province`, `postal_code`,
    `timezone`, `quota`, `points`,
    `start_at`, `end_at`, `registration_deadline`, `proof_submission_deadline`,
    `published_at`, `status`
)
SELECT
    `u`.`id`,
    'Aksi Bersih & Tanam Mangrove Pesisir Percut',
    'Kegiatan pembersihan sampah plastik pesisir sekaligus penanaman bibit mangrove untuk menjaga ekosistem pantai dan mencegah abrasi.',
    'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=1200&q=80',
    'Kawasan Ekowisata Mangrove Pesisir Percut',
    'Percut',
    'Percut Sei Tuan',
    'Deli Serdang',
    'Sumatera Utara',
    '20371',
    'Asia/Makassar',
    10,
    300,
    DATE_ADD(NOW(), INTERVAL 10 DAY),
    DATE_ADD(DATE_ADD(NOW(), INTERVAL 10 DAY), INTERVAL 4 HOUR),
    DATE_ADD(NOW(), INTERVAL 8 DAY),
    DATE_ADD(NOW(), INTERVAL 14 DAY),
    NOW(),
    'Published'
FROM `users` AS `u`
WHERE `u`.`email` = (@seed_partner_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1 FROM `events` AS `e`
      WHERE `e`.`title` = 'Aksi Bersih & Tanam Mangrove Pesisir Percut'
  )
LIMIT 1;

INSERT IGNORE INTO `event_category` (`event_id`, `category_id`)
SELECT `e`.`id`, `ec`.`id`
FROM `events` AS `e`
INNER JOIN `event_categories` AS `ec` ON `ec`.`name` = 'Konservasi Pesisir & Mangrove'
WHERE `e`.`title` = 'Aksi Bersih & Tanam Mangrove Pesisir Percut'
LIMIT 1;

-- Kegiatan 3: Edukasi Pilah Sampah & Bersih Aliran Sungai Deli (Mitra, WIB)
INSERT INTO `events` (
    `created_by`, `title`, `description`, `image`,
    `address`, `village`, `district`, `city`, `province`, `postal_code`,
    `timezone`, `quota`, `points`,
    `start_at`, `end_at`, `registration_deadline`, `proof_submission_deadline`,
    `published_at`, `status`
)
SELECT
    `u`.`id`,
    'Edukasi Pilah Sampah & Bersih Aliran Sungai Deli',
    'Aksi bersih bantaran Sungai Deli disertai workshop singkat pemilahan sampah organik dan anorganik bernilai daur ulang bagi warga sekitar.',
    'https://images.unsplash.com/photo-1618477461853-cf6ed80faba5?auto=format&fit=crop&w=1200&q=80',
    'Bantaran Sungai Deli, Jl. Brigjen Katamso',
    'Aur',
    'Medan Maimun',
    'Medan',
    'Sumatera Utara',
    '20151',
    'Asia/Jakarta',
    12,
    200,
    DATE_ADD(NOW(), INTERVAL 14 DAY),
    DATE_ADD(DATE_ADD(NOW(), INTERVAL 14 DAY), INTERVAL 3 HOUR),
    DATE_ADD(NOW(), INTERVAL 12 DAY),
    DATE_ADD(NOW(), INTERVAL 18 DAY),
    NOW(),
    'Published'
FROM `users` AS `u`
WHERE `u`.`email` = (@seed_partner_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1 FROM `events` AS `e`
      WHERE `e`.`title` = 'Edukasi Pilah Sampah & Bersih Aliran Sungai Deli'
  )
LIMIT 1;

INSERT IGNORE INTO `event_category` (`event_id`, `category_id`)
SELECT `e`.`id`, `ec`.`id`
FROM `events` AS `e`
INNER JOIN `event_categories` AS `ec` ON `ec`.`name` = 'Pengelolaan Sampah & Daur Ulang'
WHERE `e`.`title` = 'Edukasi Pilah Sampah & Bersih Aliran Sungai Deli'
LIMIT 1;

-- 2. Data Awal Reward (`rewards`) + Histori Stok Awal (`reward_stock_histories`)

-- Reward 1: Tumbler Stainless Terranova 600ml (Resmi Admin, status Active)
INSERT INTO `rewards` (
    `created_by`, `category_id`, `name`, `description`, `image`, `terms_conditions`,
    `reward_type`, `fulfillment_method`, `fulfillment_instructions`,
    `points_price`, `stock_quantity`, `max_redemptions_per_user`, `max_quantity_per_redemption`,
    `min_level_id`, `voucher_validity_days`, `starts_at`, `ends_at`, `is_featured`, `status`
)
SELECT
    `u`.`id`,
    `rc`.`id`,
    'Tumbler Stainless Terranova 600ml',
    'Tumbler stainless steel tahan panas dan dingin berkapasitas 600ml untuk mengurangi penggunaan botol plastik sekali pakai.',
    'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=800&q=80',
    'Tunjukkan kode voucher penukaran yang masih aktif di titik ambil resmi Terranova maksimal 30 hari setelah penukaran.',
    'Physical',
    'pickup_point',
    'Ambil di sekretariat Terranova pada jam kerja Senin–Jumat pukul 09.00–16.00 WIB dengan membawa kode voucher.',
    100,
    10,
    1,
    1,
    NULL,
    30,
    NULL,
    NULL,
    1,
    'Active'
FROM `users` AS `u`
INNER JOIN `reward_categories` AS `rc` ON `rc`.`name` = 'Produk Ramah Lingkungan'
WHERE `u`.`email` = (@seed_admin_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1 FROM `rewards` AS `r`
      WHERE `r`.`name` = 'Tumbler Stainless Terranova 600ml'
  )
LIMIT 1;

-- Reward 2: Paket 3 Bibit Pohon Buah & Kompos Organik (Mitra, status Active)
INSERT INTO `rewards` (
    `created_by`, `category_id`, `name`, `description`, `image`, `terms_conditions`,
    `reward_type`, `fulfillment_method`, `fulfillment_instructions`,
    `points_price`, `stock_quantity`, `max_redemptions_per_user`, `max_quantity_per_redemption`,
    `min_level_id`, `voucher_validity_days`, `starts_at`, `ends_at`, `is_featured`, `status`
)
SELECT
    `u`.`id`,
    `rc`.`id`,
    'Paket 3 Bibit Pohon Buah & Kompos Organik',
    'Paket berisi 3 bibit pohon buah siap tanam beserta 2 kg pupuk kompos organik olahan Komunitas Hijau USU Lestari.',
    'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=800&q=80',
    'Penukaran dilakukan langsung di lokasi Komunitas Hijau USU Lestari selama masa berlaku voucher masih aktif.',
    'Physical',
    'partner_location',
    'Datang ke posko Komunitas Hijau USU Lestari (Padang Bulan, Medan) dan tunjukkan kode voucher ke petugas mitra.',
    120,
    8,
    2,
    1,
    NULL,
    30,
    NULL,
    NULL,
    1,
    'Active'
FROM `users` AS `u`
INNER JOIN `reward_categories` AS `rc` ON `rc`.`name` = 'Voucher & Bibit Tanaman'
WHERE `u`.`email` = (@seed_partner_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1 FROM `rewards` AS `r`
      WHERE `r`.`name` = 'Paket 3 Bibit Pohon Buah & Kompos Organik'
  )
LIMIT 1;

-- Reward 3: Tas Belanja Kanvas Ramah Lingkungan (Mitra, status Active)
INSERT INTO `rewards` (
    `created_by`, `category_id`, `name`, `description`, `image`, `terms_conditions`,
    `reward_type`, `fulfillment_method`, `fulfillment_instructions`,
    `points_price`, `stock_quantity`, `max_redemptions_per_user`, `max_quantity_per_redemption`,
    `min_level_id`, `voucher_validity_days`, `starts_at`, `ends_at`, `is_featured`, `status`
)
SELECT
    `u`.`id`,
    `rc`.`id`,
    'Tas Belanja Kanvas Ramah Lingkungan',
    'Totebag bahan kanvas tebal yang kuat dan dapat dicuci ulang untuk menggantikan kantong plastik saat berbelanja.',
    'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&w=800&q=80',
    'Berlaku untuk penukaran langsung di lokasi mitra dengan menunjukkan kode voucher aktif.',
    'Physical',
    'partner_location',
    'Tunjukkan kode voucher di meja layanan Komunitas Hijau USU Lestari untuk mengambil tas kanvas.',
    80,
    15,
    2,
    2,
    NULL,
    30,
    NULL,
    NULL,
    0,
    'Active'
FROM `users` AS `u`
INNER JOIN `reward_categories` AS `rc` ON `rc`.`name` = 'Produk Ramah Lingkungan'
WHERE `u`.`email` = (@seed_partner_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1 FROM `rewards` AS `r`
      WHERE `r`.`name` = 'Tas Belanja Kanvas Ramah Lingkungan'
  )
LIMIT 1;

-- Catat stok awal ke reward_stock_histories untuk reward yang baru di-seed (idempoten)
INSERT INTO `reward_stock_histories` (`reward_id`, `old_quantity`, `new_quantity`, `change_source`, `changed_by`, `reason`)
SELECT
    `r`.`id`,
    NULL,
    `r`.`stock_quantity`,
    'Initial',
    `r`.`created_by`,
    'Stok awal data demo Terranova.'
FROM `rewards` AS `r`
WHERE `r`.`stock_quantity` IS NOT NULL
  AND `r`.`name` IN (
      'Tumbler Stainless Terranova 600ml',
      'Paket 3 Bibit Pohon Buah & Kompos Organik',
      'Tas Belanja Kanvas Ramah Lingkungan'
  )
  AND NOT EXISTS (
      SELECT 1 FROM `reward_stock_histories` AS `rsh`
      WHERE `rsh`.`reward_id` = `r`.`id`
        AND `rsh`.`change_source` = 'Initial'
  );

-- =============================================================================
-- Bagian 8: 007_seed_syahnataa_accounts.sql
-- Rangkaian akun syahnataa@gmail.com buat ketiga role: Admin, Partner, dan Volunteer
-- =============================================================================

SET @syahnataa_admin_email     = 'syahnataa+admin@gmail.com';
SET @syahnataa_partner_email   = 'syahnataa+partner@gmail.com';
SET @syahnataa_volunteer_email = 'syahnataa+volunteer@gmail.com';
SET @syahnataa_reviewer_email  = 'muhammadreffyy@gmail.com';

-- 1. Akun Admin (syahnataa+admin@gmail.com)
INSERT IGNORE INTO `users` (
    `email`,
    `phone_number`,
    `role_id`,
    `account_type`,
    `email_verified_at`,
    `points_balance`,
    `level_id`,
    `created_at`,
    `updated_at`
)
SELECT
    (@syahnataa_admin_email COLLATE utf8mb4_unicode_ci),
    NULL,
    `role`.`id`,
    'admin',
    NOW(),
    0,
    `initial_level`.`id`,
    NOW(),
    NOW()
FROM `roles` AS `role`
CROSS JOIN (
    SELECT `id`
    FROM `levels`
    WHERE `min_total_points` = 0 AND `is_active` = 1
    ORDER BY `id` ASC
    LIMIT 1
) AS `initial_level`
WHERE `role`.`name` = 'Admin'
LIMIT 1;

INSERT INTO `user_profiles` (
    `user_id`,
    `full_name`,
    `profile_photo`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'M. Reffy Syahnata (Admin)',
    NULL,
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@syahnataa_admin_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `full_name`  = VALUES(`full_name`),
    `updated_at` = NOW();

INSERT IGNORE INTO `user_level_histories` (
    `user_id`,
    `level_id`,
    `source_points_transaction_id`,
    `achieved_at`
)
SELECT
    `u`.`id`,
    `u`.`level_id`,
    NULL,
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@syahnataa_admin_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

-- 2. Akun Partner (syahnataa+partner@gmail.com)
INSERT IGNORE INTO `users` (
    `email`,
    `phone_number`,
    `role_id`,
    `account_type`,
    `email_verified_at`,
    `points_balance`,
    `level_id`,
    `created_at`,
    `updated_at`
)
SELECT
    (@syahnataa_partner_email COLLATE utf8mb4_unicode_ci),
    '081260002233',
    `role`.`id`,
    'business',
    NOW(),
    0,
    `initial_level`.`id`,
    NOW(),
    NOW()
FROM `roles` AS `role`
CROSS JOIN (
    SELECT `id`
    FROM `levels`
    WHERE `min_total_points` = 0 AND `is_active` = 1
    ORDER BY `id` ASC
    LIMIT 1
) AS `initial_level`
WHERE `role`.`name` = 'Partner'
LIMIT 1;

INSERT INTO `user_profiles` (
    `user_id`,
    `full_name`,
    `profile_photo`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'M. Reffy Syahnata (Mitra)',
    NULL,
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@syahnataa_partner_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `full_name`  = VALUES(`full_name`),
    `updated_at` = NOW();

INSERT INTO `partner_profiles` (
    `user_id`,
    `business_name`,
    `description`,
    `logo`,
    `address`,
    `village`,
    `district`,
    `city`,
    `province`,
    `postal_code`,
    `website_url`,
    `social_media_url`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'Deli Hijau Nusantara',
    'Inisiatif kolaborasi komunitas dan pelaku usaha ramah lingkungan di Medan yang berfokus pada penghijauan bantaran sungai, pengelolaan sampah terpadu, dan pemberdayaan relawan muda.',
    'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=600&q=80',
    'Jl. Brigjen Katamso No. 48',
    'Sei Mati',
    'Medan Maimun',
    'Medan',
    'Sumatera Utara',
    '20159',
    'https://delihijau.id',
    'https://instagram.com/delihijau.nusantara',
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@syahnataa_partner_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `business_name`    = VALUES(`business_name`),
    `description`      = VALUES(`description`),
    `logo`             = VALUES(`logo`),
    `address`          = VALUES(`address`),
    `village`          = VALUES(`village`),
    `district`         = VALUES(`district`),
    `city`             = VALUES(`city`),
    `province`         = VALUES(`province`),
    `postal_code`      = VALUES(`postal_code`),
    `website_url`      = VALUES(`website_url`),
    `social_media_url` = VALUES(`social_media_url`),
    `updated_at`       = NOW();

-- Catat pengajuan mitra sudah Approved supaya langsung siap dipakai demo tanpa nunggu acc Admin
INSERT INTO `partner_applications` (
    `user_id`,
    `status`,
    `reviewed_by`,
    `reviewed_at`,
    `rejection_reason`,
    `created_at`,
    `updated_at`
)
SELECT
    `partner_user`.`id`,
    'Approved',
    `reviewer`.`id`,
    NOW(),
    NULL,
    NOW(),
    NOW()
FROM `users` AS `partner_user`
INNER JOIN `users` AS `reviewer`
    ON `reviewer`.`email` = (@syahnataa_reviewer_email COLLATE utf8mb4_unicode_ci)
WHERE `partner_user`.`email` = (@syahnataa_partner_email COLLATE utf8mb4_unicode_ci)
  AND NOT EXISTS (
      SELECT 1
      FROM `partner_applications` AS `pa`
      WHERE `pa`.`user_id` = `partner_user`.`id`
        AND `pa`.`status` = 'Approved'
  )
LIMIT 1;

INSERT IGNORE INTO `user_level_histories` (
    `user_id`,
    `level_id`,
    `source_points_transaction_id`,
    `achieved_at`
)
SELECT
    `u`.`id`,
    `u`.`level_id`,
    NULL,
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@syahnataa_partner_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

-- 3. Akun Volunteer (syahnataa+volunteer@gmail.com)
INSERT IGNORE INTO `users` (
    `email`,
    `phone_number`,
    `role_id`,
    `account_type`,
    `email_verified_at`,
    `points_balance`,
    `level_id`,
    `created_at`,
    `updated_at`
)
SELECT
    (@syahnataa_volunteer_email COLLATE utf8mb4_unicode_ci),
    '081260003344',
    `role`.`id`,
    'personal',
    NOW(),
    0,
    `initial_level`.`id`,
    NOW(),
    NOW()
FROM `roles` AS `role`
CROSS JOIN (
    SELECT `id`
    FROM `levels`
    WHERE `min_total_points` = 0 AND `is_active` = 1
    ORDER BY `id` ASC
    LIMIT 1
) AS `initial_level`
WHERE `role`.`name` = 'User'
LIMIT 1;

INSERT INTO `user_profiles` (
    `user_id`,
    `full_name`,
    `profile_photo`,
    `created_at`,
    `updated_at`
)
SELECT
    `u`.`id`,
    'M. Reffy Syahnata',
    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
    NOW(),
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@syahnataa_volunteer_email COLLATE utf8mb4_unicode_ci)
LIMIT 1
ON DUPLICATE KEY UPDATE
    `full_name`     = VALUES(`full_name`),
    `profile_photo` = VALUES(`profile_photo`),
    `updated_at`    = NOW();

INSERT IGNORE INTO `user_level_histories` (
    `user_id`,
    `level_id`,
    `source_points_transaction_id`,
    `achieved_at`
)
SELECT
    `u`.`id`,
    `u`.`level_id`,
    NULL,
    NOW()
FROM `users` AS `u`
WHERE `u`.`email` = (@syahnataa_volunteer_email COLLATE utf8mb4_unicode_ci)
LIMIT 1;

COMMIT;
