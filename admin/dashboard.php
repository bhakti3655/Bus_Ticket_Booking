<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

// Get statistics
$stats_query = "SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM bookings) as total_bookings,
    (SELECT COUNT(*) FROM tours) as total_tours,
    (SELECT COUNT(*) FROM buses) as total_buses,
    (SELECT COUNT(*) FROM bookings WHERE payment_status = 'completed') as completed_bookings,
    (SELECT SUM(total_amount) FROM bookings WHERE payment_status = 'completed') as total_revenue";
$stats_stmt = $conn->prepare($stats_query);
$stats_stmt->execute();
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Get recent bookings
$recent_bookings_query = "SELECT b.*, u.name as user_name, bus.bus_name 
                         FROM bookings b 
                         JOIN users u ON b.user_id = u.id 
                         JOIN buses bus ON b.bus_id = bus.id 
                         ORDER BY b.booking_date DESC LIMIT 5";
$recent_bookings_stmt = $conn->prepare($recent_bookings_query);
$recent_bookings_stmt->execute();
$recent_bookings = $recent_bookings_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bus Ticket Booking System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">

</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Admin Dashboard</h1>
                <p class="page-subtitle">Welcome back, <?php echo $_SESSION['admin_name']; ?>!</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-4">
                <div class="stats-card">
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="number"><?php echo $stats['total_users']; ?></div>
                    <div class="label">Total Users</div>
                </div>
                <div class="stats-card">
                    <div class="icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <div class="number"><?php echo $stats['total_bookings']; ?></div>
                    <div class="label">Total Bookings</div>
                </div>
                <div class="stats-card">
                    <div class="icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="number"><?php echo $stats['total_tours']; ?></div>
                    <div class="label">Total Tours</div>
                </div>
                <div class="stats-card">
                    <div class="icon">
                        <i class="fas fa-bus"></i>
                    </div>
                    <div class="number"><?php echo $stats['total_buses']; ?></div>
                    <div class="label">Total Buses</div>
                </div>
            </div>
            
            <!-- Revenue Section -->
            <div class="grid grid-2">
                <div class="stats-card">
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="number"><?php echo $stats['completed_bookings']; ?></div>
                    <div class="label">Completed Bookings</div>
                </div>
                <div class="stats-card">
                    <div class="icon">
                        <i class="fas fa-rupee-sign"></i>
                    </div>
                    <div class="number">₹<?php echo number_format($stats['total_revenue']); ?></div>
                    <div class="label">Total Revenue</div>
                </div>
            </div>
            
            <!-- Recent Bookings -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock"></i> Recent Bookings
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Booking No</th>
                                    <th>Passenger</th>
                                    <th>Bus</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_bookings as $booking): ?>
                                <tr>
                                    <td><?php echo $booking['booking_number']; ?></td>
                                    <td><?php echo $booking['passenger_name']; ?></td>
                                    <td><?php echo $booking['bus_name']; ?></td>
                                    <td>₹<?php echo number_format($booking['total_amount']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $booking['payment_status'] == 'completed' ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo ucfirst($booking['payment_status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-bolt"></i> Quick Actions
                    </h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-4">
                        <a href="tours.php" class="card" style="text-decoration: none;">
                            <div class="card-body text-center">
                                <i class="fas fa-plus" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                                <h4>Add Tour</h4>
                                <p>Create new tour packages</p>
                            </div>
                        </a>
                        <a href="buses.php" class="card" style="text-decoration: none;">
                            <div class="card-body text-center">
                                <i class="fas fa-bus" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                                <h4>Add Bus</h4>
                                <p>Add new bus routes</p>
                            </div>
                        </a>
                        <a href="gallery.php" class="card" style="text-decoration: none;">
                            <div class="card-body text-center">
                                <i class="fas fa-image" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                                <h4>Add Gallery</h4>
                                <p>Upload tour photos</p>
                            </div>
                        </a>
                        <a href="bookings.php" class="card" style="text-decoration: none;">
                            <div class="card-body text-center">
                                <i class="fas fa-list" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                                <h4>View Bookings</h4>
                                <p>Manage all bookings</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 