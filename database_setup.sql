-- MySQL Database Setup for GUVI Internship Project
-- Run this SQL script to create the database and table

CREATE DATABASE IF NOT EXISTS guvi;
USE guvi;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Verify table creation
SELECT * FROM users;

