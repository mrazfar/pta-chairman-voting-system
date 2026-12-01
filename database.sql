-- PTA Chairman Candidate Database Schema

CREATE DATABASE IF NOT EXISTS pta_database;
USE pta_database;

-- Teachers/Users Table
CREATE TABLE IF NOT EXISTS teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    class_name VARCHAR(100),
    subject VARCHAR(100),
    role INT NOT NULL DEFAULT 1, -- 0 = Admin, 1 = Teacher
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    active INT DEFAULT 1
);

-- Parents Table
CREATE TABLE IF NOT EXISTS parents (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    sex ENUM('Male', 'Female', 'Other') NOT NULL,
    age INT,
    contact VARCHAR(20) NOT NULL,
    job_title VARCHAR(100),
    industry VARCHAR(100),
    softskills_score INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Parent Kids Table (for children in school)
CREATE TABLE IF NOT EXISTS parent_kids (
    id INT PRIMARY KEY AUTO_INCREMENT,
    parent_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE
);

-- Parent Volunteers Table
CREATE TABLE IF NOT EXISTS parent_volunteers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    parent_id INT NOT NULL,
    school_name VARCHAR(100) NOT NULL,
    role VARCHAR(100) NOT NULL,
    duration VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE
);

-- Votes Table
CREATE TABLE IF NOT EXISTS votes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    parent_id INT NOT NULL,
    softskills_vote INT NOT NULL CHECK (softskills_vote BETWEEN 1 AND 10),
    overall_vote INT NOT NULL CHECK (overall_vote BETWEEN 1 AND 10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES parents(id) ON DELETE CASCADE,
    UNIQUE KEY unique_vote (teacher_id, parent_id)
);

-- Create Indexes for Performance
CREATE INDEX idx_parent_kids_parent_id ON parent_kids(parent_id);
CREATE INDEX idx_parent_volunteers_parent_id ON parent_volunteers(parent_id);
CREATE INDEX idx_votes_teacher_id ON votes(teacher_id);
CREATE INDEX idx_votes_parent_id ON votes(parent_id);
CREATE INDEX idx_teachers_username ON teachers(username);
