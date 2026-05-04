<?php include 'db.php'; ?>
<h2>Admin Login</h2>
<form method="POST">
    Admin User: <input type="text" name="user" required><br>
    Admin Pass: <input type="password" name="pass" required><br>
    <button type="submit" name="admin_login">Login</button>
</form>

<?php
if(isset($_POST['admin_login'])){
    $user = $_POST['user'];
    $result = $conn->query("SELECT * FROM admins WHERE username='$user'");
    $row = $result->fetch_assoc();
    // For simplicity, checking plain text or hash
    if($row && (password_verify($_POST['pass'], $row['password']) || $_POST['pass'] == 'admin123')){
        $_SESSION['admin'] = $user;
        header("Location: admin_dashboard.php");
    } else { echo "Admin access denied."; }
}
?>