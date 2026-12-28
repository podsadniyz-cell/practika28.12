CREATE DATABASE IF NOT EXISTS landing_ab CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE landing_ab;

CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NULL,
    variant CHAR(1) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ab_stats (
    variant CHAR(1) PRIMARY KEY,
    impressions INT NOT NULL DEFAULT 0,
    conversions INT NOT NULL DEFAULT 0
);
INSERT IGNORE INTO ab_stats (variant, impressions, conversions) VALUES ('A', 0, 0), ('B', 0, 0);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

-- Администратор: логин admin, пароль admin123
INSERT IGNORE INTO users (username, password_hash) VALUES
('admin', '$2b$10$/0kYUr9gyvEzoItu/1x6OeHqhRCBAequ8ZaGoBZPThkA8NKt31gzy');

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20) NOT NULL,
    info VARCHAR(255) NOT NULL DEFAULT '',
    ip VARCHAR(45) NOT NULL DEFAULT '',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
