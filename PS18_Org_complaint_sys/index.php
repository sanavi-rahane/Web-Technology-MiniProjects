<?php 
include 'db.php'; 
$msg = "";

// Logic: Jab user Complaint submit kare
if (isset($_POST['submit_complaint'])) {
    $name = $_POST['user_name'];
    $org = $_POST['org_name'];
    $issue = $_POST['issue_type'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO complaints (user_name, org_name, issue_type, description) 
            VALUES ('$name', '$org', '$issue', '$desc')";
    
    if ($conn->query($sql)) {
        $msg = "<div style='color:green;'>Complaint registered successfully!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Complaint Management System</title>
    <style>
        body { font-family: Arial; background: #f4f7f6; padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #d9534f; color: white; padding: 10px 20px; border: none; cursor: pointer; width: 100%; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status { font-weight: bold; color: orange; }
    </style>
</head>
<body>

<div class="container">
    <h2>📝 File a Complaint</h2>
    <?php echo $msg; ?>
    
    <form method="POST">
        <input type="text" name="user_name" placeholder="Your Full Name" required>
        
        <select name="org_name" required>
            <option value="">Select Organization</option>
            <option value="PMC">Pune Municipal Corporation (PMC)</option>
            <option value="PMT">PMPML / PMT (Transport)</option>
            <option value="MSEB">Electricity Board (MSEB)</option>
            <option value="Other">Other Institution</option>
        </select>

        <input type="text" name="issue_type" placeholder="Issue Subject (e.g. Water Supply, Bus Delay)" required>
        
        <textarea name="description" rows="4" placeholder="Describe your problem in detail..." required></textarea>
        
        <button type="submit" name="submit_complaint">Submit Complaint</button>
    </form>

    <hr>

    <h2>📋 Recent Complaints</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Org</th>
            <th>Issue</th>
            <th>Status</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM complaints ORDER BY id DESC");
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>#{$row['id']}</td>
                    <td><b>{$row['org_name']}</b></td>
                    <td>{$row['issue_type']}</td>
                    <td class='status'>{$row['status']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>