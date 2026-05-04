<?php include 'db.php'; ?>
<form method="POST">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit" name="submit">Insert Record</button>
</form>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    // 4. Insert Record
    $sql = "INSERT INTO students (name, email) VALUES ('$name', '$email')";
    if($conn->query($sql)) {
        echo "Record inserted successfully!";
    }
}
?>