CREATE TABLE IF NOT EXISTS `event_category` (
    `event_id` BIGINT UNSIGNED NOT NULL,
    `category_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`event_id`, `category_id`),
    KEY `idx_event_category_category_id` (`category_id`),
    CONSTRAINT `fk_ec_event_id` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ec_category_id` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
);