CREATE TABLE IF NOT EXISTS `levels` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL DEFAULT NULL,
    `image` VARCHAR(255) NOT NULL,
    `min_total_points` BIGINT UNSIGNED NOT NULL,
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `active_min_total_points` BIGINT UNSIGNED GENERATED ALWAYS AS (
        CASE WHEN `is_active` = 1 THEN `min_total_points` ELSE NULL END
    ) STORED,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_levels_name` (`name`),
    UNIQUE KEY `uk_levels_active_min_total_points` (`active_min_total_points`),
    CONSTRAINT `chk_levels_min_total_points` CHECK (`min_total_points` <= 9223372036854775807)
);