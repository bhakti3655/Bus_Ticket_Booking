<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$database = new Database();
$conn = $database->getConnection();

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';

if (empty($from) || empty($to) || empty($date)) {
    echo json_encode([]);
    exit();
}

$query = "SELECT * FROM buses WHERE from_location = ? AND to_location = ? AND departure_date = ? AND status = 'active' AND available_seats > 0 ORDER BY departure_time";
$stmt = $conn->prepare($query);
$stmt->execute([$from, $to, $date]);
$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($buses);
?> 