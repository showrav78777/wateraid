-- Rainwater Convention 2025 Database
-- Create database
CREATE DATABASE IF NOT EXISTS rainwater_convention;
USE rainwater_convention;

-- Create registrations table
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(50) NOT NULL,
    organization VARCHAR(255) NOT NULL,
    participation_type VARCHAR(50) NOT NULL,
    dietary_restriction TEXT,
    additional_comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_participation_type (participation_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- INSERT INTO registrations (full_name, email, phone, organization, participation_type, dietary_restriction, additional_comments) VALUES
-- ('John Doe', 'john.doe@example.com', '+880-1234-567890', 'Water Solutions Inc.', 'General', 'Vegetarian', 'Looking forward to the event'),
-- ('Jane Smith', 'jane.smith@example.com', '+880-9876-543210', 'University of Dhaka', 'Student', '', ''),
-- ('Dr. Ahmed Khan', 'ahmed.khan@example.com', '+880-5555-123456', 'Environmental Research Center', 'Speaker', 'Halal', 'Will present on rainwater harvesting techniques');

