<?php include 'db.php'; 
$id = $_GET['id'];

// 5c. Delete Record
if($conn->query("DELETE FROM students WHERE id=$id")){
    header("Location: index.php");
}
?>