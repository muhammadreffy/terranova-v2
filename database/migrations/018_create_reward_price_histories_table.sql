CREATE TABLE IF NOT EXISTS `reward_price_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reward_id` BIGINT UNSIGNED NOT NULL,
    `old_price` BIGINT UNSIGNED NOT NULL,
    `new_price` BIGINT UNSIGNED NOT NULL,
    `changed_by` BIGINT UNSIGNED NOT NULL,
    `reason` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_rph_reward_id` (`reward_id`),
    KEY `idx_rph_changed_by` (`changed_by`),
    CONSTRAINT `fk_rph_reward_id` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_rph_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_rph_old_price` CHECK (`old_price` > 0 AND `old_price` <= 9223372036854775807),
    CONSTRAINT `chk_rph_new_price` CHECK (`new_price` > 0 AND `new_price` <= 9223372036854775807),
    CONSTRAINT `chk_rph_prices_differ` CHECK (`old_price` <> `new_price`)
);
