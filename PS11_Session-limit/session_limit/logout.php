<?php
include 'db.php';

$sid = session_id();
$conn->query("DELETE FROM user_sessions WHERE session_id = '$sid'");

session_unset();
session_destroy();

$msg = isset($_GET['reason']) ? "Session Expired due to inactivity." : "Logged out successfully.";
echo $msg . " <a href='login.php'>Login again</a>";
?>