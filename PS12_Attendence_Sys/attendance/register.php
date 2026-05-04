<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<body>
    <h2>Student Registration</h2>
    <form method="POST">
        Roll No: <input type="text" name="roll_no" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>

    <?php
    if (isset($_POST['register'])) {
        $roll = $_POST['roll_no'];
        $name = $_POST['name'];

        $sql = "INSERT INTO students (roll_no, name) VALUES ('$roll', '$name')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green;'>Registration Successful!</p>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
    ?>
</body>
</html>