<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['bus_message'] = 'Invalid bus ID.';
    header('Location: buses.php');
    exit();
}

// Ensure there are no bookings referencing this bus
$bookingCheck = $conn->prepare('SELECT COUNT(*) AS c FROM bookings WHERE bus_id = ?');
$bookingCheck->execute([$id]);
$hasBookings = (int)$bookingCheck->fetch(PDO::FETCH_ASSOC)['c'] > 0;
if ($hasBookings) {
    $_SESSION['bus_message'] = 'Cannot delete bus with existing bookings. Please cancel bookings first.';
    header('Location: buses.php');
    exit();
}

// Fetch image to delete afterwards
$busStmt = $conn->prepare('SELECT bus_name, bus_image FROM buses WHERE id = ?');
$busStmt->execute([$id]);
$bus = $busStmt->fetch(PDO::FETCH_ASSOC);
if (!$bus) {
    $_SESSION['bus_message'] = 'Bus not found.';
    header('Location: buses.php');
    exit();
}

$del = $conn->prepare('DELETE FROM buses WHERE id = ?');
if ($del->execute([$id])) {
    if (!empty($bus['bus_image'])) {
        $fs = '../assets/images/' . $bus['bus_image'];
        if (is_file($fs)) {
            @unlink($fs);
        }
    }
    $_SESSION['bus_message'] = 'Bus \'' . $bus['bus_name'] . '\' deleted successfully.';
} else {
    $_SESSION['bus_message'] = 'Failed to delete bus.';
}

header('Location: buses.php');
exit();
