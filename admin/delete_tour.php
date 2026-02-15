<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$database = new Database();
$conn = $database->getConnection();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['tour_message'] = 'Invalid tour ID.';
    header('Location: tours.php');
    exit();
}

// Fetch the tour to get image path and name
$stmt = $conn->prepare('SELECT image, name FROM tours WHERE id = ?');
$stmt->execute([$id]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    $_SESSION['tour_message'] = 'Tour not found.';
    header('Location: tours.php');
    exit();
}

// Check if tour has any bookings
$booking_check = $conn->prepare('SELECT COUNT(*) as booking_count FROM bookings WHERE tour_id = ?');
$booking_check->execute([$id]);
$booking_result = $booking_check->fetch(PDO::FETCH_ASSOC);

if ($booking_result['booking_count'] > 0) {
    $_SESSION['tour_message'] = 'Cannot delete tour with existing bookings. Please cancel bookings first.';
    header('Location: tours.php');
    exit();
}

// Delete tour record
$delete_stmt = $conn->prepare('DELETE FROM tours WHERE id = ?');
if ($delete_stmt->execute([$id])) {
    // Delete associated image file if exists
    if (!empty($tour['image'])) {
        $image_path = '../assets/images/' . $tour['image'];
        if (file_exists($image_path)) {
            @unlink($image_path);
        }
    }
    $_SESSION['tour_message'] = 'Tour "' . htmlspecialchars($tour['name']) . '" deleted successfully.';
} else {
    $_SESSION['tour_message'] = 'Failed to delete tour. Please try again.';
}

header('Location: tours.php');
exit();
?>
