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

// Get booking details
if (!isset($_GET['booking_id'])) {
    header("Location: dashboard.php");
    exit();
}

$booking_id = $_GET['booking_id'];
$booking_query = "SELECT b.*, bus.bus_name, bus.bus_number, bus.from_location, bus.to_location, bus.departure_date, bus.departure_time, bus.arrival_time 
                  FROM bookings b 
                  JOIN buses bus ON b.bus_id = bus.id 
                  WHERE b.id = ? AND b.user_id = ? AND b.payment_status = 'completed'";
$booking_stmt = $conn->prepare($booking_query);
$booking_stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $booking_stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Success - Bus Ticket Booking System</title>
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

    <!-- Success Section -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <div class="form-container">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745; margin-bottom: 1rem;"></i>
                    <h2 class="section-title">Booking Successful!</h2>
                    <p>Your ticket has been booked successfully. You will receive an SMS confirmation shortly.</p>
                </div>
                
                <!-- Ticket Details -->
                <div style="background: #f8f9fa; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h3 style="margin-bottom: 1.5rem; color: #667eea;">Ticket Details</h3>
                    <div class="grid grid-2">
                        <div>
                            <p><strong>Booking Number:</strong> <?php echo $booking['booking_number']; ?></p>
                            <p><strong>Transaction ID:</strong> <?php echo $booking['transaction_id']; ?></p>
                            <p><strong>Passenger Name:</strong> <?php echo $booking['passenger_name']; ?></p>
                            <p><strong>Mobile Number:</strong> <?php echo $booking['passenger_mobile']; ?></p>
                            <p><strong>Email:</strong> <?php echo $booking['passenger_email']; ?></p>
                        </div>
                        <div>
                            <p><strong>Bus Name:</strong> <?php echo $booking['bus_name']; ?></p>
                            <p><strong>Bus Number:</strong> <?php echo $booking['bus_number']; ?></p>
                            <p><strong>Route:</strong> <?php echo $booking['from_location']; ?> to <?php echo $booking['to_location']; ?></p>
                            <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($booking['departure_date'])); ?></p>
                            <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($booking['departure_time'])); ?> - <?php echo date('h:i A', strtotime($booking['arrival_time'])); ?></p>
                        </div>
                    </div>
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #dee2e6;">
                        <p><strong>Number of Passengers:</strong> <?php echo $booking['total_passengers']; ?></p>
                        <p><strong>Payment Method:</strong> <?php echo $booking['payment_method']; ?></p>
                        <p><strong>Payment Status:</strong> <span style="color: #28a745;">Completed</span></p>
                        <h3 style="color: #667eea; margin-top: 0.5rem;">Total Amount Paid: ₹<?php echo number_format($booking['total_amount']); ?></h3>
                    </div>
                </div>
                
                <!-- Important Information -->
                <div style="background: #fff3cd; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; border-left: 4px solid #ffc107;">
                    <h4><i class="fas fa-info-circle"></i> Important Information</h4>
                    <ul style="margin: 0; padding-left: 20px;">
                        <li>Please arrive at the bus station 30 minutes before departure time</li>
                        <li>Carry a valid ID proof along with this ticket</li>
                        <li>Show the booking number to the bus conductor</li>
                        <li>Keep this ticket safe for your journey</li>
                        <li>For any queries, contact our customer support</li>
                    </ul>
                </div>
                
                <!-- Action Buttons -->
                <div style="text-align: center;">
                    <button class="btn btn-primary" onclick="downloadTicket()" style="margin-right: 1rem;">
                        <i class="fas fa-download"></i> Download Ticket (PDF)
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary" style="margin-right: 1rem;">
                        <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                    </a>
                    <a href="booking.php" class="btn btn-success">
                        <i class="fas fa-plus"></i> Book Another Ticket
                    </a>
                </div>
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
        function downloadTicket() {
            const button = event.target;
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
            button.disabled = true;
            
            // Generate PDF
            fetch('pdf/generate_ticket.php?booking_id=<?php echo $booking_id; ?>')
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'ticket_<?php echo $booking['booking_number']; ?>.pdf';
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
    </script>
    
    <script src="assets/js/script.js"></script>
</body>
</html> 