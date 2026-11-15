CREATE TABLE IF NOT EXISTS `reward_redemptions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `reward_id` BIGINT UNSIGNED NOT NULL,
    `reward_name_snapshot` VARCHAR(150) NOT NULL,
    `reward_type_snapshot` VARCHAR(30) NOT NULL,
    `reward_image_snapshot` VARCHAR(255) NOT NULL,
    `unit_points_snapshot` BIGINT UNSIGNED NOT NULL,
    `terms_conditions_snapshot` TEXT NOT NULL,
    `fulfillment_method_snapshot` VARCHAR(50) NOT NULL,
    `fulfillment_instructions_snapshot` TEXT NULL DEFAULT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_reward_redemptions_user_id` (`user_id`),
    KEY `idx_reward_redemptions_reward_id` (`reward_id`),
    CONSTRAINT `fk_redemptions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_redemptions_reward_id` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_redemptions_unit_points` CHECK (`unit_points_snapshot` > 0 AND `unit_points_snapshot` <= 9223372036854775807)
);