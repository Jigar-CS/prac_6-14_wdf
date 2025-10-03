-- Event Management Portal Database Schema
-- Practice 8 - XAMPP Compatible Database Setup
-- Compatible with XAMPP v3.3.0+ (MySQL 8.0+)
-- Run this script in phpMyAdmin or MySQL command line

-- Set proper SQL mode for XAMPP
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- Disable foreign key checks temporarily for clean setup
SET FOREIGN_KEY_CHECKS = 0;

-- Create Database with XAMPP-compatible settings
CREATE DATABASE IF NOT EXISTS `event_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `event_management`;

-- Show current database for confirmation
SELECT DATABASE() as current_database;

-- --------------------------------------------------------

-- Drop tables in correct order (child tables first)
DROP TABLE IF EXISTS `event_registrations`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `users`;

-- Drop views that might depend on tables
DROP VIEW IF EXISTS `event_summary`;

-- --------------------------------------------------------

-- Table structure for table `users` (XAMPP compatible)
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample user data (XAMPP compatible with error handling)
INSERT IGNORE INTO `users` (`id`, `username`, `email`, `password`, `name`, `created_at`) VALUES
(1, 'admin', 'admin@eventportal.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', current_timestamp()),
(2, 'john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', current_timestamp()),
(3, 'jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', current_timestamp());

-- --------------------------------------------------------

-- Table structure for table `events` (XAMPP compatible)
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int(11) DEFAULT 0,
  `status` enum('active','cancelled','completed') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_events_created_by` (`created_by`),
  CONSTRAINT `fk_events_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample event data (XAMPP compatible with updated dates)
INSERT IGNORE INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `location`, `capacity`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'PHP Workshop 2025', 'Learn modern PHP development techniques and best practices in this comprehensive workshop.', '2025-12-15', '10:00:00', 'Tech Conference Center, Main Hall', 50, 'active', 1, current_timestamp(), current_timestamp()),
(2, 'MySQL Database Optimization', 'Deep dive into MySQL performance tuning and query optimization strategies.', '2025-12-20', '14:00:00', 'Database Training Room B', 30, 'active', 1, current_timestamp(), current_timestamp()),
(3, 'Web Development Bootcamp', 'Intensive bootcamp covering HTML, CSS, JavaScript, PHP, and MySQL.', '2026-01-05', '09:00:00', 'Coding Academy, Room 201', 25, 'active', 2, current_timestamp(), current_timestamp()),
(4, 'React.js Fundamentals', 'Introduction to React.js for beginners with hands-on projects.', '2026-01-10', '15:30:00', 'Innovation Hub, Lab 3', 40, 'active', 2, current_timestamp(), current_timestamp()),
(5, 'API Development with PHP', 'Building RESTful APIs using PHP and modern frameworks.', '2026-01-15', '11:00:00', 'Developer Center, Workshop Room', 35, 'active', 3, current_timestamp(), current_timestamp()),
(6, 'Database Design Principles', 'Learn the fundamentals of database design and normalization.', '2026-01-20', '13:00:00', 'Training Center, Room A', 20, 'completed', 1, current_timestamp(), current_timestamp()),
(7, 'JavaScript ES6+ Features', 'Explore modern JavaScript features and best practices.', '2026-01-25', '16:00:00', 'Code Academy, Main Lab', 45, 'active', 2, current_timestamp(), current_timestamp());

-- --------------------------------------------------------

-- Table structure for table `event_registrations` (XAMPP compatible)
CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_registration` (`event_id`, `user_id`),
  KEY `fk_registrations_event` (`event_id`),
  KEY `fk_registrations_user` (`user_id`),
  CONSTRAINT `fk_registrations_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_registrations_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample registration data (XAMPP compatible)
INSERT IGNORE INTO `event_registrations` (`id`, `event_id`, `user_id`, `registration_date`, `status`) VALUES
(1, 1, 2, current_timestamp(), 'confirmed'),
(2, 1, 3, current_timestamp(), 'confirmed'),
(3, 2, 2, current_timestamp(), 'pending'),
(4, 3, 3, current_timestamp(), 'confirmed'),
(5, 4, 1, current_timestamp(), 'confirmed');

-- --------------------------------------------------------

-- --------------------------------------------------------

-- Views for reporting (recreate after tables)
CREATE OR REPLACE VIEW `event_summary` AS
SELECT 
    e.id,
    e.title,
    e.event_date,
    e.event_time,
    e.location,
    e.capacity,
    e.status,
    u.name as created_by_name,
    COUNT(r.id) as registration_count,
    e.created_at
FROM events e
LEFT JOIN users u ON e.created_by = u.id
LEFT JOIN event_registrations r ON e.id = r.event_id AND r.status = 'confirmed'
GROUP BY e.id, e.title, e.event_date, e.event_time, e.location, e.capacity, e.status, u.name, e.created_at
ORDER BY e.event_date ASC;

-- --------------------------------------------------------

-- Additional indexes for performance (XAMPP safe)
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_events_date` (`event_date`);
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_events_location` (`location`);
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_events_capacity` (`capacity`);
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_events_status` (`status`);
ALTER TABLE `users` ADD INDEX IF NOT EXISTS `idx_users_name` (`name`);
ALTER TABLE `event_registrations` ADD INDEX IF NOT EXISTS `idx_registrations_status` (`status`);
ALTER TABLE `event_registrations` ADD INDEX IF NOT EXISTS `idx_registrations_date` (`registration_date`);

-- --------------------------------------------------------

-- Sample queries demonstrating functionality

-- 1. SELECT Operation: Get latest 5 events
-- SELECT * FROM events ORDER BY created_at DESC LIMIT 5;

-- 2. INSERT Operation: Add new event
-- INSERT INTO events (title, description, event_date, event_time, location, capacity, created_by) 
-- VALUES ('New Event', 'Event description', '2025-02-01', '10:00:00', 'Venue Name', 50, 1);

-- 3. UPDATE Operation: Modify event details
-- UPDATE events SET title = 'Updated Title', description = 'Updated description' WHERE id = 1;

-- 4. DELETE Operation: Remove event
-- DELETE FROM events WHERE id = 1;

-- 5. Complex query: Events with creator names
-- SELECT e.*, u.name as creator_name 
-- FROM events e 
-- JOIN users u ON e.created_by = u.id 
-- ORDER BY e.event_date ASC;

-- --------------------------------------------------------

-- Database Statistics
SELECT 
    'Database Statistics' as info,
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM events) as total_events,
    (SELECT COUNT(*) FROM event_registrations) as total_registrations;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Set AUTO_INCREMENT starting values for XAMPP
ALTER TABLE `users` AUTO_INCREMENT = 4;
ALTER TABLE `events` AUTO_INCREMENT = 8;
ALTER TABLE `event_registrations` AUTO_INCREMENT = 6;

COMMIT;

-- XAMPP Setup Complete!
-- You can now access phpMyAdmin at: http://localhost/phpmyadmin/
-- Database: event_management
-- Test credentials: admin/password123, john_doe/password123, jane_smith/password123

-- End of XAMPP-compatible dump
-- This schema demonstrates:
-- 1. Primary keys and foreign key relationships (XAMPP compatible)
-- 2. INSERT, SELECT, UPDATE, DELETE operations
-- 3. Data validation through constraints
-- 4. Indexing for performance (with IF NOT EXISTS)
-- 5. Sample data for testing (with INSERT IGNORE)
-- 6. Views for complex reporting
-- 7. Error handling through constraints and relationships
-- 8. XAMPP-specific optimizations and compatibility