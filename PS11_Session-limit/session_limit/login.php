<?php include 'db.php'; ?>
<h2>Login</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<?php
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $current_sid = session_id();

    // 1. Clean up expired sessions (Timeout: 5 minutes = 300 seconds)
    $conn->query("DELETE FROM user_sessions WHERE last_activity < NOW() - INTERVAL 5 MINUTE");

    // 2. Count active sessions for this user
    $result = $conn->query("SELECT COUNT(*) as active_count FROM user_sessions WHERE username = '$user'");
    $row = $result->fetch_assoc();

    if ($row['active_count'] >= 3) {
        echo "<p style='color:red;'>Access Denied: Maximum 3 concurrent sessions allowed. Close other devices.</p>";
    } else {
        // 3. Register new session in DB
        $_SESSION['username'] = $user;
        $_SESSION['last_time'] = time(); // For internal timeout check
        $conn->query("INSERT INTO user_sessions (username, session_id) VALUES ('$user', '$current_sid') 
                      ON DUPLICATE KEY UPDATE last_activity = NOW()");
        
        header("Location: dashboard.php");
    }
}
?>