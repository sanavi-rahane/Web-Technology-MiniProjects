<?php
$conn = new mysqli("localhost", "root", "@sdr2005#sanaviot7", "session_mgmt");
if ($conn->connect_error) die("Connection failed");

session_start();
?>


<!-- C:/xampp/htdocs/session_limit/
│
├── db.php          <-- Database Connection
├── login.php       <-- Login logic + Session Limit Check
├── dashboard.php   <-- Protected page + Timeout Check
└── logout.php      <-- Clear Session & DB entry


CREATE DATABASE session_mgmt;
USE session_mgmt;

CREATE TABLE user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    session_id VARCHAR(255) NOT NULL,
    last_activity TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY (session_id)
);

localhost/session_limit/login.php -->