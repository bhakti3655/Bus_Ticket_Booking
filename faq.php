<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Bus Ticket Booking System</title>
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
                <li><a href="terms.php">Terms</a></li>
                <li><a href="privacy.php">Privacy</a></li>
                <li><a href="faq.php" class="active">FAQ</a></li>
            </ul>
        </nav>
    </header>

    <!-- FAQ Section -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <div class="form-container">
                <h2 class="section-title">Frequently Asked Questions (FAQ)</h2>

                <div class="terms-content">
                    <h3>1. How do I book a bus ticket?</h3>
                    <p>Simply visit the <a href="booking.php">Book Now</a> page, select your route, date, and bus operator, then complete the payment securely online.</p>

                    <h3>2. Can I cancel my booking?</h3>
                    <p>Yes, bookings can be cancelled at least 24 hours before the departure time. Please check our <a href="terms.php">Terms & Conditions</a> for cancellation policies.</p>

                    <h3>3. How do I get my ticket after booking?</h3>
                    <p>After successful booking, you will receive an e-ticket via email and SMS. You can also download your ticket from your account dashboard.</p>

                    <h3>4. What payment methods are accepted?</h3>
                    <p>We accept debit/credit cards, UPI, net banking, and wallet payments. All payments are processed through secure payment gateways.</p>

                    <h3>5. Do I need to carry a printout of my ticket?</h3>
                    <p>No, you can show the SMS or e-ticket on your mobile phone along with a valid government ID proof while boarding.</p>

                    <h3>6. What happens if the bus is delayed?</h3>
                    <p>BusTicket is not responsible for delays caused by traffic, weather, or other external factors. However, you will be notified by the operator if there are major changes.</p>

                    <h3>7. How do I contact customer support?</h3>
                    <p>You can reach us anytime via the <a href="contact.php">Contact Us</a> page, email at <strong>info@busticket.com</strong>, or call us at <strong>+91 98765 43210</strong>.</p>

                    <h3>8. Is my personal information safe?</h3>
                    <p>Yes, we use SSL encryption and secure servers to protect your data. Please read our <a href="privacy.php">Privacy Policy</a> for more details.</p>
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
                    <a href="privacy.php">Privacy Policy</a>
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
