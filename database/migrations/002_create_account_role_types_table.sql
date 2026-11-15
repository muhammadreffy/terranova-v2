CREATE TABLE IF NOT EXISTS `account_role_types` (
    `account_type` VARCHAR(20) NOT NULL,
    `role_id` BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (`account_type`, `role_id`),
    CONSTRAINT `fk_art_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `chk_art_account_type` CHECK (`account_type` IN ('personal', 'business', 'admin'))
);