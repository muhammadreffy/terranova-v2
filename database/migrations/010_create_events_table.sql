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
