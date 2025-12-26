<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "learn_dotnet";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM lessons";
$result = $conn->query($sql);

$lessons = [];
while($row = $result->fetch_assoc()){
    $lessons[] = $row;
}

echo json_encode($lessons);
$conn->close();
?>
