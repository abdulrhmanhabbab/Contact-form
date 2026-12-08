-- MySQL / MariaDB. This file does not delete existing data.
CREATE DATABASE IF NOT EXISTS php_lab_day5 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_lab_day5;
CREATE TABLE IF NOT EXISTS messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
