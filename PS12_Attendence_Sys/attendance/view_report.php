<?php include 'db.php'; ?>
<h2>Attendance Report</h2>
<table border="1">
    <tr>
        <th>Date</th>
        <th>Roll No</th>
        <th>Name</th>
        <th>Status</th>
    </tr>
    <?php
    $sql = "SELECT a.attendance_date, s.roll_no, s.name, a.status 
            FROM attendance a 
            JOIN students s ON a.student_id = s.id 
            ORDER BY a.attendance_date DESC";
    $report = $conn->query($sql);
    while ($row = $report->fetch_assoc()) {
        echo "<tr>
                <td>{$row['attendance_date']}</td>
                <td>{$row['roll_no']}</td>
                <td>{$row['name']}</td>
                <td>{$row['status']}</td>
              </tr>";
    }
    ?>
</table>