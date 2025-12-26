<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "learn_dotnet";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM exercises";
$result = $conn->query($sql);

$exercises = [];
while($row = $result->fetch_assoc()){
    $exercises[] = $row;
}

echo json_encode($exercises);
$conn->close();
?>
