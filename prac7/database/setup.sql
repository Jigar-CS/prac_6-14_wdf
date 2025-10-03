-- XAMPP MySQL Setup for Login System
-- Compatible with XAMPP v3.3.0+ (MySQL 8.0+)
-- Run this script in phpMyAdmin or MySQL command line

-- Set proper SQL mode for XAMPP
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Create database with proper charset for XAMPP
CREATE DATABASE IF NOT EXISTS `login_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `login_system`;

-- Create users table with XAMPP MySQL compatibility
CREATE TABLE IF NOT EXISTS `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
    `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
    `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
    `remember_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `last_login` timestamp NULL DEFAULT NULL,
    `is_active` tinyint(1) NOT NULL DEFAULT 1,
    `failed_attempts` int(11) NOT NULL DEFAULT 0,
    `locked_until` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create sessions table for database session storage (XAMPP compatible)
CREATE TABLE IF NOT EXISTS `user_sessions` (
    `id` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
    `user_id` int(11) DEFAULT NULL,
    `data` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `expires_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add foreign key constraint for sessions table (XAMPP safe method)
-- Note: If you get constraint errors, you can skip this and add it manually later
-- Or drop the database completely and recreate it

-- Method 1: Try to add constraint (may fail if already exists)
-- ALTER TABLE `user_sessions` ADD CONSTRAINT `fk_user_sessions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

-- Method 2: Alternative - Create the constraint during table creation
-- If the above fails, drop the user_sessions table and recreate it with the constraint:
DROP TABLE IF EXISTS `user_sessions`;
CREATE TABLE `user_sessions` (
    `id` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
    `user_id` int(11) DEFAULT NULL,
    `data` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `expires_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    CONSTRAINT `fk_user_sessions_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create login_attempts table for security logging (XAMPP compatible)
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `success` tinyint(1) NOT NULL DEFAULT 0,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample users for testing (passwords are hashed)
-- Default password for all test users is 'password123'
-- Using XAMPP-compatible INSERT syntax
INSERT IGNORE INTO `users` (`username`, `password`, `email`, `created_at`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com', current_timestamp()),
('testuser', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'test@example.com', current_timestamp()),
('demouser', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'demo@example.com', current_timestamp());

-- Create additional indexes for better performance (XAMPP safe - ignores if exists)
-- Note: These will fail silently if indexes already exist, which is fine

-- Users table indexes
ALTER TABLE `users` ADD INDEX IF NOT EXISTS `idx_users_remember_token` (`remember_token`);
ALTER TABLE `users` ADD INDEX IF NOT EXISTS `idx_users_last_login` (`last_login`);
ALTER TABLE `users` ADD INDEX IF NOT EXISTS `idx_users_is_active` (`is_active`);

-- Login attempts table indexes  
ALTER TABLE `login_attempts` ADD INDEX IF NOT EXISTS `idx_login_attempts_username` (`username`);
ALTER TABLE `login_attempts` ADD INDEX IF NOT EXISTS `idx_login_attempts_ip` (`ip_address`);
ALTER TABLE `login_attempts` ADD INDEX IF NOT EXISTS `idx_login_attempts_created` (`created_at`);

-- User sessions table indexes
ALTER TABLE `user_sessions` ADD INDEX IF NOT EXISTS `idx_sessions_expires` (`expires_at`);
ALTER TABLE `user_sessions` ADD INDEX IF NOT EXISTS `idx_sessions_created` (`created_at`);

-- Set AUTO_INCREMENT starting values for XAMPP
ALTER TABLE `users` AUTO_INCREMENT = 1;
ALTER TABLE `login_attempts` AUTO_INCREMENT = 1;

-- Commit the transaction
COMMIT;

-- XAMPP Setup Complete!
-- You can now access phpMyAdmin at: http://localhost/phpmyadmin/
-- Database: login_system
-- Test credentials: admin/password123, testuser/password123, demouser/password123