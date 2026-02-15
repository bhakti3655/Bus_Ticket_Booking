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
    header("Location: booking.php");
    exit();
}

$booking_id = $_GET['booking_id'];
$booking_query = "SELECT b.*, bus.bus_name, bus.from_location, bus.to_location, bus.departure_date, bus.departure_time 
                  FROM bookings b 
                  JOIN buses bus ON b.bus_id = bus.id 
                  WHERE b.id = ? AND b.user_id = ?";
$booking_stmt = $conn->prepare($booking_query);
$booking_stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $booking_stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: booking.php");
    exit();
}

// Handle payment completion
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $transaction_id = 'TXN' . date('YmdHis') . rand(100, 999);
    
    // Update booking with payment details
    $update_query = "UPDATE bookings SET payment_status = 'completed', transaction_id = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    
    if ($update_stmt->execute([$transaction_id, $booking_id])) {
        // Send SMS notifications
        sendSMSNotification($booking['passenger_mobile'], $booking['booking_number']);
        sendSMSNotification('9876543210', 'New booking: ' . $booking['booking_number']); // Admin notification
        
        $_SESSION['success'] = "Payment successful! Your ticket has been booked.";
        header("Location: booking_success.php?booking_id=" . $booking_id);
        exit();
    }
}

function sendSMSNotification($phone, $message) {
    // In production, integrate with SMS service like Twilio
    // For demo, we'll just log the message
    error_log("SMS to $phone: $message");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Bus Ticket Booking System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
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

    <!-- Payment Section -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <div class="form-container">
                <h2 class="section-title">Complete Payment</h2>
                
                <!-- Booking Summary -->
                <div style="background: #f8f9fa; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem;">
                    <h3>Booking Summary</h3>
                    <div class="grid grid-2">
                        <div>
                            <p><strong>Booking Number:</strong> <?php echo $booking['booking_number']; ?></p>
                            <p><strong>Passenger:</strong> <?php echo $booking['passenger_name']; ?></p>
                            <p><strong>Mobile:</strong> <?php echo $booking['passenger_mobile']; ?></p>
                            <p><strong>Email:</strong> <?php echo $booking['passenger_email']; ?></p>
                        </div>
                        <div>
                            <p><strong>Bus:</strong> <?php echo $booking['bus_name']; ?></p>
                            <p><strong>Route:</strong> <?php echo $booking['from_location']; ?> to <?php echo $booking['to_location']; ?></p>
                            <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($booking['departure_date'])); ?></p>
                            <p><strong>Time:</strong> <?php echo date('h:i A', strtotime($booking['departure_time'])); ?></p>
                        </div>
                    </div>
                    <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #dee2e6;">
                        <p><strong>Passengers:</strong> <?php echo $booking['total_passengers']; ?></p>
                        <p><strong>Payment Method:</strong> <?php echo $booking['payment_method']; ?></p>
                        <h3 style="color: #667eea; margin-top: 0.5rem;">Total Amount: ₹<?php echo number_format($booking['total_amount']); ?></h3>
                    </div>
                </div>
                
                <!-- Payment Methods -->
                <div class="payment-methods">
                    <?php if ($booking['payment_method'] == 'UPI'): ?>
                        <div class="payment-method selected">
                            <div class="payment-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <h4>UPI Payment</h4>
                            <p>Scan QR code to pay</p>
                            <div id="qr-code" style="margin: 1rem 0;"></div>
                            <p><strong>UPI ID:</strong> busticket@paytm</p>
                        </div>
                    <?php elseif ($booking['payment_method'] == 'Card'): ?>
                        <div class="payment-method selected">
                            <div class="payment-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <h4>Card Payment</h4>
                            <p>Enter your card details</p>
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label class="form-label">Card Number</label>
                                    <input type="text" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19">
                                </div>
                                <div class="grid grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Expiry Date</label>
                                        <input type="text" class="form-control" placeholder="MM/YY" maxlength="5">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">CVV</label>
                                        <input type="text" class="form-control" placeholder="123" maxlength="3">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Cardholder Name</label>
                                    <input type="text" class="form-control" placeholder="Enter cardholder name">
                                </div>
                            </form>
                        </div>
                    <?php elseif ($booking['payment_method'] == 'Google Pay'): ?>
                        <div class="payment-method selected">
                            <div class="payment-icon">
                                <i class="fab fa-google-pay"></i>
                            </div>
                            <h4>Google Pay</h4>
                            <p>Pay using Google Pay</p>
                            <div id="qr-code" style="margin: 1rem 0;"></div>
                            <p><strong>UPI ID:</strong> busticket@okicici</p>
                        </div>
                    <?php else: ?>
                        <div class="payment-method selected">
                            <div class="payment-icon">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <h4>Digital Wallet</h4>
                            <p>Pay using any digital wallet</p>
                            <div id="qr-code" style="margin: 1rem 0;"></div>
                            <p><strong>UPI ID:</strong> busticket@paytm</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Payment Buttons -->
                <div style="margin-top: 2rem; text-align: center;">
                    <button type="button" class="btn btn-success" onclick="simulatePayment()" style="margin-right: 1rem;">
                        <i class="fas fa-check"></i> Complete Payment
                    </button>
                    <a href="booking.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Booking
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
        // Generate QR Code
        function generateQRCode() {
            const qrContainers = document.querySelectorAll('#qr-code');
            qrContainers.forEach(container => {
                const upiString = 'upi://pay?pa=busticket@paytm&pn=BusTicket&am=<?php echo $booking['total_amount']; ?>&tn=Booking <?php echo $booking['booking_number']; ?>';
                QRCode.toCanvas(container, upiString, {
                    width: 200,
                    margin: 2,
                    color: {
                        dark: '#000000',
                        light: '#FFFFFF'
                    }
                });
            });
        }
        
        // Simulate payment completion
        function simulatePayment() {
            const button = event.target;
            const originalText = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            button.disabled = true;
            
            // Simulate payment processing
            setTimeout(() => {
                // Submit the form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '';
                document.body.appendChild(form);
                form.submit();
            }, 2000);
        }
        
        // Generate QR code when page loads
        document.addEventListener('DOMContentLoaded', function() {
            generateQRCode();
        });
    </script>
    
    <script src="assets/js/script.js"></script>
</body>
</html> 