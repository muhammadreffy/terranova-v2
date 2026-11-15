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