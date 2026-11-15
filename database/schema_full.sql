-- =============================================================================
-- Terranova Database Schema (schema_full.sql)
-- Sumber Kebenaran: database/migrations/ (001 s/d 028)
-- Total: 28 tabel dari 9 modul
-- Kompatibilitas Target: MySQL 9.7.1
-- =============================================================================

-- =============================================================================
-- Modul 1: Authentication & Account Management
-- =============================================================================

CREATE TABLE IF NOT EXISTS `roles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_roles_name` (`name`)
);

CREATE TABLE IF NOT EXISTS `account_role_types` (
    `account_type` VARCHAR(20) NOT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`account_type`, `role_id`),
    CONSTRAINT `fk_art_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_art_account_type` CHECK (`account_type` IN ('personal', 'business', 'admin'))
);

-- =============================================================================
-- Modul 8: Level Management (Tabel Konfigurasi Level)
-- Catatan: Dibuat sebelum tabel users karena foreign key fk_users_level
-- =============================================================================

CREATE TABLE IF NOT EXISTS `levels` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL DEFAULT NULL,
    `image` VARCHAR(255) NOT NULL,
    `min_total_points` BIGINT UNSIGNED NOT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `active_min_total_points` BIGINT UNSIGNED GENERATED ALWAYS AS (
        CASE WHEN `is_active` = 1 THEN `min_total_points` ELSE NULL END
    ) STORED,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_levels_name` (`name`),
    UNIQUE KEY `uk_levels_active_min_total_points` (`active_min_total_points`),
    CONSTRAINT `chk_levels_min_total_points` CHECK (`min_total_points` <= 9223372036854775807)
);

-- =============================================================================
-- Modul 1: Authentication & Account Management (Lanjutan)
-- =============================================================================

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL,
    `phone_number` VARCHAR(20) NULL DEFAULT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    `account_type` VARCHAR(20) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `points_balance` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `level_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_users_email` (`email`),
    UNIQUE KEY `uk_users_phone_number` (`phone_number`),
    KEY `idx_users_account_role` (`account_type`, `role_id`),
    KEY `idx_users_level_id` (`level_id`),
    CONSTRAINT `fk_users_account_role` FOREIGN KEY (`account_type`, `role_id`) REFERENCES `account_role_types` (`account_type`, `role_id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_users_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_users_account_type` CHECK (`account_type` IN ('personal', 'business', 'admin')),
    CONSTRAINT `chk_users_points_balance` CHECK (`points_balance` <= 9223372036854775807)
);

CREATE TABLE IF NOT EXISTS `email_otps` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL,
    `otp_hash` VARCHAR(255) NOT NULL,
    `expires_at` TIMESTAMP NOT NULL,
    `used_at` TIMESTAMP NULL DEFAULT NULL,
    `invalidated_at` TIMESTAMP NULL DEFAULT NULL,
    `active_email` VARCHAR(255) GENERATED ALWAYS AS (
        CASE WHEN `used_at` IS NULL AND `invalidated_at` IS NULL THEN `email` ELSE NULL END
    ) STORED,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_email_otps_active_email` (`active_email`),
    KEY `idx_email_otps_email` (`email`)
);

-- =============================================================================
-- Modul 2: User Profile & Partner Profile
-- =============================================================================

CREATE TABLE IF NOT EXISTS `user_profiles` (
    `user_id` BIGINT UNSIGNED NOT NULL,
    `full_name` VARCHAR(150) NULL DEFAULT NULL,
    `profile_photo` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`),
    CONSTRAINT `fk_user_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS `partner_profiles` (
    `user_id` BIGINT UNSIGNED NOT NULL,
    `business_name` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `logo` VARCHAR(255) NULL DEFAULT NULL,
    `address` VARCHAR(255) NOT NULL,
    `village` VARCHAR(100) NOT NULL,
    `district` VARCHAR(100) NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `province` VARCHAR(100) NOT NULL,
    `postal_code` VARCHAR(10) NULL DEFAULT NULL,
    `website_url` VARCHAR(255) NULL DEFAULT NULL,
    `social_media_url` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`),
    CONSTRAINT `fk_partner_profiles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
);

-- =============================================================================
-- Modul 1: Authentication & Account Management (Pengajuan Partner)
-- =============================================================================

CREATE TABLE IF NOT EXISTS `partner_applications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `status` VARCHAR(20) NOT NULL,
    `pending_user_id` BIGINT UNSIGNED GENERATED ALWAYS AS (
        CASE WHEN `status` = 'Pending' THEN `user_id` ELSE NULL END
    ) STORED,
    `reviewed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reviewed_at` TIMESTAMP NULL DEFAULT NULL,
    `rejection_reason` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_partner_applications_pending_user` (`pending_user_id`),
    KEY `idx_partner_applications_user_id` (`user_id`),
    KEY `idx_partner_applications_reviewed_by` (`reviewed_by`),
    KEY `idx_partner_applications_status` (`status`),
    CONSTRAINT `fk_pa_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_pa_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_pa_status` CHECK (`status` IN ('Pending', 'Approved', 'Rejected')),
    CONSTRAINT `chk_pa_review_fields` CHECK (
        (`status` = 'Pending'
            AND `reviewed_by` IS NULL
            AND `reviewed_at` IS NULL
            AND `rejection_reason` IS NULL)
        OR
        (`status` = 'Approved'
            AND `reviewed_by` IS NOT NULL
            AND `reviewed_at` IS NOT NULL
            AND `rejection_reason` IS NULL)
        OR
        (`status` = 'Rejected'
            AND `reviewed_by` IS NOT NULL
            AND `reviewed_at` IS NOT NULL
            AND `rejection_reason` IS NOT NULL
            AND CHAR_LENGTH(TRIM(`rejection_reason`)) > 0)
    )
);

-- =============================================================================
-- Modul 3: Event Management
-- =============================================================================

CREATE TABLE IF NOT EXISTS `event_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_event_categories_name` (`name`)
);

CREATE TABLE IF NOT EXISTS `events` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `address` VARCHAR(255) NOT NULL,
    `village` VARCHAR(100) NOT NULL,
    `district` VARCHAR(100) NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `province` VARCHAR(100) NOT NULL,
    `postal_code` VARCHAR(10) NULL DEFAULT NULL,
    `timezone` VARCHAR(50) NOT NULL,
    `quota` INT UNSIGNED NULL DEFAULT NULL,
    `points` BIGINT UNSIGNED NOT NULL,
    `start_at` DATETIME NOT NULL,
    `end_at` DATETIME NOT NULL,
    `registration_deadline` DATETIME NOT NULL,
    `proof_submission_deadline` DATETIME NOT NULL,
    `published_at` TIMESTAMP NULL DEFAULT NULL,
    `status` VARCHAR(20) NOT NULL,
    `cancelled_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `cancelled_at` TIMESTAMP NULL DEFAULT NULL,
    `cancellation_reason` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_events_created_by` (`created_by`),
    KEY `idx_events_cancelled_by` (`cancelled_by`),
    KEY `idx_events_status` (`status`),
    KEY `idx_events_start_at` (`start_at`),
    KEY `idx_events_registration_deadline` (`registration_deadline`),
    KEY `idx_events_city_province` (`city`, `province`),
    CONSTRAINT `fk_events_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_events_cancelled_by` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_events_status` CHECK (`status` IN ('Draft', 'Pending', 'Rejected', 'Published', 'Completed', 'Cancelled', 'Archived')),
    CONSTRAINT `chk_events_points` CHECK (`points` > 0 AND `points` <= 9223372036854775807),
    CONSTRAINT `chk_events_schedule` CHECK (`end_at` > `start_at`),
    CONSTRAINT `chk_events_reg_deadline` CHECK (`registration_deadline` <= `start_at`),
    CONSTRAINT `chk_events_proof_deadline` CHECK (`proof_submission_deadline` >= `start_at`),
    CONSTRAINT `chk_events_timezone` CHECK (`timezone` IN ('Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura')),
    CONSTRAINT `chk_events_cancellation` CHECK (
        (
            `status` = 'Cancelled'
            AND `cancelled_by` IS NOT NULL
            AND `cancelled_at` IS NOT NULL
            AND `cancellation_reason` IS NOT NULL
            AND CHAR_LENGTH(TRIM(`cancellation_reason`)) > 0
        )
        OR
        (
            `status` <> 'Cancelled'
            AND `cancelled_by` IS NULL
            AND `cancelled_at` IS NULL
            AND `cancellation_reason` IS NULL
        )
    )
);

CREATE TABLE IF NOT EXISTS `event_category` (
    `event_id` BIGINT UNSIGNED NOT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`event_id`, `category_id`),
    KEY `idx_event_category_category_id` (`category_id`),
    CONSTRAINT `fk_ec_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ec_category_id` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS `event_reviews` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `event_id` BIGINT UNSIGNED NOT NULL,
    `reviewed_by` BIGINT UNSIGNED NOT NULL,
    `status` VARCHAR(20) NOT NULL,
    `rejection_reason` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_event_reviews_event_id` (`event_id`),
    KEY `idx_event_reviews_reviewed_by` (`reviewed_by`),
    CONSTRAINT `fk_er_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_er_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_er_status` CHECK (`status` IN ('Approved', 'Rejected')),
    CONSTRAINT `chk_er_rejection_reason` CHECK (
        (`status` = 'Approved' AND `rejection_reason` IS NULL)
        OR
        (`status` = 'Rejected'
            AND `rejection_reason` IS NOT NULL
            AND CHAR_LENGTH(TRIM(`rejection_reason`)) > 0)
    )
);

-- =============================================================================
-- Modul 4: Event Registration & Participation
-- =============================================================================

CREATE TABLE IF NOT EXISTS `event_registrations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `event_id` BIGINT UNSIGNED NOT NULL,
    `status` VARCHAR(20) NOT NULL,
    `active_flag` TINYINT GENERATED ALWAYS AS (
        CASE WHEN `status` = 'Registered' THEN 1 ELSE NULL END
    ) STORED,
    `cancellation_source` VARCHAR(20) NULL DEFAULT NULL,
    `cancelled_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `cancelled_at` TIMESTAMP NULL DEFAULT NULL,
    `cancellation_reason` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_event_registrations_user_event_active` (`user_id`, `event_id`, `active_flag`),
    KEY `idx_event_registrations_event_id` (`event_id`),
    KEY `idx_event_registrations_cancelled_by` (`cancelled_by`),
    CONSTRAINT `fk_ereg_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_ereg_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ereg_cancelled_by` FOREIGN KEY (`cancelled_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_ereg_status` CHECK (`status` IN ('Registered', 'Cancelled', 'Completed', 'Failed')),
    CONSTRAINT `chk_ereg_cancellation_source` CHECK (
        `cancellation_source` IS NULL
        OR `cancellation_source` IN ('User', 'System')
    ),
    CONSTRAINT `chk_ereg_cancellation` CHECK (
        (
            `status` = 'Cancelled'
            AND `cancellation_source` IS NOT NULL
            AND `cancelled_at` IS NOT NULL
            AND (
                (`cancellation_source` = 'User' AND `cancelled_by` = `user_id`)
                OR
                (`cancellation_source` = 'System' AND `cancelled_by` IS NULL)
            )
        )
        OR
        (
            `status` <> 'Cancelled'
            AND `cancellation_source` IS NULL
            AND `cancelled_by` IS NULL
            AND `cancelled_at` IS NULL
            AND `cancellation_reason` IS NULL
        )
    )
);

CREATE TABLE IF NOT EXISTS `event_attendance_submissions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `registration_id` BIGINT UNSIGNED NOT NULL,
    `attempt_number` TINYINT UNSIGNED NOT NULL,
    `proof_image` VARCHAR(255) NOT NULL,
    `status` VARCHAR(20) NOT NULL,
    `pending_flag` TINYINT GENERATED ALWAYS AS (
        CASE WHEN `status` = 'Pending' THEN 1 ELSE NULL END
    ) STORED,
    `approved_flag` TINYINT GENERATED ALWAYS AS (
        CASE WHEN `status` = 'Approved' THEN 1 ELSE NULL END
    ) STORED,
    `reviewed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reviewed_at` TIMESTAMP NULL DEFAULT NULL,
    `rejection_reason` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_eas_reg_attempt` (`registration_id`, `attempt_number`),
    UNIQUE KEY `uk_eas_reg_pending` (`registration_id`, `pending_flag`),
    UNIQUE KEY `uk_eas_reg_approved` (`registration_id`, `approved_flag`),
    KEY `idx_eas_reviewed_by` (`reviewed_by`),
    CONSTRAINT `fk_eas_registration_id` FOREIGN KEY (`registration_id`) REFERENCES `event_registrations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_eas_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_eas_attempt_number` CHECK (`attempt_number` BETWEEN 1 AND 3),
    CONSTRAINT `chk_eas_status` CHECK (`status` IN ('Pending', 'Approved', 'Rejected', 'Cancelled')),
    CONSTRAINT `chk_eas_review_fields` CHECK (
        (
            `status` IN ('Pending', 'Cancelled')
            AND `reviewed_by` IS NULL
            AND `reviewed_at` IS NULL
            AND `rejection_reason` IS NULL
        )
        OR
        (
            `status` = 'Approved'
            AND `reviewed_by` IS NOT NULL
            AND `reviewed_at` IS NOT NULL
            AND `rejection_reason` IS NULL
        )
        OR
        (
            `status` = 'Rejected'
            AND `reviewed_by` IS NOT NULL
            AND `reviewed_at` IS NOT NULL
            AND `rejection_reason` IS NOT NULL
            AND CHAR_LENGTH(TRIM(`rejection_reason`)) > 0
        )
    )
);

-- =============================================================================
-- Modul 5: Reward Management
-- =============================================================================

CREATE TABLE IF NOT EXISTS `reward_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_reward_categories_name` (`name`)
);

CREATE TABLE IF NOT EXISTS `rewards` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `created_by` BIGINT UNSIGNED NOT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `terms_conditions` TEXT NOT NULL,
    `reward_type` VARCHAR(30) NOT NULL,
    `fulfillment_method` VARCHAR(50) NOT NULL,
    `fulfillment_instructions` TEXT NULL DEFAULT NULL,
    `points_price` BIGINT UNSIGNED NOT NULL,
    `stock_quantity` INT UNSIGNED NULL DEFAULT NULL,
    `max_redemptions_per_user` INT UNSIGNED NULL DEFAULT NULL,
    `max_quantity_per_redemption` INT UNSIGNED NULL DEFAULT NULL,
    `min_level_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `voucher_validity_days` INT UNSIGNED NOT NULL,
    `starts_at` DATETIME NULL DEFAULT NULL,
    `ends_at` DATETIME NULL DEFAULT NULL,
    `is_featured` BOOLEAN NOT NULL DEFAULT FALSE,
    `status` VARCHAR(20) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_rewards_created_by` (`created_by`),
    KEY `idx_rewards_category_id` (`category_id`),
    KEY `idx_rewards_min_level_id` (`min_level_id`),
    KEY `idx_rewards_status` (`status`),
    CONSTRAINT `fk_rewards_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_rewards_category_id` FOREIGN KEY (`category_id`) REFERENCES `reward_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_rewards_min_level_id` FOREIGN KEY (`min_level_id`) REFERENCES `levels` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_rewards_type` CHECK (`reward_type` IN ('Physical', 'Discount', 'Free_Product_Service')),
    CONSTRAINT `chk_rewards_status` CHECK (`status` IN ('Pending', 'Active', 'Rejected', 'Inactive')),
    CONSTRAINT `chk_rewards_price` CHECK (`points_price` > 0 AND `points_price` <= 9223372036854775807),
    CONSTRAINT `chk_rewards_validity` CHECK (`voucher_validity_days` > 0),
    CONSTRAINT `chk_rewards_max_per_user` CHECK (`max_redemptions_per_user` IS NULL OR `max_redemptions_per_user` > 0),
    CONSTRAINT `chk_rewards_max_per_tx` CHECK (`max_quantity_per_redemption` IS NULL OR `max_quantity_per_redemption` > 0),
    CONSTRAINT `chk_rewards_promo_period` CHECK (`starts_at` IS NULL OR `ends_at` IS NULL OR `ends_at` > `starts_at`)
);

CREATE TABLE IF NOT EXISTS `reward_reviews` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reward_id` BIGINT UNSIGNED NOT NULL,
    `reviewed_by` BIGINT UNSIGNED NOT NULL,
    `status` VARCHAR(20) NOT NULL,
    `rejection_reason` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_reward_reviews_reward_id` (`reward_id`),
    KEY `idx_reward_reviews_reviewed_by` (`reviewed_by`),
    CONSTRAINT `fk_rr_reward_id` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_rr_reviewed_by` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_rr_status` CHECK (`status` IN ('Approved', 'Rejected')),
    CONSTRAINT `chk_rr_rejection_reason` CHECK (
        (`status` = 'Approved' AND `rejection_reason` IS NULL)
        OR
        (`status` = 'Rejected'
            AND `rejection_reason` IS NOT NULL
            AND CHAR_LENGTH(TRIM(`rejection_reason`)) > 0)
    )
);

CREATE TABLE IF NOT EXISTS `reward_price_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reward_id` BIGINT UNSIGNED NOT NULL,
    `old_price` BIGINT UNSIGNED NOT NULL,
    `new_price` BIGINT UNSIGNED NOT NULL,
    `changed_by` BIGINT UNSIGNED NOT NULL,
    `reason` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_rph_reward_id` (`reward_id`),
    KEY `idx_rph_changed_by` (`changed_by`),
    CONSTRAINT `fk_rph_reward_id` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_rph_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_rph_old_price` CHECK (`old_price` > 0 AND `old_price` <= 9223372036854775807),
    CONSTRAINT `chk_rph_new_price` CHECK (`new_price` > 0 AND `new_price` <= 9223372036854775807),
    CONSTRAINT `chk_rph_prices_differ` CHECK (`old_price` <> `new_price`)
);

CREATE TABLE IF NOT EXISTS `reward_stock_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reward_id` BIGINT UNSIGNED NOT NULL,
    `old_quantity` INT UNSIGNED NULL DEFAULT NULL,
    `new_quantity` INT UNSIGNED NULL DEFAULT NULL,
    `change_source` VARCHAR(30) NOT NULL,
    `changed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reason` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_rsh_reward_id` (`reward_id`),
    KEY `idx_rsh_changed_by` (`changed_by`),
    CONSTRAINT `fk_rsh_reward_id` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_rsh_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_rsh_source` CHECK (`change_source` IN ('Initial', 'Manual_Adjustment', 'Redemption', 'Cancellation')),
    CONSTRAINT `chk_rsh_quantity_changed` CHECK (
        NOT (`old_quantity` <=> `new_quantity`)
    ),
    CONSTRAINT `chk_rsh_changed_by` CHECK (
        (
            `change_source` IN ('Initial', 'Manual_Adjustment')
            AND `changed_by` IS NOT NULL
        )
        OR
        (
            `change_source` IN ('Redemption', 'Cancellation')
            AND `changed_by` IS NULL
        )
    )
);

-- =============================================================================
-- Modul 6: Reward Redemption
-- =============================================================================

CREATE TABLE IF NOT EXISTS `reward_redemptions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `reward_id` BIGINT UNSIGNED NOT NULL,
    `reward_name_snapshot` VARCHAR(150) NOT NULL,
    `reward_type_snapshot` VARCHAR(30) NOT NULL,
    `reward_image_snapshot` VARCHAR(255) NOT NULL,
    `unit_points_snapshot` BIGINT UNSIGNED NOT NULL,
    `terms_conditions_snapshot` TEXT NOT NULL,
    `fulfillment_method_snapshot` VARCHAR(50) NOT NULL,
    `fulfillment_instructions_snapshot` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_reward_redemptions_user_id` (`user_id`),
    KEY `idx_reward_redemptions_reward_id` (`reward_id`),
    CONSTRAINT `fk_redemptions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_redemptions_reward_id` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_redemptions_unit_points` CHECK (`unit_points_snapshot` > 0 AND `unit_points_snapshot` <= 9223372036854775807)
);

CREATE TABLE IF NOT EXISTS `reward_redemption_items` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `redemption_id` BIGINT UNSIGNED NOT NULL,
    `code` VARCHAR(100) NOT NULL,
    `expires_at` TIMESTAMP NOT NULL,
    `status` VARCHAR(20) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_rri_code` (`code`),
    KEY `idx_rri_redemption_id` (`redemption_id`),
    KEY `idx_rri_expires_at` (`expires_at`),
    CONSTRAINT `fk_rri_redemption_id` FOREIGN KEY (`redemption_id`) REFERENCES `reward_redemptions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `chk_rri_status` CHECK (`status` IN ('Available', 'Used', 'Expired', 'Cancelled'))
);

CREATE TABLE IF NOT EXISTS `reward_redemption_item_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `redemption_item_id` BIGINT UNSIGNED NOT NULL,
    `old_status` VARCHAR(20) NULL DEFAULT NULL,
    `new_status` VARCHAR(20) NOT NULL,
    `change_source` VARCHAR(20) NOT NULL,
    `changed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reason` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_rrih_redemption_item_id` (`redemption_item_id`),
    KEY `idx_rrih_changed_by` (`changed_by`),
    CONSTRAINT `fk_rrih_item_id` FOREIGN KEY (`redemption_item_id`) REFERENCES `reward_redemption_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_rrih_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_rrih_old_status` CHECK (
        `old_status` IS NULL
        OR `old_status` IN ('Available', 'Used', 'Expired', 'Cancelled')
    ),
    CONSTRAINT `chk_rrih_new_status` CHECK (
        `new_status` IN ('Available', 'Used', 'Expired', 'Cancelled')
    ),
    CONSTRAINT `chk_rrih_source` CHECK (
        `change_source` IN ('User', 'Partner', 'Admin', 'System')
    ),
    CONSTRAINT `chk_rrih_changed_by` CHECK (
        (
            `change_source` = 'System'
            AND `changed_by` IS NULL
        )
        OR
        (
            `change_source` IN ('User', 'Partner', 'Admin')
            AND `changed_by` IS NOT NULL
        )
    ),
    CONSTRAINT `chk_rrih_status_transition` CHECK (
        (
            `old_status` IS NULL
            AND `new_status` = 'Available'
            AND `change_source` = 'System'
        )
        OR
        (
            `old_status` = 'Available'
            AND `new_status` = 'Used'
            AND `change_source` = 'Partner'
        )
        OR
        (
            `old_status` = 'Available'
            AND `new_status` = 'Expired'
            AND `change_source` = 'System'
        )
        OR
        (
            `old_status` IN ('Available', 'Expired')
            AND `new_status` = 'Cancelled'
            AND `change_source` IN ('User', 'Admin')
        )
    ),
    CONSTRAINT `chk_rrih_admin_cancellation_reason` CHECK (
        `change_source` <> 'Admin'
        OR (
            `new_status` = 'Cancelled'
            AND `reason` IS NOT NULL
            AND CHAR_LENGTH(TRIM(`reason`)) > 0
        )
    )
);

-- =============================================================================
-- Modul 7: Points Management
-- =============================================================================

CREATE TABLE IF NOT EXISTS `points_transactions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `type` VARCHAR(20) NOT NULL,
    `amount` BIGINT NOT NULL,
    `balance_before` BIGINT UNSIGNED NOT NULL,
    `balance_after` BIGINT UNSIGNED NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `adjusted_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `event_registration_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reward_redemption_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reward_redemption_item_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_pt_event_registration` (`event_registration_id`),
    UNIQUE KEY `uk_pt_reward_redemption` (`reward_redemption_id`),
    UNIQUE KEY `uk_pt_reward_redemption_item` (`reward_redemption_item_id`),
    KEY `idx_pt_user_type` (`user_id`, `type`),
    KEY `idx_pt_created_at` (`created_at`),
    KEY `idx_pt_adjusted_by` (`adjusted_by`),
    CONSTRAINT `fk_pt_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_pt_adjusted_by` FOREIGN KEY (`adjusted_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_pt_event_registration_id` FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_pt_reward_redemption_id` FOREIGN KEY (`reward_redemption_id`) REFERENCES `reward_redemptions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_pt_reward_redemption_item_id` FOREIGN KEY (`reward_redemption_item_id`) REFERENCES `reward_redemption_items` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_pt_type` CHECK (
        `type` IN ('Earn', 'Redeem', 'Refund', 'Adjustment')
    ),
    CONSTRAINT `chk_pt_amount_not_zero` CHECK (
        `amount` <> 0
    ),
    CONSTRAINT `chk_pt_balance_before` CHECK (
        `balance_before` <= 9223372036854775807
    ),
    CONSTRAINT `chk_pt_balance_after` CHECK (
        `balance_after` <= 9223372036854775807
    ),
    CONSTRAINT `chk_pt_balance_calculation` CHECK (
        CAST(`balance_before` AS SIGNED) + `amount`
        = CAST(`balance_after` AS SIGNED)
    ),
    CONSTRAINT `chk_pt_description` CHECK (
        CHAR_LENGTH(TRIM(`description`)) > 0
    ),
    CONSTRAINT `chk_pt_transaction_source` CHECK (
        (
            `type` = 'Earn'
            AND `amount` > 0
            AND `event_registration_id` IS NOT NULL
            AND `reward_redemption_id` IS NULL
            AND `reward_redemption_item_id` IS NULL
            AND `adjusted_by` IS NULL
        )
        OR
        (
            `type` = 'Redeem'
            AND `amount` < 0
            AND `event_registration_id` IS NULL
            AND `reward_redemption_id` IS NOT NULL
            AND `reward_redemption_item_id` IS NULL
            AND `adjusted_by` IS NULL
        )
        OR
        (
            `type` = 'Refund'
            AND `amount` > 0
            AND `event_registration_id` IS NULL
            AND `reward_redemption_id` IS NULL
            AND `reward_redemption_item_id` IS NOT NULL
            AND `adjusted_by` IS NULL
        )
        OR
        (
            `type` = 'Adjustment'
            AND `event_registration_id` IS NULL
            AND `reward_redemption_id` IS NULL
            AND `reward_redemption_item_id` IS NULL
            AND `adjusted_by` IS NOT NULL
        )
    )
);

-- =============================================================================
-- Modul 8: Level Management (Histori Pencapaian Level)
-- =============================================================================

CREATE TABLE IF NOT EXISTS `user_level_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `level_id` BIGINT UNSIGNED NOT NULL,
    `source_points_transaction_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `achieved_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_level` (`user_id`, `level_id`),
    KEY `idx_ulh_source_pt_id` (`source_points_transaction_id`),
    KEY `idx_ulh_level_id` (`level_id`),
    CONSTRAINT `fk_ulh_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ulh_level_id` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ulh_source_pt_id` FOREIGN KEY (`source_points_transaction_id`) REFERENCES `points_transactions` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
);

-- =============================================================================
-- Modul 9: Badge Management
-- =============================================================================

CREATE TABLE IF NOT EXISTS `badge_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL DEFAULT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_badge_categories_name` (`name`)
);

CREATE TABLE IF NOT EXISTS `badges` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `criteria_logic` VARCHAR(10) NOT NULL DEFAULT 'AND',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_badges_category_id` (`category_id`),
    CONSTRAINT `fk_badges_category_id` FOREIGN KEY (`category_id`) REFERENCES `badge_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_badges_logic` CHECK (`criteria_logic` IN ('AND', 'OR'))
);

CREATE TABLE IF NOT EXISTS `badge_criteria` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `badge_id` BIGINT UNSIGNED NOT NULL,
    `criteria_type` VARCHAR(50) NOT NULL,
    `threshold` BIGINT UNSIGNED NOT NULL,
    `event_category_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `event_category_key` BIGINT UNSIGNED GENERATED ALWAYS AS (
        COALESCE(`event_category_id`, 0)
    ) STORED,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),

    UNIQUE KEY `uk_bc_badge_type_category` (
        `badge_id`,
        `criteria_type`,
        `event_category_key`
    ),

    KEY `idx_bc_event_category_id` (`event_category_id`),

    CONSTRAINT `fk_bc_badge_id`
        FOREIGN KEY (`badge_id`)
        REFERENCES `badges` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT `fk_bc_event_category_id`
        FOREIGN KEY (`event_category_id`)
        REFERENCES `event_categories` (`id`)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT,

    CONSTRAINT `chk_bc_criteria_type` CHECK (
        `criteria_type` IN (
            'completed_events',
            'total_earned_points',
            'completed_events_in_category'
        )
    ),

    CONSTRAINT `chk_bc_threshold`
        CHECK (`threshold` > 0),

    CONSTRAINT `chk_bc_event_category` CHECK (
        (
            `criteria_type` = 'completed_events_in_category'
            AND `event_category_id` IS NOT NULL
        )
        OR
        (
            `criteria_type` IN (
                'completed_events',
                'total_earned_points'
            )
            AND `event_category_id` IS NULL
        )
    ),

    CONSTRAINT `chk_bc_event_category_positive` CHECK (
        `event_category_id` IS NULL
        OR `event_category_id` > 0
    )
);

CREATE TABLE IF NOT EXISTS `user_badges` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `badge_id` BIGINT UNSIGNED NOT NULL,
    `awarded_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_badges` (`user_id`, `badge_id`),
    KEY `idx_ub_badge_id` (`badge_id`),
    CONSTRAINT `fk_ub_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ub_badge_id` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
);

