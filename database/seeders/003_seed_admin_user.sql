-- Seeder: 003_seed_admin_user.sql
-- Akun default Admin Terranova (idempoten, aman dijalankan berulang kali).
-- Pastikan 001_seed_roles_and_account_types.sql dan 002_seed_levels.sql sudah dijalankan.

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