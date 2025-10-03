-- Event Management CRUD System - Practice 12
-- XAMPP Compatible Database Schema and Sample Data
-- Compatible with XAMPP v3.3.0+ (MySQL 8.0+)
-- Generated: October 2, 2025

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

-- Create Database with XAMPP settings
CREATE DATABASE IF NOT EXISTS `event_management_prac12` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `event_management_prac12`;

-- Show current database for confirmation
SELECT DATABASE() as current_database;

-- --------------------------------------------------------

-- Table structure for table `events` (XAMPP compatible)
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int(11) DEFAULT 0,
  `status` enum('open','closed') COLLATE utf8mb4_unicode_ci DEFAULT 'open',
  `organizer` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_event_date` (`event_date`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_organizer` (`organizer`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample event data (XAMPP compatible)
INSERT IGNORE INTO `events` (`id`, `title`, `description`, `event_date`, `event_time`, `location`, `capacity`, `status`, `organizer`, `created_at`, `updated_at`) VALUES
(1, 'Tech Conference 2025', 'Annual technology conference featuring the latest innovations in AI, Machine Learning, Web Development, and Mobile Technologies. Join industry experts, developers, and tech enthusiasts for a day of learning, networking, and exploring cutting-edge technologies that are shaping the future.', '2025-11-15', '09:00:00', 'Convention Center Hall A', 500, 'open', 'Tech Society', current_timestamp(), current_timestamp()),
(2, 'Web Development Workshop', 'Comprehensive hands-on workshop covering modern web development techniques including React, Node.js, MongoDB, and deployment strategies. Perfect for beginners and intermediate developers looking to enhance their skills with practical projects and real-world examples.', '2025-11-22', '14:00:00', 'Computer Lab 101', 50, 'open', 'Dev Community', current_timestamp(), current_timestamp()),
(3, 'Database Design Seminar', 'In-depth seminar on advanced database design principles, normalization techniques, performance optimization, and best practices. Learn about relational database design, NoSQL alternatives, indexing strategies, and query optimization from industry experts.', '2025-12-05', '10:30:00', 'Lecture Hall B', 100, 'closed', 'Database Guild', current_timestamp(), current_timestamp()),
(4, 'Mobile App Development Bootcamp', 'Intensive 3-day bootcamp covering mobile app development for both iOS and Android platforms. Learn React Native, Flutter, native development approaches, app store deployment, and monetization strategies. Includes hands-on projects and portfolio development.', '2025-12-20', '09:00:00', 'Training Center', 30, 'open', 'Mobile Dev Academy', current_timestamp(), current_timestamp()),
(5, 'UI/UX Design Masterclass', 'Comprehensive masterclass on user interface and user experience design principles. Cover design thinking, wireframing, prototyping, user research, accessibility, and modern design tools like Figma, Adobe XD, and Sketch. Perfect for designers and developers.', '2026-01-01', '13:00:00', 'Design Studio A', 75, 'open', 'Design Collective', current_timestamp(), current_timestamp()),
(6, 'Cybersecurity Awareness Workshop', 'Essential cybersecurity workshop covering threat detection, prevention strategies, secure coding practices, network security, and incident response. Learn about common vulnerabilities, penetration testing basics, and how to build secure applications.', '2026-01-10', '10:00:00', 'Security Lab', 40, 'open', 'CyberSec Pro', current_timestamp(), current_timestamp()),
(7, 'Data Science & Analytics Summit', 'Full-day summit on data science, machine learning, and business analytics. Explore data visualization, statistical analysis, predictive modeling, big data technologies, and practical applications across various industries. Network with data professionals.', '2026-01-18', '08:30:00', 'Analytics Center', 200, 'open', 'Data Scientists United', current_timestamp(), current_timestamp()),
(8, 'Cloud Computing Conference', 'Comprehensive conference on cloud technologies including AWS, Azure, Google Cloud, serverless architectures, containerization with Docker and Kubernetes, and cloud migration strategies. Perfect for developers and system administrators.', '2026-02-15', '09:30:00', 'Cloud Campus', 300, 'open', 'Cloud Engineers Society', current_timestamp(), current_timestamp()),
(9, 'DevOps and Automation Seminar', 'Learn about DevOps practices, CI/CD pipelines, infrastructure as code, monitoring and logging, automated testing, and deployment strategies. Hands-on sessions with popular tools like Jenkins, GitLab, Terraform, and monitoring solutions.', '2026-02-25', '11:00:00', 'DevOps Hub', 60, 'open', 'Automation Experts', current_timestamp(), current_timestamp()),
(10, 'Blockchain and Cryptocurrency Workshop', 'Explore blockchain technology, smart contracts, DeFi applications, NFTs, and cryptocurrency development. Learn about different blockchain platforms, development tools, and real-world applications beyond digital currencies.', '2026-03-08', '14:30:00', 'Blockchain Lab', 45, 'open', 'Crypto Developers', current_timestamp(), current_timestamp()),
(11, 'Gaming Development Bootcamp', 'Intensive bootcamp on game development using Unity, Unreal Engine, and web-based game technologies. Cover game design principles, 2D/3D graphics, physics, animation, sound integration, and publishing strategies for various platforms.', '2025-10-30', '10:00:00', 'Game Dev Studio', 25, 'closed', 'Game Makers Guild', current_timestamp(), current_timestamp()),
(12, 'Digital Marketing & SEO Workshop', 'Comprehensive workshop on digital marketing strategies, search engine optimization, social media marketing, content marketing, email campaigns, and analytics. Learn tools and techniques to grow online presence and engagement.', '2025-11-05', '15:00:00', 'Marketing Center', 80, 'closed', 'Digital Marketers', current_timestamp(), current_timestamp());

-- Additional indexes for better performance (XAMPP safe)
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_title_search` (`title`);
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_location_search` (`location`);
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_organizer_search` (`organizer`);
ALTER TABLE `events` ADD INDEX IF NOT EXISTS `idx_capacity` (`capacity`);

-- Views for common queries (XAMPP compatible)
CREATE OR REPLACE VIEW `upcoming_events` AS
SELECT * FROM `events` 
WHERE `event_date` >= CURDATE() 
ORDER BY `event_date` ASC, `event_time` ASC;

CREATE OR REPLACE VIEW `open_events` AS
SELECT * FROM `events` 
WHERE `status` = 'open' 
ORDER BY `event_date` ASC;

CREATE OR REPLACE VIEW `closed_events` AS
SELECT * FROM `events` 
WHERE `status` = 'closed' 
ORDER BY `event_date` DESC;

-- Event statistics view (XAMPP compatible)
CREATE OR REPLACE VIEW `event_stats` AS
SELECT 
    COUNT(*) as total_events,
    COUNT(CASE WHEN `status` = 'open' THEN 1 END) as open_events,
    COUNT(CASE WHEN `status` = 'closed' THEN 1 END) as closed_events,
    COUNT(CASE WHEN `event_date` >= CURDATE() THEN 1 END) as upcoming_events,
    COUNT(CASE WHEN `event_date` < CURDATE() THEN 1 END) as past_events,
    AVG(`capacity`) as avg_capacity,
    SUM(`capacity`) as total_capacity
FROM `events`;

-- Set AUTO_INCREMENT starting value
ALTER TABLE `events` AUTO_INCREMENT = 13;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- XAMPP Setup Complete!
-- Database: event_management_prac12
-- Access phpMyAdmin: http://localhost/phpmyadmin/