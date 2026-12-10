-- Seeder: 007_seed_syahnataa_accounts.sql
-- Rangkaian akun syahnataa@gmail.com buat ketiga role: Admin, Partner, dan Volunteer (idempoten).
-- Pastikan 001_seed_roles_and_account_types.sql, 002_seed_levels.sql, dan 003_seed_admin_user.sql sudah dijalankan.

SET @syahnataa_admin_email     = 'syahnataa+admin@gmail.com';
SET @syahnataa_partner_email   = 'syahnataa+partner@gmail.com';
SET @syahnataa_volunteer_email = 'syahnataa+volunteer@gmail.com';
SET @main_admin_email          = 'muhammadreffyy@gmail.com';

-- =============================================================================
-- 1. Akun Admin (syahnataa+admin@gmail.com)
-- =============================================================================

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

-- =============================================================================
-- 2. Akun Partner (syahnataa+partner@gmail.com)
-- =============================================================================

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
    ON `reviewer`.`email` = (@main_admin_email COLLATE utf8mb4_unicode_ci)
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

-- =============================================================================
-- 3. Akun Volunteer (syahnataa+volunteer@gmail.com)
-- =============================================================================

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
