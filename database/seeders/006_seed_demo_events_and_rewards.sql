-- Seeder: 006_seed_demo_events_and_rewards.sql
-- Data awal kegiatan (Published) dan reward (Active) siap demo dengan URL gambar Unsplash (idempoten).
-- Pastikan seeder 001 sampai 005 sudah dijalankan sebelum file ini.

SET @admin_email   = 'muhammadreffyy@gmail.com';
SET @partner_email = 'ivanjaya+partner@usu.ac.id';

-- =============================================================================
-- 1. Data Awal Kegiatan (`events`) + Relasi Kategori (`event_category`)
-- =============================================================================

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
WHERE `u`.`email` = (@admin_email COLLATE utf8mb4_unicode_ci)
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
WHERE `u`.`email` = (@partner_email COLLATE utf8mb4_unicode_ci)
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
WHERE `u`.`email` = (@partner_email COLLATE utf8mb4_unicode_ci)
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

-- =============================================================================
-- 2. Data Awal Reward (`rewards`) + Histori Stok Awal (`reward_stock_histories`)
-- =============================================================================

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
WHERE `u`.`email` = (@admin_email COLLATE utf8mb4_unicode_ci)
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
WHERE `u`.`email` = (@partner_email COLLATE utf8mb4_unicode_ci)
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
WHERE `u`.`email` = (@partner_email COLLATE utf8mb4_unicode_ci)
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
