-- Practice 11: Enhanced Student Data Management System
-- XAMPP Compatible SQL Setup with all required columns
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
DROP TABLE IF EXISTS courses;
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

-- Create courses table (XAMPP compatible)
CREATE TABLE `courses` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
    `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
    `credits` int(3) DEFAULT 3,
    `department_id` int(11) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `code` (`code`),
    KEY `department_id` (`department_id`),
    CONSTRAINT `fk_courses_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create enhanced students table with all required columns (XAMPP compatible)
CREATE TABLE `students` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `student_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
    `first_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
    `last_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
    `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
    `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `date_of_birth` date DEFAULT NULL,
    `gender` enum('Male','Female','Other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `city` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `state` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `country` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'USA',
    `department_id` int(11) NOT NULL,
    `course_id` int(11) DEFAULT NULL,
    `admission_date` date NOT NULL,
    `graduation_year` int(4) DEFAULT NULL,
    `gpa` decimal(3,2) DEFAULT 0.00,
    `status` enum('Active','Graduated','Dropped','Suspended') COLLATE utf8mb4_unicode_ci DEFAULT 'Active',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `student_id` (`student_id`),
    UNIQUE KEY `email` (`email`),
    KEY `department_id` (`department_id`),
    KEY `course_id` (`course_id`),
    KEY `idx_name` (`first_name`,`last_name`),
    KEY `idx_status` (`status`),
    KEY `idx_gpa` (`gpa`),
    CONSTRAINT `fk_students_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_students_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample departments (XAMPP compatible)
INSERT IGNORE INTO `departments` (`name`, `code`) VALUES 
('Computer Science', 'CS'),
('Information Technology', 'IT'),
('Electronics Engineering', 'ECE'),
('Mechanical Engineering', 'ME'),
('Business Administration', 'MBA');

-- Insert sample courses (XAMPP compatible)
INSERT IGNORE INTO `courses` (`name`, `code`, `credits`, `department_id`) VALUES 
('Bachelor of Computer Science', 'BCS', 4, 1),
('Master of Computer Science', 'MCS', 2, 1),
('Bachelor of Information Technology', 'BIT', 4, 2),
('Master of Information Technology', 'MIT', 2, 2),
('Bachelor of Electronics Engineering', 'BEE', 4, 3),
('Master of Electronics Engineering', 'MEE', 2, 3),
('Bachelor of Mechanical Engineering', 'BME', 4, 4),
('Master of Mechanical Engineering', 'MME', 2, 4),
('Bachelor of Business Administration', 'BBA', 4, 5),
('Master of Business Administration', 'MBA', 2, 5);

-- Insert enhanced sample students (XAMPP compatible)
INSERT IGNORE INTO `students` (`student_id`, `first_name`, `last_name`, `email`, `phone`, `date_of_birth`, `gender`, `address`, `city`, `state`, `postal_code`, `country`, `department_id`, `course_id`, `admission_date`, `graduation_year`, `gpa`, `status`) VALUES 
('STU001', 'John', 'Doe', 'john.doe@email.com', '555-0101', '2000-05-15', 'Male', '123 Main St', 'Springfield', 'IL', '62701', 'USA', 1, 1, '2025-09-01', 2029, 3.75, 'Active'),
('STU002', 'Jane', 'Smith', 'jane.smith@email.com', '555-0102', '2001-03-22', 'Female', '456 Oak Ave', 'Springfield', 'IL', '62702', 'USA', 1, 1, '2025-09-01', 2029, 3.90, 'Active'),
('STU003', 'Mike', 'Johnson', 'mike.johnson@email.com', '555-0103', '1999-11-08', 'Male', '789 Pine Rd', 'Springfield', 'IL', '62703', 'USA', 2, 3, '2025-09-01', 2029, 3.25, 'Active'),
('STU004', 'Sarah', 'Wilson', 'sarah.wilson@email.com', '555-0104', '2000-07-14', 'Female', '321 Elm St', 'Springfield', 'IL', '62704', 'USA', 3, 5, '2025-09-01', 2029, 3.50, 'Active'),
('STU005', 'David', 'Brown', 'david.brown@email.com', '555-0105', '2001-02-28', 'Male', '654 Maple Dr', 'Springfield', 'IL', '62705', 'USA', 4, 7, '2025-09-01', 2029, 2.95, 'Active'),
('STU006', 'Emily', 'Davis', 'emily.davis@email.com', '555-0106', '1999-09-03', 'Female', '987 Cedar Ln', 'Springfield', 'IL', '62706', 'USA', 5, 9, '2025-09-01', 2029, 3.85, 'Active'),
('STU007', 'Alex', 'Miller', 'alex.miller@email.com', '555-0107', '2000-12-11', 'Male', '147 Birch Way', 'Springfield', 'IL', '62707', 'USA', 1, 2, '2024-09-01', 2026, 3.65, 'Active'),
('STU008', 'Lisa', 'Taylor', 'lisa.taylor@email.com', '555-0108', '1998-04-25', 'Female', '258 Spruce St', 'Springfield', 'IL', '62708', 'USA', 2, 4, '2023-09-01', 2025, 3.95, 'Graduated'),
('STU009', 'Robert', 'Anderson', 'robert.anderson@email.com', '555-0109', '2001-06-17', 'Male', '369 Willow Ave', 'Springfield', 'IL', '62709', 'USA', 3, 6, '2025-09-01', 2027, 3.20, 'Active'),
('STU010', 'Amanda', 'Garcia', 'amanda.garcia@email.com', '555-0110', '1999-10-30', 'Female', '741 Ash Blvd', 'Springfield', 'IL', '62710', 'USA', 4, 8, '2024-09-01', 2026, 3.40, 'Active');

-- Additional indexes for performance (XAMPP safe)
ALTER TABLE `departments` ADD INDEX IF NOT EXISTS `idx_departments_created` (`created_at`);
ALTER TABLE `courses` ADD INDEX IF NOT EXISTS `idx_courses_created` (`created_at`);
ALTER TABLE `students` ADD INDEX IF NOT EXISTS `idx_students_admission` (`admission_date`);
ALTER TABLE `students` ADD INDEX IF NOT EXISTS `idx_students_created` (`created_at`);

-- Set AUTO_INCREMENT starting values
ALTER TABLE `departments` AUTO_INCREMENT = 6;
ALTER TABLE `courses` AUTO_INCREMENT = 11;
ALTER TABLE `students` AUTO_INCREMENT = 11;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- XAMPP Setup Complete!
-- Database: student_db with enhanced schema
-- Access phpMyAdmin: http://localhost/phpmyadmin/

-- Test queries to verify functionality:

-- 1. SELECT query with JOIN (normalized data retrieval)
SELECT s.student_id, s.first_name, s.last_name, s.email, s.gpa, s.status, 
       d.name as department_name, d.code as department_code,
       c.name as course_name, c.code as course_code
FROM students s 
JOIN departments d ON s.department_id = d.id 
LEFT JOIN courses c ON s.course_id = c.id
ORDER BY s.last_name, s.first_name;

-- 2. Statistics queries
SELECT COUNT(*) as total_students FROM students;
SELECT COUNT(*) as active_students FROM students WHERE status = 'Active';
SELECT COUNT(*) as graduated_students FROM students WHERE status = 'Graduated';
SELECT AVG(gpa) as average_gpa FROM students WHERE status = 'Active';

-- 3. Department wise count (aggregation)
SELECT d.name as department_name, d.code, COUNT(s.id) as student_count 
FROM departments d 
LEFT JOIN students s ON d.id = s.department_id 
GROUP BY d.id, d.name, d.code
ORDER BY student_count DESC;