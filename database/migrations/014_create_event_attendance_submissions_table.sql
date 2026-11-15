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
