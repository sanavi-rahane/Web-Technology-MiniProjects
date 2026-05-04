<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");

$conn = new mysqli("localhost", "root", "", "vit_results", 3307);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    $name = $data['name'];
    $course = $data['course'];
    $m = $data['marks'];

    $sql = "INSERT INTO marks (student_name, course, subject1, subject2, subject3, subject4) 
            VALUES ('$name', '$course', {$m[0]}, {$m[1]}, {$m[2]}, {$m[3]})";
            
    if ($conn->query($sql)) echo json_encode(["status" => "Success"]);
    else echo json_encode(["status" => "Error"]);
}
?>