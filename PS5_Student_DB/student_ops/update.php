<?php include 'db.php'; 
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM students WHERE id=$id");
$data = $res->fetch_assoc();
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $data['name']; ?>"><br>
    Email: <input type="email" name="email" value="<?php echo $data['email']; ?>"><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if(isset($_POST['update'])){
    $n = $_POST['name'];
    $e = $_POST['email'];
    // 5b. Update Record
    $conn->query("UPDATE students SET name='$n', email='$e' WHERE id=$id");
    header("Location: index.php");
}
?>