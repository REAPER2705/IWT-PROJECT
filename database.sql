-- Student Registration System Database Script
-- Database: student_db
-- Created for: College Student Registration Practical

-- Drop the database if it exists (optional, for fresh setup)
-- DROP DATABASE IF EXISTS student_db;

-- Create the database
CREATE DATABASE IF NOT EXISTS student_db;

-- Use the database
USE student_db;

-- Create the students table
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mobile VARCHAR(15) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    course VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: Add an index on email for faster lookups
CREATE INDEX idx_email ON students(email);

-- Display table structure confirmation
DESC students;

-- Display all records (initially empty)
SELECT * FROM students;
