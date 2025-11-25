-- Create database
CREATE DATABASE IF NOT EXISTS smartbudget CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartbudget;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    role ENUM('user', 'gestionnaire', 'admin') DEFAULT 'user',
    avatar VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    email_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(255),
    reset_token VARCHAR(255),
    reset_expires DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    type ENUM('income', 'expense') NOT NULL,
    color VARCHAR(7) DEFAULT '#007bff',
    icon VARCHAR(50),
    is_default BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Accounts table
CREATE TABLE accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    type ENUM('courant', 'epargne', 'investissement') DEFAULT 'courant',
    balance DECIMAL(10,2) DEFAULT 0.00,
    currency VARCHAR(3) DEFAULT 'EUR',
    color VARCHAR(7) DEFAULT '#007bff',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default categories
INSERT INTO categories (name, type, is_default, color, icon) VALUES
('Salaire', 'income', TRUE, '#28a745', 'money-bill'),
('Prime', 'income', TRUE, '#20c997', 'gift'),
('Investissements', 'income', TRUE, '#17a2b8', 'chart-line'),
('Autre revenu', 'income', TRUE, '#6f42c1', 'coins'),
('Alimentation', 'expense', TRUE, '#dc3545', 'shopping-cart'),
('Logement', 'expense', TRUE, '#fd7e14', 'home'),
('Transport', 'expense', TRUE, '#ffc107', 'car'),
('Loisirs', 'expense', TRUE, '#e83e8c', 'film'),
('Santé', 'expense', TRUE, '#6f42c1', 'heart'),
('Éducation', 'expense', TRUE, '#20c997', 'book'),
('Autre dépense', 'expense', TRUE, '#6c757d', 'receipt');

-- Insert a test user (password: 123456)
INSERT INTO users (email, password, first_name, last_name) VALUES 
('test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jean', 'Dupont');