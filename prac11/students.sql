-- Practice 11: Student Data Management System
-- XAMPP Compatible SQL Setup
-- Compatible with XAMPP v3.3.0+ (MySQL 8.0+)

-- Set proper SQL mode for XAMPP
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

-- Create database with XAMPP-compatible settings
CREATE DATABASE IF NOT EXISTS `student_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `student_db`;

-- Drop existing tables if they exist (for fresh start)
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS departments;

-- Create departments table (XAMPP compatible)
CREATE TABLE `departments` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
    `code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `name` (`name`),
    UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create students table with foreign key to departments (XAMPP compatible)
CREATE TABLE `students` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `student_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
    `first_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
    `last_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
    `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
    `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `department_id` int(11) NOT NULL,
    `admission_date` date NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `student_id` (`student_id`),
    UNIQUE KEY `email` (`email`),
    KEY `department_id` (`department_id`),
    KEY `idx_name` (`first_name`,`last_name`),
    CONSTRAINT `fk_students_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample departments (XAMPP compatible)
INSERT IGNORE INTO `departments` (`name`, `code`) VALUES 
('Computer Science', 'CS'),
('Information Technology', 'IT'),
('Electronics Engineering', 'ECE'),
('Mechanical Engineering', 'ME'),
('Business Administration', 'MBA');

-- Insert sample students (XAMPP compatible)
INSERT IGNORE INTO `students` (`student_id`, `first_name`, `last_name`, `email`, `phone`, `department_id`, `admission_date`) VALUES 
('STU001', 'John', 'Doe', 'john.doe@email.com', '555-0101', 1, '2025-09-01'),
('STU002', 'Jane', 'Smith', 'jane.smith@email.com', '555-0102', 1, '2025-09-01'),
('STU003', 'Mike', 'Johnson', 'mike.johnson@email.com', '555-0103', 2, '2025-09-01'),
('STU004', 'Sarah', 'Wilson', 'sarah.wilson@email.com', '555-0104', 3, '2025-09-01'),
('STU005', 'David', 'Brown', 'david.brown@email.com', '555-0105', 4, '2025-09-01'),
('STU006', 'Emily', 'Davis', 'emily.davis@email.com', '555-0106', 5, '2025-09-01'),
('STU007', 'Alex', 'Miller', 'alex.miller@email.com', '555-0107', 1, '2025-09-01'),
('STU008', 'Lisa', 'Taylor', 'lisa.taylor@email.com', '555-0108', 2, '2025-09-01'),
('STU009', 'Robert', 'Anderson', 'robert.anderson@email.com', '555-0109', 3, '2025-09-01'),
('STU010', 'Amanda', 'Garcia', 'amanda.garcia@email.com', '555-0110', 4, '2025-09-01');

-- Additional indexes for performance (XAMPP safe)
ALTER TABLE `departments` ADD INDEX IF NOT EXISTS `idx_departments_created` (`created_at`);
ALTER TABLE `students` ADD INDEX IF NOT EXISTS `idx_students_admission` (`admission_date`);
ALTER TABLE `students` ADD INDEX IF NOT EXISTS `idx_students_created` (`created_at`);

-- Set AUTO_INCREMENT starting values
ALTER TABLE `departments` AUTO_INCREMENT = 6;
ALTER TABLE `students` AUTO_INCREMENT = 11;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- XAMPP Setup Complete!
-- Database: student_db
-- Access phpMyAdmin: http://localhost/phpmyadmin/

-- Test queries to verify functionality:

-- 1. SELECT query with JOIN (normalized data retrieval)
SELECT s.student_id, s.first_name, s.last_name, s.email, d.name as department_name, d.code as department_code
FROM students s 
JOIN departments d ON s.department_id = d.id 
ORDER BY s.last_name, s.first_name;

-- 2. Search by name query
SELECT s.*, d.name as department_name 
FROM students s 
JOIN departments d ON s.department_id = d.id 
WHERE s.first_name LIKE '%John%' OR s.last_name LIKE '%Smith%';

-- 3. Count students by department (aggregation)
SELECT d.name, d.code, COUNT(s.id) as student_count 
FROM departments d 
LEFT JOIN students s ON d.id = s.department_id 
GROUP BY d.id, d.name, d.code;

-- 4. Get total number of students
SELECT COUNT(*) as total_students FROM students;