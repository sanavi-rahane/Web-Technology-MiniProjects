<?php
$conn = new mysqli("localhost", "root", "@sdr2005#sanaviot7", "complaint_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>