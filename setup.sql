-- ============================================
-- Student Management System - Database Setup
-- ============================================

CREATE DATABASE IF NOT EXISTS student_mgmt;
USE student_mgmt;

-- Admin table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    date_of_birth DATE,
    gender ENUM('Male','Female','Other'),
    address TEXT,
    department VARCHAR(100),
    course VARCHAR(100),
    year_of_study INT,
    enrollment_date DATE,
    status ENUM('Active','Inactive','Graduated','Suspended') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Default admin (username: admin, password: admin123)
INSERT INTO admins (username, password, full_name)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator')
ON DUPLICATE KEY UPDATE username=username;

-- Sample student data
INSERT INTO students (student_id, first_name, last_name, email, phone, date_of_birth, gender, address, department, course, year_of_study, enrollment_date, status) VALUES
('STU001', 'Arjun', 'Sharma', 'arjun.sharma@student.edu', '+91-9876543210', '2002-05-15', 'Male', '123 MG Road, Mumbai, Maharashtra', 'Computer Science', 'B.Tech CSE', 3, '2021-07-01', 'Active'),
('STU002', 'Priya', 'Patel', 'priya.patel@student.edu', '+91-9812345678', '2003-08-22', 'Female', '45 Park Street, Pune, Maharashtra', 'Electronics', 'B.Tech ECE', 2, '2022-07-01', 'Active'),
('STU003', 'Rahul', 'Verma', 'rahul.verma@student.edu', '+91-9988776655', '2001-12-10', 'Male', '78 Civil Lines, Delhi', 'Mechanical', 'B.Tech Mech', 4, '2020-07-01', 'Active'),
('STU004', 'Sneha', 'Reddy', 'sneha.reddy@student.edu', '+91-9123456789', '2003-03-18', 'Female', '22 Jubilee Hills, Hyderabad', 'Computer Science', 'BCA', 2, '2022-07-01', 'Active'),
('STU005', 'Vikram', 'Singh', 'vikram.singh@student.edu', '+91-9345678901', '2000-09-05', 'Male', '56 Sector 18, Noida, UP', 'Management', 'MBA', 1, '2023-07-01', 'Active');
