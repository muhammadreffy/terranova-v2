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