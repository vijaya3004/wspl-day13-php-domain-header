
CREATE DATABASE IF NOT EXISTS wspl_clients;

USE wspl_clients;

-- 1. Create plans table
CREATE TABLE plans (
    plan_id INT AUTO_INCREMENT PRIMARY KEY,
    plan_name VARCHAR(100) NOT NULL UNIQUE,
    price DECIMAL(10,2) NOT NULL
);

-- 2. Create clients table
CREATE TABLE clients (
    client_id INT AUTO_INCREMENT PRIMARY KEY,
    plan_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    status VARCHAR(20) DEFAULT 'active',
    FOREIGN KEY (plan_id) REFERENCES plans(plan_id)
);

-- 3. Create domains table
CREATE TABLE domains (
    domain_id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    domain_name VARCHAR(255) NOT NULL UNIQUE,
    extension VARCHAR(20) NOT NULL,
    FOREIGN KEY (client_id) REFERENCES clients(client_id)
);

-- Insert hosting plans
INSERT INTO plans (plan_name, price)
VALUES
('Starter', 299.00),
('Business', 499.00),
('Pro', 899.00);

-- Insert five Tamil Nadu clients
INSERT INTO clients (plan_id, name, email, status)
VALUES
(1, 'Arun Textiles', 'arun@aruntextiles.in', 'active'),
(2, 'Madurai Foods', 'info@maduraifoods.in', 'active'),
(1, 'Salem Traders', 'contact@salemtraders.in', 'active'),
(3, 'Kovai Fashion', 'hello@kovaifashion.in', 'active'),
(2, 'Tirunelveli Stores', 'support@tirunelvelistores.in', 'active');

-- Insert three domains
INSERT INTO domains (client_id, domain_name, extension)
VALUES
(1, 'aruntextiles.in', '.in'),
(2, 'maduraifoods.in', '.in'),
(3, 'salemtraders.in', '.in');
