CREATE DATABASE IF NOT EXISTS `analytics_data`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `analytics_data`;

CREATE TABLE `reports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip` VARCHAR(45) NOT NULL,
  `date` BIGINT UNSIGNED NOT NULL,
  `report` TEXT NOT NULL,
  `positive` TINYINT(1) NOT NULL DEFAULT 0,
  `device` VARCHAR(32) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_date` (`date`),
  KEY `idx_ip_date` (`ip`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;