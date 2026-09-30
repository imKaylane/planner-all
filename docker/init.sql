-- Initialise the planner database
-- This script runs automatically when the MySQL container starts for the first time.

CREATE DATABASE IF NOT EXISTS `bdplannerall`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `bdplannerall`;

-- Add your CREATE TABLE statements below.
-- Example:
-- CREATE TABLE IF NOT EXISTS tasks (
--   id INT AUTO_INCREMENT PRIMARY KEY,
--   title VARCHAR(255) NOT NULL,
--   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- );
