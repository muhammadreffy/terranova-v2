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

