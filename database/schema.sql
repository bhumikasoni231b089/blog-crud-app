-- ApexPlanet Internship - Task 1 & 2 & 4
-- Database: blog

CREATE DATABASE IF NOT EXISTS blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog;

-- Task 2: users table (extended in Task 4 with `role`)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,      -- stores password_hash() output, never plain text
    role ENUM('admin', 'editor') NOT NULL DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Task 2: posts table
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Helpful index for the Task 3 search feature (title/content lookups)
CREATE FULLTEXT INDEX idx_posts_search ON posts (title, content);

-- Seed one admin account so you can log in immediately.
-- Username: admin | Password: Admin@123
-- (This hash was generated with PHP's password_hash(); change the password after first login.)
INSERT INTO users (username, password, role)
VALUES ('admin', '$2b$10$/z8CqPm3vIP2dRObJBNQ5uNrM6ot/Hzb.8hh8V0JWzViWQ33bBS4G', 'admin')
ON DUPLICATE KEY UPDATE username = username;
