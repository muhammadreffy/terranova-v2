CREATE TABLE IF NOT EXISTS `badges` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `criteria_logic` VARCHAR(10) NOT NULL DEFAULT 'AND',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_badges_category_id` (`category_id`),
    CONSTRAINT `fk_badges_category_id` FOREIGN KEY (`category_id`) REFERENCES `badge_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_badges_logic` CHECK (`criteria_logic` IN ('AND', 'OR'))
);