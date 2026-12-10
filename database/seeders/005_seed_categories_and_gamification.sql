-- Seeder: 005_seed_categories_and_gamification.sql
-- Master data level lengkap, kategori kegiatan, kategori reward, serta badge & kriterianya (idempoten).

-- =============================================================================
-- 1. Master Level (Tunas Hijau, Sahabat Alam, Penggerak Hijau, Penjaga Bumi)
-- =============================================================================

INSERT INTO `levels` (`id`, `name`, `description`, `image`, `min_total_points`, `is_active`) VALUES
(1, 'Tunas Hijau', 'Langkah awal relawan baru dalam memulai kebiasaan peduli lingkungan.', 'levels/level-1.png', 0, 1),
(2, 'Sahabat Alam', 'Aktif berpartisipasi dalam aksi nyata dan menjaga kelestarian sekitar.', 'levels/level-2.png', 200, 1),
(3, 'Penggerak Hijau', 'Konsisten menginspirasi komunitas lewat kegiatan lingkungan berkelanjutan.', 'levels/level-3.png', 500, 1),
(4, 'Penjaga Bumi', 'Relawan teladan dengan kontribusi tinggi untuk kelestarian bumi.', 'levels/level-4.png', 1000, 1)
ON DUPLICATE KEY UPDATE
    `name`             = VALUES(`name`),
    `description`      = VALUES(`description`),
    `image`            = VALUES(`image`),
    `min_total_points` = VALUES(`min_total_points`),
    `is_active`        = VALUES(`is_active`);

-- =============================================================================
-- 2. Master Kategori Kegiatan (`event_categories`)
-- =============================================================================

INSERT INTO `event_categories` (`id`, `name`, `description`, `is_active`) VALUES
(1, 'Konservasi Pesisir & Mangrove', 'Aksi bersih pantai, penanaman mangrove, dan perlindungan ekosistem pesisir.', 1),
(2, 'Pengelolaan Sampah & Daur Ulang', 'Edukasi pilah sampah, bank sampah, dan aksi bersih aliran sungai.', 1),
(3, 'Penghijauan Kota', 'Penanaman pohon pelindung, taman kota, dan ruang terbuka hijau.', 1)
ON DUPLICATE KEY UPDATE
    `name`        = VALUES(`name`),
    `description` = VALUES(`description`),
    `is_active`   = VALUES(`is_active`);

-- =============================================================================
-- 3. Master Kategori Reward (`reward_categories`)
-- =============================================================================

INSERT INTO `reward_categories` (`id`, `name`, `description`, `is_active`) VALUES
(1, 'Produk Ramah Lingkungan', 'Barang guna ulang seperti tumbler stainless dan tas kanvas ramah lingkungan.', 1),
(2, 'Voucher & Bibit Tanaman', 'Voucher mitra hijau serta paket bibit pohon dan kompos organik.', 1)
ON DUPLICATE KEY UPDATE
    `name`        = VALUES(`name`),
    `description` = VALUES(`description`),
    `is_active`   = VALUES(`is_active`);

-- =============================================================================
-- 4. Master Kategori Badge, Badge & Kriteria (`GamificationService`)
-- =============================================================================

INSERT INTO `badge_categories` (`id`, `name`, `description`, `is_active`) VALUES
(1, 'Pencapaian Aksi', 'Badge yang terbuka dari penyelesaian kegiatan lingkungan.', 1),
(2, 'Kontribusi Poin', 'Badge yang terbuka dari akumulasi poin Earn relawan.', 1)
ON DUPLICATE KEY UPDATE
    `name`        = VALUES(`name`),
    `description` = VALUES(`description`),
    `is_active`   = VALUES(`is_active`);

INSERT INTO `badges` (`id`, `category_id`, `name`, `description`, `image`, `criteria_logic`, `is_active`) VALUES
(1, 1, 'Langkah Pertama', 'Berhasil menyelesaikan 1 kegiatan lingkungan pertamamu di Terranova.', 'badges/langkah-pertama.png', 'AND', 1),
(2, 2, 'Pejuang Hijau 200 Poin', 'Berhasil mengumpulkan akumulasi 200 poin Earn dari aksi lingkungan.', 'badges/pejuang-hijau-200.png', 'AND', 1),
(3, 1, 'Sahabat Penghijauan Kota', 'Berhasil menyelesaikan minimal 1 kegiatan pada kategori Penghijauan Kota.', 'badges/sahabat-penghijauan.png', 'AND', 1)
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
