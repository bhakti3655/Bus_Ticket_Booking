<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

// Get user details
$user_query = "SELECT * FROM users WHERE id = ?";
$user_stmt = $conn->prepare($user_query);
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

// Get user bookings
$bookings_query = "SELECT b.*, bus.bus_name, bus.from_location, bus.to_location, bus.departure_date, bus.departure_time 
                   FROM bookings b 
                   JOIN buses bus ON b.bus_id = bus.id 
                   WHERE b.user_id = ? 
                   ORDER BY b.booking_date DESC";
$bookings_stmt = $conn->prepare($bookings_query);
$bookings_stmt->execute([$_SESSION['user_id']]);
$bookings = $bookings_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bus Ticket Booking System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-bus"></i> BusTicket
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="tours.php">Tours</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="booking.php">Book Now</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Dashboard Content -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <h2 class="section-title">Welcome, <?php echo $user['name']; ?>!</h2>
            
            <!-- User Profile -->
            <div class="grid grid-2" style="margin-bottom: 3rem;">
                <div class="card">
                    <div class="card-body">
                        <h3><i class="fas fa-user"></i> Profile Information</h3>
                        <p><strong>Name:</strong> <?php echo $user['name']; ?></p>
                        <p><strong>Email:</strong> <?php echo $user['email']; ?></p>
                        <p><strong>Mobile:</strong> <?php echo $user['mobile']; ?></p>
                        <p><strong>Address:</strong> <?php echo $user['address'] ?: 'Not provided'; ?></p>
                        <p><strong>Member Since:</strong> <?php echo date('d M Y', strtotime($user['created_at'])); ?></p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h3><i class="fas fa-chart-bar"></i> Booking Statistics</h3>
                        <p><strong>Total Bookings:</strong> <?php echo count($bookings); ?></p>
                        <p><strong>Completed Bookings:</strong> <?php echo count(array_filter($bookings, function($b) { return $b['payment_status'] == 'completed'; })); ?></p>
                        <p><strong>Pending Payments:</strong> <?php echo count(array_filter($bookings, function($b) { return $b['payment_status'] == 'pending'; })); ?></p>
                        <div style="margin-top: 1rem;">
                            <a href="booking.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Book New Ticket
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- My Bookings -->
            <div>
                <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-ticket-alt"></i> My Bookings</h3>
                
                <?php if (empty($bookings)): ?>
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-ticket-alt" style="font-size: 3rem; color: #ccc; margin-bottom: 1rem;"></i>
                            <h4>No Bookings Yet</h4>
                            <p>You haven't made any bookings yet. Start by booking your first ticket!</p>
                            <a href="booking.php" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Book Your First Ticket
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="grid grid-2">
                        <?php foreach($bookings as $booking): ?>
                        <div class="card">
                            <div class="card-body">
                                <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 1rem;">
                                    <h4><?php echo $booking['bus_name']; ?></h4>
                                    <span style="color: <?php echo $booking['payment_status'] == 'completed' ? '#28a745' : '#ffc107'; ?>; font-weight: bold;">
                                        <?php echo ucfirst($booking['payment_status']); ?>
                                    </span>
                                </div>
                                
                                <p><strong>Booking No:</strong> <?php echo $booking['booking_number']; ?></p>
                                <p><strong>Route:</strong> <?php echo $booking['from_location']; ?> to <?php echo $booking['to_location']; ?></p>
                                <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($booking['departure_date'])); ?></p>
                                <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($booking['departure_time'])); ?></p>
                                <p><strong>Passengers:</strong> <?php echo $booking['total_passengers']; ?></p>
                                <p><strong>Amount:</strong> ₹<?php echo number_format($booking['total_amount']); ?></p>
                                <p><strong>Payment Method:</strong> <?php echo $booking['payment_method']; ?></p>
                                <p><strong>Booked On:</strong> <?php echo date('d M Y', strtotime($booking['booking_date'])); ?></p>
                                
                                <div style="margin-top: 1rem;">
                                    <?php if ($booking['payment_status'] == 'completed'): ?>
                                        <button class="btn btn-primary" onclick="downloadTicket(<?php echo $booking['id']; ?>)" style="margin-right: 0.5rem;">
                                            <i class="fas fa-download"></i> Download Ticket
                                        </button>
                                    <?php else: ?>
                                        <a href="payment.php?booking_id=<?php echo $booking['id']; ?>" class="btn btn-success" style="margin-right: 0.5rem;">
                                            <i class="fas fa-credit-card"></i> Complete Payment
                                        </a>
                                    <?php endif; ?>
                                    
                                    <button class="btn btn-secondary" onclick="viewBookingDetails(<?php echo $booking['id']; ?>)">
                                        <i class="fas fa-eye"></i> View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>BusTicket</h3>
                    <p>Your trusted partner for comfortable and safe bus travel across India.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="index.php">Home</a>
                    <a href="tours.php">Tours</a>
                    <a href="gallery.php">Gallery</a>
                    <a href="booking.php">Book Now</a>
                </div>
                <div class="footer-section">
                    <h3>Support</h3>
                    <a href="contact.php">Contact Us</a>
                    <a href="faq.php">FAQ</a>
                    <a href="terms.php">Terms & Conditions</a>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-phone"></i> +91 98765 43210</p>
                    <p><i class="fas fa-envelope"></i> info@busticket.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Ahmedabad, Gujarat, India</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 BusTicket. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function downloadTicket(bookingId) {
            const button = event.target;
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
            button.disabled = true;
            
            fetch(`pdf/generate_ticket.php?booking_id=${bookingId}`)
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `ticket_${bookingId}.pdf`;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
                
                button.innerHTML = originalText;
                button.disabled = false;
            })
            .catch(error => {
                alert('Error generating PDF. Please try again.');
                button.innerHTML = originalText;
                button.disabled = false;
            });
        }
        
        function viewBookingDetails(bookingId) {
            // This could open a modal with detailed booking information
            alert('Booking details feature coming soon!');
        }
    </script>
    
    <script src="assets/js/script.js"></script>
</body>
</html> 