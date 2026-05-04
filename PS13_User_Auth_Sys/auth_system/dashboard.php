<?php 
session_start();

// Check if Session exists OR if Cookie exists
if (!isset($_SESSION['username']) && isset($_COOKIE['user_login'])) {
    $_SESSION['username'] = $_COOKIE['user_login']; // Re-login using cookie
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<p>This is a protected dashboard.</p>
<a href="logout.php">Logout</a>