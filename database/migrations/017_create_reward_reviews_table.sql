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