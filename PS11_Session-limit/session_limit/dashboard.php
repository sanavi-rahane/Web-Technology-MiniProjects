<?php 
include 'db.php';

// 1. Check if logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 2. Session Timeout Logic (5 Minutes)
$timeout_duration = 300; // 5 * 60 seconds
if (isset($_SESSION['last_time']) && (time() - $_SESSION['last_time']) > $timeout_duration) {
    header("Location: logout.php?reason=timeout");
    exit();
}

// 3. Update activity in Session and Database
$_SESSION['last_time'] = time();
$sid = session_id();
$conn->query("UPDATE user_sessions SET last_activity = NOW() WHERE session_id = '$sid'");

?>

<h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
<p>You are in 1 of your 3 allowed sessions.</p>
<p>Session will expire in 5 minutes of inactivity.</p>
<a href="logout.php">Logout</a>