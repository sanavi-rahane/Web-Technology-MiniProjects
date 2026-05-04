<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<body>
    <h2>Take Attendance (<?php echo date('Y-m-d'); ?>)</h2>
    <form method="POST">
        <table border="1">
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Mark Present</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM students ORDER BY roll_no ASC");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['roll_no']}</td>
                        <td>{$row['name']}</td>
                        <td><input type='checkbox' name='attendance[]' value='{$row['id']}'></td>
                      </tr>";
            }
            ?>
        </table><br>
        <button type="submit" name="submit_attendance">Submit Attendance</button>
    </form>

    <?php
    if (isset($_POST['submit_attendance'])) {
        $date = date('Y-m-d');
        $present_students = $_POST['attendance'] ?? [];

        // Fetch all student IDs to handle absentees
        $all_students = $conn->query("SELECT id FROM students");
        
        while ($s = $all_students->fetch_assoc()) {
            $s_id = $s['id'];
            $status = in_array($s_id, $present_students) ? 'Present' : 'Absent';
            
            // Insert or Update attendance for today
            $conn->query("INSERT INTO attendance (student_id, attendance_date, status) 
                          VALUES ('$s_id', '$date', '$status') 
                          ON DUPLICATE KEY UPDATE status='$status'");
        }
        echo "<p style='color:green;'>Attendance Submitted successfully!</p>";
    }
    ?>
</body>
</html>