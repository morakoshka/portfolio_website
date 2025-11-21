-- SQL schema for the portfolio website

CREATE DATABASE IF NOT EXISTS `portfolio_website` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `portfolio_website`;

CREATE TABLE IF NOT EXISTS `images` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    `mime` VARCHAR(100) NOT NULL,
    `data` LONGBLOB NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `image_category` (
    `image_id` INT NOT NULL,
    `category_id` INT NOT NULL,
    PRIMARY KEY (`image_id`, `category_id`),
    FOREIGN KEY (`image_id`) REFERENCES `images`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;