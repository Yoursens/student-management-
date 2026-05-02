-- ============================================================
--  EduTrack – Complete Database Setup
--  Compatible with: MySQL 5.7+ / MariaDB 10.3+
--  Run this in phpMyAdmin (SQL tab) or MySQL CLI
--  Safe to re-run: drops existing tables first
-- ============================================================

-- Step 1: Create & select database
CREATE DATABASE IF NOT EXISTS ci4_lab_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ci4_lab_db;

-- ============================================================
--  Drop tables in safe order (children first)
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  TABLE: users
--  Stores registered accounts (login / register)
-- ============================================================
CREATE TABLE users (
    id             INT          AUTO_INCREMENT PRIMARY KEY,
    first_name     VARCHAR(100) NOT NULL,
    last_name      VARCHAR(100) NOT NULL,
    username       VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL,
    password       VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email    (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: students
--  Stores student records (full CRUD)
-- ============================================================
CREATE TABLE students (
    id             INT          AUTO_INCREMENT PRIMARY KEY,
    student_number VARCHAR(20)  NOT NULL,
    first_name     VARCHAR(100) NOT NULL,
    last_name      VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL,
    course         VARCHAR(100) DEFAULT NULL,
    created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_students_number (student_number),
    UNIQUE KEY uq_students_email  (email),
    INDEX idx_students_course     (course)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TABLE: password_resets
--  Stores tokens for "Forgot Password" flow
-- ============================================================
CREATE TABLE password_resets (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    email      VARCHAR(150) NOT NULL,
    token      VARCHAR(255) NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME     NOT NULL,

    INDEX idx_pr_email (email),
    INDEX idx_pr_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  SAMPLE DATA: users
--  Default password for all sample users: Admin@1234
--  Hash generated with: password_hash('Admin@1234', PASSWORD_BCRYPT)
-- ============================================================
INSERT INTO users (first_name, last_name, username, email, password) VALUES
(
    'Admin', 'User',
    'admin',
    'admin@edutrack.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
),
(
    'Juan', 'Dela Cruz',
    'juandc',
    'juan@edutrack.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);

-- ============================================================
--  SAMPLE DATA: students
-- ============================================================
INSERT INTO students (student_number, first_name, last_name, email, course) VALUES
('2024-0001', 'Juan',    'Dela Cruz',  'juan@example.com',    'BSIT'),
('2024-0002', 'Maria',   'Santos',     'maria@example.com',   'BSCS'),
('2024-0003', 'Pedro',   'Reyes',      'pedro@example.com',   'BSECE'),
('2024-0004', 'Ana',     'Garcia',     'ana@example.com',     'BSIT'),
('2024-0005', 'Carlos',  'Mendoza',    'carlos@example.com',  'BSCS'),
('2024-0006', 'Liza',    'Villanueva', 'liza@example.com',    'BSBA'),
('2024-0007', 'Ramon',   'Torres',     'ramon@example.com',   'BSCE'),
('2024-0008', 'Cynthia', 'Flores',     'cynthia@example.com', 'BSIT');

-- ============================================================
--  VERIFY: show tables and row counts
-- ============================================================
SELECT 'users'           AS table_name, COUNT(*) AS row_count FROM users
UNION ALL
SELECT 'students'        AS table_name, COUNT(*) AS row_count FROM students
UNION ALL
SELECT 'password_resets' AS table_name, COUNT(*) AS row_count FROM password_resets;