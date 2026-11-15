CREATE TABLE IF NOT EXISTS `reward_stock_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reward_id` BIGINT UNSIGNED NOT NULL,
    `old_quantity` INT UNSIGNED NULL DEFAULT NULL,
    `new_quantity` INT UNSIGNED NULL DEFAULT NULL,
    `change_source` VARCHAR(30) NOT NULL,
    `changed_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reason` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_rsh_reward_id` (`reward_id`),
    KEY `idx_rsh_changed_by` (`changed_by`),
    CONSTRAINT `fk_rsh_reward_id` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_rsh_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_rsh_source` CHECK (`change_source` IN ('Initial', 'Manual_Adjustment', 'Redemption', 'Cancellation')),
    CONSTRAINT `chk_rsh_quantity_changed` CHECK (
        NOT (`old_quantity` <=> `new_quantity`)
    ),
    CONSTRAINT `chk_rsh_changed_by` CHECK (
        (
            `change_source` IN ('Initial', 'Manual_Adjustment')
            AND `changed_by` IS NOT NULL
        )
        OR
        (
            `change_source` IN ('Redemption', 'Cancellation')
            AND `changed_by` IS NULL
        )
    )
);