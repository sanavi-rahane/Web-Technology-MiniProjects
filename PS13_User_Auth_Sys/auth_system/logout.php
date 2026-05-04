<?php
session_start();
session_destroy(); // Destroy session

// Expire the cookie by setting time in the past
setcookie("user_login", "", time() - 3600, "/");

header("Location: login.php");
?>