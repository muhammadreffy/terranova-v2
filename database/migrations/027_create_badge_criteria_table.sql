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