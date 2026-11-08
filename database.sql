CREATE DATABASE IF NOT EXISTS tailor_management
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tailor_management;

CREATE TABLE IF NOT EXISTS customers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    gender ENUM('Male', 'Female', 'Other') DEFAULT NULL,
    date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
