<?php
$host = "localhost";
$user = "root";
$pass = "@sdr2005#sanaviot7"; 
$dbname = "my_college_db"; 

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>