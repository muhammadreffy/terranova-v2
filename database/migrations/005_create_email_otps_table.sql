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

