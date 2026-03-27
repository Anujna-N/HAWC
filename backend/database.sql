-- Teacher Portal Database Schema
-- Run this if you prefer SQL over migrations

CREATE DATABASE IF NOT EXISTS teacher_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE teacher_portal;

CREATE TABLE IF NOT EXISTS auth_user (
    id          INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email       VARCHAR(255) NOT NULL UNIQUE,
    first_name  VARCHAR(100) NOT NULL,
    last_name   VARCHAR(100) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS teachers (
    id              INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT(11) UNSIGNED NOT NULL UNIQUE,  -- one-to-one
    university_name VARCHAR(255) NOT NULL,
    gender          ENUM('male','female','other') NOT NULL,
    year_joined     INT(4) NOT NULL,
    subject         VARCHAR(150) NOT NULL,
    phone           VARCHAR(20) NOT NULL,
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_teacher_user FOREIGN KEY (user_id) REFERENCES auth_user(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Sample seed data (password = "password123")
INSERT INTO auth_user (email, first_name, last_name, password) VALUES
('admin@test.com', 'Admin', 'User', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('jane@test.com',  'Jane',  'Doe',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO teachers (user_id, university_name, gender, year_joined, subject, phone) VALUES
(1, 'MIT',            'male',   2020, 'Computer Science', '555-0100'),
(2, 'Stanford',       'female', 2019, 'Mathematics',      '555-0101');
