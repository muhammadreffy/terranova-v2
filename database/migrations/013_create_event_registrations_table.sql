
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
