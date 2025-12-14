-- EcoSound AI Monitor Database Schema

-- Create database
CREATE DATABASE IF NOT EXISTS ecosound;
USE ecosound;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'forest_ranger') DEFAULT 'forest_ranger',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: sound_events
CREATE TABLE IF NOT EXISTS sound_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sound_type VARCHAR(50) NOT NULL,
    confidence DECIMAL(5,4) NOT NULL,
    sensor_location VARCHAR(100) DEFAULT 'Default Location',
    audio_path VARCHAR(255),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Enhanced table for storing detailed detection probabilities
CREATE TABLE IF NOT EXISTS detection_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    sound_class VARCHAR(50) NOT NULL,
    probability DECIMAL(5,4) NOT NULL,
    FOREIGN KEY (event_id) REFERENCES sound_events(id) ON DELETE CASCADE
);

-- Insert sample users only if they don't exist
INSERT IGNORE INTO users (fullname, email, username, password, role) VALUES 
('Admin User', 'admin@ecosound.com', 'admin', '$2y$10$4J3N3Q.NjJzZ2V5aW5nUuOuBbBhK3xK9lQ7Z6xP5yR4wV3uT2sE1m', 'admin'),
('Forest Ranger', 'ranger@ecosound.com', 'ranger', '$2y$10$4J3N3Q.NjJzZ2V5aW5nUuOuBbBhK3xK9lQ7Z6xP5yR4wV3uT2sE1m', 'forest_ranger');