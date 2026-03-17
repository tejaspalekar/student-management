-- ============================================
-- Student Management System - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin: username = admin, password = admin123
INSERT INTO admins (username, password, full_name, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin@school.edu');
-- Note: password hash above is for 'password' (Laravel default hash for testing)
-- For production, regenerate with: password_hash('your_password', PASSWORD_BCRYPT)

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other') DEFAULT 'Male',
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    zip_code VARCHAR(10),
    department VARCHAR(100),
    course VARCHAR(100),
    year_level INT CHECK (year_level BETWEEN 1 AND 6),
    enrollment_date DATE DEFAULT (CURRENT_DATE),
    status ENUM('Active', 'Inactive', 'Graduated', 'Suspended') DEFAULT 'Active',
    gpa DECIMAL(3,2) DEFAULT 0.00,
    photo VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample Student Data
INSERT INTO students (student_id, first_name, last_name, email, phone, date_of_birth, gender, address, city, state, department, course, year_level, enrollment_date, status, gpa) VALUES
('STU-2024-001', 'Alice', 'Johnson', 'alice.johnson@school.edu', '555-0101', '2002-03-15', 'Female', '123 Maple Street', 'Springfield', 'IL', 'Computer Science', 'B.S. Computer Science', 3, '2021-08-20', 'Active', 3.85),
('STU-2024-002', 'Bob', 'Martinez', 'bob.martinez@school.edu', '555-0102', '2001-07-22', 'Male', '456 Oak Avenue', 'Shelbyville', 'IL', 'Engineering', 'B.S. Mechanical Engineering', 4, '2020-08-18', 'Active', 3.42),
('STU-2024-003', 'Carol', 'Williams', 'carol.williams@school.edu', '555-0103', '2003-01-10', 'Female', '789 Pine Road', 'Capital City', 'IL', 'Business', 'B.B.A. Business Administration', 2, '2022-08-22', 'Active', 3.67),
('STU-2024-004', 'David', 'Brown', 'david.brown@school.edu', '555-0104', '2000-11-05', 'Male', '321 Elm Street', 'Springfield', 'IL', 'Mathematics', 'B.S. Mathematics', 5, '2019-08-19', 'Active', 3.90),
('STU-2024-005', 'Emma', 'Davis', 'emma.davis@school.edu', '555-0105', '2002-06-18', 'Female', '654 Birch Lane', 'Shelbyville', 'IL', 'Computer Science', 'B.S. Information Technology', 3, '2021-08-20', 'Inactive', 2.85);
