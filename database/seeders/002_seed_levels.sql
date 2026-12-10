-- Seeder: 002_seed_levels.sql
-- Data bawaan tabel `levels` (Level 1 aktif dengan min_total_points = 0 wajib ada buat user baru)

INSERT INTO `levels` (`id`, `name`, `description`, `image`, `min_total_points`, `is_active`) VALUES
(1, 'Tunas Hijau', 'Langkah awal relawan baru dalam memulai kebiasaan peduli lingkungan.', 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=400&q=80', 0, 1),
(2, 'Sahabat Alam', 'Aktif berpartisipasi dalam aksi nyata dan menjaga kelestarian sekitar.', 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=400&q=80', 200, 1)
ON DUPLICATE KEY UPDATE
    `name` = VALUES(`name`),
    `description` = VALUES(`description`),
    `image` = VALUES(`image`),
    `min_total_points` = VALUES(`min_total_points`),
    `is_active` = VALUES(`is_active`);
