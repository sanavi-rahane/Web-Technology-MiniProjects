<?php include 'db.php'; 
if(!isset($_SESSION['student_id'])) { header("Location: index.php"); exit(); }
?>
<h2>Submit a Complaint</h2>
<form method="POST">
    Subject: <input type="text" name="subject" required><br>
    Description:<br> <textarea name="desc" required></textarea><br>
    <button type="submit" name="submit_comp">Submit</button>
</form>

<?php
if(isset($_POST['submit_comp'])){
    $sid = $_SESSION['student_id'];
    $sub = $_POST['subject'];
    $desc = $_POST['desc'];
    $conn->query("INSERT INTO complaints (student_id, subject, description) VALUES ('$sid', '$sub', '$desc')");
    echo "Complaint registered!";
}
?>
<br><a href="logout.php">Logout</a>