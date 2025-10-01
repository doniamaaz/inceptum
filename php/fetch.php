<?php
header('Content-Type: application/json');

include 'config.php';

$sql = "SELECT * FROM photos ORDER BY created_at DESC";
$result = $conn->query($sql);

$photos = [];

while ($row = $result->fetch_assoc()) {
    $photos[] = $row;
}

echo json_encode($photos);
