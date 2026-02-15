<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - Bus Ticket Booking System</title>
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
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="terms.php" class="active">Terms</a></li>
            </ul>
        </nav>
    </header>

    <!-- Terms & Conditions Section -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <div class="form-container">
                <h2 class="section-title">Terms & Conditions</h2>

                <div class="terms-content">
                    <p>Welcome to <strong>BusTicket</strong>. By using our website and booking services, you agree to the following Terms and Conditions. Please read them carefully.</p>

                    <h3>1. Booking Policy</h3>
                    <ul>
                        <li>All bus tickets booked through our website are subject to availability.</li>
                        <li>Users must provide accurate personal and travel information during the booking process.</li>
                        <li>BusTicket reserves the right to cancel bookings in case of fraud or invalid details.</li>
                    </ul>

                    <h3>2. Payment Policy</h3>
                    <ul>
                        <li>Payments can be made online using debit/credit cards, UPI, or net banking.</li>
                        <li>All transactions are processed securely through our payment gateway partners.</li>
                        <li>BusTicket is not responsible for any payment failures caused by third-party providers.</li>
                    </ul>

                    <h3>3. Cancellation & Refunds</h3>
                    <ul>
                        <li>Cancellations must be made at least 24 hours before the scheduled departure time.</li>
                        <li>Refunds will be processed after deducting applicable cancellation charges.</li>
                        <li>No refunds will be provided for no-shows or cancellations made within 24 hours of departure.</li>
                    </ul>

                    <h3>4. Passenger Responsibility</h3>
                    <ul>
                        <li>Passengers must carry valid government ID proof while boarding.</li>
                        <li>Arrive at the boarding point at least 30 minutes before departure.</li>
                        <li>BusTicket is not liable for delays caused by traffic, weather, or external factors.</li>
                    </ul>

                    <h3>5. Liability</h3>
                    <ul>
                        <li>BusTicket acts only as a booking platform and does not operate buses directly.</li>
                        <li>The bus operators are responsible for service quality, safety, and passenger comfort.</li>
                        <li>BusTicket is not responsible for any loss, injury, or damages during travel.</li>
                    </ul>

                    <h3>6. Privacy Policy</h3>
                    <p>We respect your privacy. All customer data is kept confidential and used only for booking and support purposes. Please review our <a href="privacy.php">Privacy Policy</a> for more details.</p>

                    <h3>7. Changes to Terms</h3>
                    <p>BusTicket reserves the right to update these Terms and Conditions at any time. Users are advised to check this page regularly.</p>

                    <p style="margin-top:20px;"><strong>By booking with us, you acknowledge that you have read and agreed to these Terms and Conditions.</strong></p>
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

    <script src="assets/js/script.js"></script>
</body>
</html>
