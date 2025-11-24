<?php
header('Content-Type: application/json');

$connection = new mysqli("localhost", "mtomuyev", "YOUR_PASSWORD", "mtomuyev");

if ($connection->connect_error) {
    echo json_encode([]);
    exit();
}

$query = "SELECT email FROM user";
$result = $connection->query($query);

$emails = [];

while ($row = $result->fetch_assoc()) {
    $emails[] = $row['email'];
}

echo json_encode($emails);
?>
