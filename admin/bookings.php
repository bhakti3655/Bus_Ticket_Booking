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

// Fetch all bookings with user and bus details
$query = "SELECT b.*, u.name as user_name, u.email as user_email, bus.bus_name, bus.from_location, bus.to_location 
          FROM bookings b 
          JOIN users u ON b.user_id = u.id 
          JOIN buses bus ON b.bus_id = bus.id 
          ORDER BY b.booking_date DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Bookings | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">View Bookings</h1>
                <p class="page-subtitle">Manage and monitor all bus ticket bookings</p>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Booking Number</th>
                            <th>Passenger</th>
                            <th>Route</th>
                            <th>Bus</th>
                            <th>Passengers</th>
                            <th>Amount</th>
                            <th>Payment Status</th>
                            <th>Booking Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($bookings) > 0): ?>
                            <?php foreach($bookings as $booking): ?>
                                <tr>
                                    <td><?= htmlspecialchars($booking['id']); ?></td>
                                    <td><?= htmlspecialchars($booking['booking_number']); ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($booking['passenger_name']); ?></strong><br>
                                        <small><?= htmlspecialchars($booking['passenger_email']); ?></small><br>
                                        <small><?= htmlspecialchars($booking['passenger_mobile']); ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($booking['from_location'] . ' → ' . $booking['to_location']); ?></td>
                                    <td><?= htmlspecialchars($booking['bus_name']); ?></td>
                                    <td><?= htmlspecialchars($booking['total_passengers']); ?></td>
                                    <td>₹<?= htmlspecialchars($booking['total_amount']); ?></td>
                                    <td>
                                        <?php 
                                        $status_color = $booking['payment_status'] == 'completed' ? 'bg-success' : 
                                                       ($booking['payment_status'] == 'pending' ? 'bg-warning' : 'bg-danger');
                                        ?>
                                        <span class="badge <?= $status_color; ?>"><?= ucfirst($booking['payment_status']); ?></span>
                                    </td>
                                    <td>
                                        <?php 
                                        $booking_status_color = $booking['booking_status'] == 'confirmed' ? 'bg-success' : 
                                                               ($booking['booking_status'] == 'completed' ? 'bg-info' : 'bg-danger');
                                        ?>
                                        <span class="badge <?= $booking_status_color; ?>"><?= ucfirst($booking['booking_status']); ?></span>
                                    </td>
                                    <td><?= date('d M Y H:i', strtotime($booking['booking_date'])); ?></td>
                                    <td>
                                        <a href="view_booking.php?id=<?= $booking['id']; ?>" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="edit_booking.php?id=<?= $booking['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_booking.php?id=<?= $booking['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this booking?');">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="11" class="text-center">No bookings found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
