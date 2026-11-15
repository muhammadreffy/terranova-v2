CREATE TABLE IF NOT EXISTS `points_transactions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `type` VARCHAR(20) NOT NULL,
    `amount` BIGINT NOT NULL,
    `balance_before` BIGINT UNSIGNED NOT NULL,
    `balance_after` BIGINT UNSIGNED NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `adjusted_by` BIGINT UNSIGNED NULL DEFAULT NULL,
    `event_registration_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reward_redemption_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `reward_redemption_item_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_pt_event_registration` (`event_registration_id`),
    UNIQUE KEY `uk_pt_reward_redemption` (`reward_redemption_id`),
    UNIQUE KEY `uk_pt_reward_redemption_item` (`reward_redemption_item_id`),
    KEY `idx_pt_user_type` (`user_id`, `type`),
    KEY `idx_pt_created_at` (`created_at`),
    KEY `idx_pt_adjusted_by` (`adjusted_by`),
    CONSTRAINT `fk_pt_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_pt_adjusted_by` FOREIGN KEY (`adjusted_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_pt_event_registration_id` FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_pt_reward_redemption_id` FOREIGN KEY (`reward_redemption_id`) REFERENCES `reward_redemptions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `fk_pt_reward_redemption_item_id` FOREIGN KEY (`reward_redemption_item_id`) REFERENCES `reward_redemption_items` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT `chk_pt_type` CHECK (
        `type` IN ('Earn', 'Redeem', 'Refund', 'Adjustment')
    ),
    CONSTRAINT `chk_pt_amount_not_zero` CHECK (
        `amount` <> 0
    ),
    CONSTRAINT `chk_pt_balance_before` CHECK (
        `balance_before` <= 9223372036854775807
    ),
    CONSTRAINT `chk_pt_balance_after` CHECK (
        `balance_after` <= 9223372036854775807
    ),
    CONSTRAINT `chk_pt_balance_calculation` CHECK (
        CAST(`balance_before` AS SIGNED) + `amount`
        = CAST(`balance_after` AS SIGNED)
    ),
    CONSTRAINT `chk_pt_description` CHECK (
        CHAR_LENGTH(TRIM(`description`)) > 0
    ),
    CONSTRAINT `chk_pt_transaction_source` CHECK (
        (
            `type` = 'Earn'
            AND `amount` > 0
            AND `event_registration_id` IS NOT NULL
            AND `reward_redemption_id` IS NULL
            AND `reward_redemption_item_id` IS NULL
            AND `adjusted_by` IS NULL
        )
        OR
        (
            `type` = 'Redeem'
            AND `amount` < 0
            AND `event_registration_id` IS NULL
            AND `reward_redemption_id` IS NOT NULL
            AND `reward_redemption_item_id` IS NULL
            AND `adjusted_by` IS NULL
        )
        OR
        (
            `type` = 'Refund'
            AND `amount` > 0
            AND `event_registration_id` IS NULL
            AND `reward_redemption_id` IS NULL
            AND `reward_redemption_item_id` IS NOT NULL
            AND `adjusted_by` IS NULL
        )
        OR
        (
            `type` = 'Adjustment'
            AND `event_registration_id` IS NULL
            AND `reward_redemption_id` IS NULL
            AND `reward_redemption_item_id` IS NULL
            AND `adjusted_by` IS NOT NULL
        )
    )
);