<?php include 'db.php'; ?>
<h2>Student Registration</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="reg_student">Register</button>
</form>

<?php
if (isset($_POST['reg_student'])) {
    $user = $_POST['username'];
    // Password ko secure hash mein convert karna zaroori hai
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Dhyaan dein: Table ka naam 'students' hai, 'users' nahi
    $sql = "INSERT INTO students (username, password) VALUES ('$user', '$pass')";
    
    try {
        if ($conn->query($sql)) {
            echo "<p style='color:green;'>Registration successful! <a href='index.php'>Login here</a></p>";
        }
    } catch (mysqli_sql_exception $e) {
        // Agar username pehle se exist karta hai toh ye error dikhayega
        echo "<p style='color:red;'>Error: Username '" . htmlspecialchars($user) . "' is already taken.</p>";
    }
}
?>