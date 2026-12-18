CREATE DATABASE IF NOT EXISTS p13_customer_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE p13_customer_lab;

DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Intentionally weak demo credentials; plaintext is used by the vulnerable login.
INSERT INTO users (username, password, full_name, role) VALUES
('admin', 'admin123', 'Administrator Praktikum', 'admin'),
('staff', 'staff123', 'Staf Praktikum', 'staff');

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    city VARCHAR(80) NOT NULL,
    address VARCHAR(255) NOT NULL,
    internal_notes TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO customers (name,email,phone,city,address,internal_notes) VALUES
('Andi Saputra','andi@example.test','081200000101','Cilacap','Jl. Melati No. 10, Cilacap','Pelanggan prioritas; catatan internal sintetis.'),
('Bunga Lestari','bunga@example.test','081200000102','Purwokerto','Jl. Kenanga No. 12, Purwokerto','Meminta dihubungi pada jam kerja.'),
('Cahyo Pratama','cahyo@example.test','081200000103','Kebumen','Jl. Mawar No. 8, Kebumen','Pernah mengajukan perubahan data.'),
('Dewi Anggraini','dewi@example.test','081200000104','Banjarnegara','Jl. Anggrek No. 4, Banjarnegara','Catatan layanan internal.');

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- LAB VULNERABILITY #6: table exists, but application never inserts audit records.
