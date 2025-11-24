<?php
header('Content-Type: application/json');

$connection = new mysqli("localhost", "mtomuyev", "YOUR_PASSWORD", "mtomuyev");

if ($connection->connect_error) {
    echo json_encode([]);
    exit();
}

$query = "SELECT name FROM event";
$result = $connection->query($query);

$events = [];

while ($row = $result->fetch_assoc()) {
    $events[] = $row['name'];
}

echo json_encode($events);
?>
