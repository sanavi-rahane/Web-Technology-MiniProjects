<?php
$conn = new mysqli("localhost", "root", "@sdr2005#sanaviot7", "college_complaints");
session_start();
?>


<!-- 
C:/xampp/htdocs/complaint_system/
│
├── db.php              <-- Connection
├── index.php           <-- Student Login
├── register.php        <-- Student Registration
├── complaint.php       <-- Submit Complaint (Student Only)
├── admin_login.php     <-- Admin Login
└── admin_dashboard.php <-- List Complaints (Admin Only)

CREATE DATABASE college_complaints;
USE college_complaints;

-- 1. Student Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- 2. Admin Table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- 3. Complaints Table
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    subject VARCHAR(255),
    description TEXT,
    status ENUM('Pending', 'Resolved') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id)
);

-- Insert a default Admin (Password: admin123)
INSERT INTO admins (username, password) VALUES ('admin', 'admin123'); -->



<!-- 

localhost/complaint_system/register.php
localhost/complaint_system/index.php
localhost/complaint_system/admin_login.php -->