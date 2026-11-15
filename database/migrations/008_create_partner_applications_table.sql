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
