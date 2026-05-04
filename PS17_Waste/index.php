<!-- CREATE DATABASE waste_mgmt;
USE waste_mgmt;

CREATE TABLE waste_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    material_type VARCHAR(50),
    location VARCHAR(255),
    status VARCHAR(20) DEFAULT 'Pending',
    reported_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
); -->
<?php
// 1. Database Connection
$conn = new mysqli("localhost", "root", "@sdr2005#sanaviot7", "waste_mgmt");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// 2. Logic to Collect Waste (Insert into DB)
if (isset($_POST['report_waste'])) {
    $type = $_POST['material_type'];
    $loc = $_POST['location'];

    $sql = "INSERT INTO waste_reports (material_type, location) VALUES ('$type', '$loc')";
    if ($conn->query($sql)) {
        $message = "<div class='alert success'>Waste reported! Authority notified.</div>";
    }
}

// 3. Logic for Authority (Update Status)
if (isset($_GET['collect_id'])) {
    $id = $_GET['collect_id'];
    $conn->query("UPDATE waste_reports SET status='Collected' WHERE id=$id");
    header("Location: index.php"); // Refresh page
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Waste Management System</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #27ae60; padding-bottom: 10px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; }
        button { background: #27ae60; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .alert { padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #2c3e50; color: white; }
        .status-pending { color: orange; font-weight: bold; }
        .status-done { color: green; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Report Waste Material</h2>
    <?php echo $message; ?>
    
    <!-- USER FORM -->
    <form method="POST">
        <label>Waste Type:</label>
        <select name="material_type" required>
            <option value="Plastic">Plastic</option>
            <option value="Paper">Paper</option>
            <option value="Metal">Metal/E-Waste</option>
        </select>

        <label>Location (Full Address/Landmark):</label>
        <input type="text" name="location" placeholder="Enter where waste is located..." required>
        
        <button type="submit" name="report_waste">Submit for Collection</button>
    </form>

    <hr style="margin: 40px 0;">

    <!-- AUTHORITY DASHBOARD -->
    <h2>Concerned Authority Dashboard</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Location</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM waste_reports ORDER BY id DESC");
        while($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td><?php echo $row['material_type']; ?></td>
            <td><?php echo $row['location']; ?></td>
            <td class="<?php echo ($row['status'] == 'Pending') ? 'status-pending' : 'status-done'; ?>">
                <?php echo $row['status']; ?>
            </td>
            <td>
                <?php if($row['status'] == 'Pending'): ?>
                    <a href="index.php?collect_id=<?php echo $row['id']; ?>">Mark as Collected</a>
                <?php else: ?>
                    Done
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>