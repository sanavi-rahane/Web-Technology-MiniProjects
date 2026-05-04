<?php
$host = "localhost";
$user = "root"; // Default for XAMPP
$pass = "@sdr2005#sanaviot7";     // Default for XAMPP
$dbname = "attendance_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!-- 
A. Database banayein aur use select karein:

SQL
CREATE DATABASE attendance_system;
USE attendance_system;
B. Students Table banayein:

SQL
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
C. Attendance Table banayein:

SQL
CREATE TABLE attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    attendance_date DATE,
    status ENUM('Present', 'Absent') DEFAULT 'Absent',
    UNIQUE KEY daily_attendance (student_id, attendance_date),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);
(Maine yahan UNIQUE KEY add kiya hai taaki ek hi din mein ek student ki double attendance na lage).

3. Verify Kaise Karein?
Table banne ke baad check karne ke liye ye command chalayein:

SQL
SHOW TABLES;
DESC students;
DESC attendance;

 -->


<!-- 
http://localhost/attendance/register.php
http://localhost/attendance/take_attendance.php
http://localhost/attendance/view_report.php -->
