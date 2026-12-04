/**
 * MySQL
 */

DROP TABLE IF EXISTS `post`;
CREATE TABLE `post` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `status_id` INT NOT NULL,
  `updated_at` INT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `post_lang`;
CREATE TABLE `post_lang` (
  `post_id` INT NOT NULL,
  `lang_id` VARCHAR(5) NOT NULL,
  `title` VARCHAR(128) NOT NULL,
  `description` TEXT NOT NULL,
  PRIMARY KEY (`post_id`, `lang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `status`;
CREATE TABLE `status` (
  `id` INT NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `status_lang`;
CREATE TABLE `status_lang` (
  `status_id` INT NOT NULL,
  `lang_id` VARCHAR(5) NOT NULL,
  `title` VARCHAR(128) NOT NULL,
  PRIMARY KEY (`status_id`, `lang_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `lang`;
CREATE TABLE `lang` (
  `id` VARCHAR(2) NOT NULL,
  `locale` VARCHAR(8) NOT NULL,
  `name` VARCHAR(32) NOT NULL,
  `status` SMALLINT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
