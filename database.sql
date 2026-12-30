CREATE DATABASE IF NOT EXISTS tailorsmate_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tailorsmate_db;

CREATE TABLE IF NOT EXISTS customers (
    customer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    gender ENUM('Male', 'Female', 'Other') DEFAULT NULL,
    date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS measurements (
    measurement_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    garment_type VARCHAR(40) NOT NULL,
    neck DECIMAL(6,2) DEFAULT NULL,
    chest DECIMAL(6,2) DEFAULT NULL,
    bust DECIMAL(6,2) DEFAULT NULL,
    under_bust DECIMAL(6,2) DEFAULT NULL,
    bust_span DECIMAL(6,2) DEFAULT NULL,
    shoulder_to_bust DECIMAL(6,2) DEFAULT NULL,
    shoulder DECIMAL(6,2) DEFAULT NULL,
    sleeve_length DECIMAL(6,2) DEFAULT NULL,
    armhole DECIMAL(6,2) DEFAULT NULL,
    bicep DECIMAL(6,2) DEFAULT NULL,
    wrist DECIMAL(6,2) DEFAULT NULL,
    shirt_length DECIMAL(6,2) DEFAULT NULL,
    blouse_length DECIMAL(6,2) DEFAULT NULL,
    dress_length DECIMAL(6,2) DEFAULT NULL,
    skirt_length DECIMAL(6,2) DEFAULT NULL,
    waist_to_knee DECIMAL(6,2) DEFAULT NULL,
    waist DECIMAL(6,2) DEFAULT NULL,
    hip DECIMAL(6,2) DEFAULT NULL,
    thigh DECIMAL(6,2) DEFAULT NULL,
    knee DECIMAL(6,2) DEFAULT NULL,
    trouser_length DECIMAL(6,2) DEFAULT NULL,
    trouser_bottom DECIMAL(6,2) DEFAULT NULL,
    notes TEXT DEFAULT NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_measurements_customer FOREIGN KEY (customer_id)
        REFERENCES customers (customer_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    clothing_type VARCHAR(80) NOT NULL,
    fabric VARCHAR(120) DEFAULT NULL,
    colour VARCHAR(60) DEFAULT NULL,
    order_date DATE NOT NULL,
    delivery_date DATE NOT NULL,
    total_cost DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    amount_paid DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    balance DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('Pending', 'In Progress', 'Ready', 'Delivered') NOT NULL DEFAULT 'Pending',
    notes TEXT DEFAULT NULL,
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id)
        REFERENCES customers (customer_id) ON DELETE CASCADE
);
