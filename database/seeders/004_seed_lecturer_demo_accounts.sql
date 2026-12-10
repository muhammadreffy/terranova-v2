-- Seeder: 004_seed_lecturer_demo_accounts.sql
-- Akun demo dosen (ivanjaya@usu.ac.id) buat ketiga role: Admin, Partner, dan Volunteer (idempoten).
-- Pastikan 001_seed_roles_and_account_types.sql, 002_seed_levels.sql, dan 003_seed_admin_user.sql sudah dijalankan.

SET @demo_admin_email     = 'ivanjaya+admin@usu.ac.id';
SET @demo_partner_email   = 'ivanjaya+partner@usu.ac.id';
SET @demo_volunteer_email = 'ivanjaya+volunteer@usu.ac.id';
SET @main_admin_email     = 'muhammadreffyy@gmail.com';

-- =============================================================================
-- 1. Akun Admin Demo (ivanjaya+admin@usu.ac.id)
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

-- =============================================================================
-- 2. Akun Partner Demo (ivanjaya+partner@usu.ac.id)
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

-- =============================================================================
-- 3. Akun Volunteer Demo (ivanjaya+volunteer@usu.ac.id)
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
