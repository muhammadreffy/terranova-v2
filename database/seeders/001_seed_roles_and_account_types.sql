-- Seeder: 001_seed_roles_and_account_types.sql
-- Master data for `roles` and `account_role_types`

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
