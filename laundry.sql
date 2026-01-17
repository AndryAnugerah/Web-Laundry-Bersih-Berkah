/* =====================================================
   DATABASE
   ===================================================== */
CREATE DATABASE laundry_sepatu;
USE laundry_sepatu;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, phone, password, role) VALUES
('Dapa Admin', 'dapa@admin.com', '081234567890', 'admin123', 'admin');
CREATE TABLE shoe_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT
);

INSERT INTO shoe_types (type_name, description) VALUES
('Sneakers', 'Sepatu kasual / harian'),
('Flat Shoes', 'Sepatu datar dan ringan'),
('Running', 'Sepatu olahraga / lari');

CREATE TABLE service_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shoe_type_id INT NOT NULL,

    service_type ENUM(
        'Fast Cleaning',
        'Deep Cleaning',
        'Repaint'
    ) NOT NULL,

    price INT NOT NULL,

    FOREIGN KEY (shoe_type_id)
        REFERENCES shoe_types(id)
        ON DELETE CASCADE,

    UNIQUE (shoe_type_id, service_type)
);

INSERT INTO service_prices (shoe_type_id, service_type, price) VALUES
-- Sneakers
(1, 'Fast Cleaning', 100000),
(1, 'Deep Cleaning', 150000),
(1, 'Repaint', 200000),

-- Flat Shoes
(2, 'Fast Cleaning', 75000),
(2, 'Deep Cleaning', 100000),
(2, 'Repaint', 1400000),

-- Running
(3, 'Fast Cleaning', 200000),
(3, 'Deep Cleaning', 250000),
(3, 'Repaint', 170000);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,

    shoe_type_name VARCHAR(50) NOT NULL,
    service_type_name VARCHAR(50) NOT NULL,

    pickup_address TEXT,
    contact_phone VARCHAR(20),

    total_price INT NOT NULL,

    order_status ENUM(
        'pending',
        'diproses',
        'selesai'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE payment_methods (
    id INT AUTO_INCREMENT PRIMARY KEY,
    method_name VARCHAR(50) NOT NULL UNIQUE
);

INSERT INTO payment_methods (method_name) VALUES
('Transfer Bank'),
('QRIS'),
('Bayar di Tempat');

CREATE TABLE banks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bank_name VARCHAR(50) NOT NULL UNIQUE,
    account_number VARCHAR(50) NOT NULL,
    account_holder VARCHAR(100) NOT NULL
);

INSERT INTO banks (bank_name, account_number, account_holder) VALUES
('BNI', '1234567890', 'Laundry Sepatu'),
('BCA', '0987654321', 'Laundry Sepatu'),
('Mandiri', '1122334455', 'Laundry Sepatu');

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,

    payment_method_name VARCHAR(50) NOT NULL,
    bank_name VARCHAR(50) DEFAULT NULL,

    payment_status ENUM(
        'pending',
        'paid',
        'failed'
    ) DEFAULT 'pending',

    payment_date TIMESTAMP NULL,

    FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE
);

ALTER TABLE orders
ADD approval_status ENUM('pending','approved','rejected')
DEFAULT 'pending'
AFTER order_status;

ALTER TABLE orders
ADD catatan TEXT NULL
AFTER service_type_name;

ALTER TABLE orders
ADD payment_method VARCHAR(50) NULL AFTER catatan,
ADD admin_note TEXT NULL AFTER payment_method;

ALTER TABLE orders DROP COLUMN payment_method;

ALTER TABLE payments
MODIFY payment_status ENUM('pending','paid','refund') DEFAULT 'pending';

ALTER TABLE users
ADD last_login DATETIME NULL;

ALTER TABLE orders
ADD process_status ENUM('pickup','proses','selesai')
NOT NULL DEFAULT 'pickup'
AFTER approval_status;
