CREATE TABLE IF NOT EXISTS `user_level_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `level_id` BIGINT UNSIGNED NOT NULL,
    `source_points_transaction_id` BIGINT UNSIGNED NULL DEFAULT NULL,
    `achieved_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_user_level` (`user_id`, `level_id`),
    KEY `idx_ulh_source_pt_id` (`source_points_transaction_id`),
    KEY `idx_ulh_level_id` (`level_id`),
    CONSTRAINT `fk_ulh_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ulh_level_id` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ulh_source_pt_id` FOREIGN KEY (`source_points_transaction_id`) REFERENCES `points_transactions` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
);