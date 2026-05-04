<?php include 'db.php'; 
if(!isset($_SESSION['admin'])) { header("Location: admin_login.php"); exit(); }
?>
<h2>All Student Complaints</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Subject</th>
        <th>Description</th>
        <th>Status</th>
    </tr>
    <?php
    $res = $conn->query("SELECT c.*, s.username FROM complaints c JOIN students s ON c.student_id = s.id");
    while($row = $res->fetch_assoc()){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['username']}</td>
                <td>{$row['subject']}</td>
                <td>{$row['description']}</td>
                <td>{$row['status']}</td>
              </tr>";
    }
    ?>
</table>
<br><a href="logout.php">Logout</a>