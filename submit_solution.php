<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "learn_dotnet";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$student_name = $_POST['student_name'];
$exercise_id = $_POST['exercise_id'];
$solution = $_POST['solution'];

$stmt = $conn->prepare("INSERT INTO submissions (exercise_id, student_name, solution) VALUES (?, ?, ?)");
$stmt->bind_param("iss", $exercise_id, $student_name, $solution);

if($stmt->execute()){
    echo "Solution submitted successfully!";
} else {
    echo "Failed to submit solution.";
}

$stmt->close();
$conn->close();
?>
