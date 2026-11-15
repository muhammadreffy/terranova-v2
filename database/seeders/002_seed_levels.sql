-- Seeder: 002_seed_levels.sql
-- Master data for `levels` (Level 1 active with min_total_points = 0 is mandatory)

INSERT IGNORE INTO `levels` (`id`, `name`, `description`, `image`, `min_total_points`, `is_active`) VALUES
(1, 'Seedling', 'Level awal bagi setiap pengguna baru Terranova.', 'levels/level-1.png', 0, 1);
