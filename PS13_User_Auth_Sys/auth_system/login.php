<?php include 'config.php'; ?>
<h2>Login</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login_user">Login</button>
</form>

<?php
if (isset($_POST['login_user'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$user'");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($pass, $row['password'])) {
            // 1. Session Handling
            $_SESSION['username'] = $user;

            // 2. Cookie Handling (Expires in 1 day)
            setcookie("user_login", $user, time() + (86400 * 1), "/");

            header("Location: dashboard.php");
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found.";
    }
}
?>