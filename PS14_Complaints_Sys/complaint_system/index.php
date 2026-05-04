<?php include 'db.php'; ?>
<h2>Student Login</h2>
<form method="POST">
    User: <input type="text" name="user" required><br>
    Pass: <input type="password" name="pass" required><br>
    <button type="submit" name="login">Login</button>
</form>

<?php
if(isset($_POST['login'])){
    $user = $_POST['user'];
    $result = $conn->query("SELECT * FROM students WHERE username='$user'");
    $row = $result->fetch_assoc();
    if($row && password_verify($_POST['pass'], $row['password'])){
        $_SESSION['student_id'] = $row['id'];
        header("Location: complaint.php");
    } else { echo "Invalid Credentials"; }
}
?>