<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rajasthan Tour - Bus Ticket Booking System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .tour-details {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-top: 100px;
        }
        .tour-details img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .tour-details h2 {
            font-size: 26px;
            margin-bottom: 15px;
            color: #333;
        }
        .tour-info {
            font-size: 15px;
            margin: 8px 0;
            color: #444;
        }
        .tour-price {
            font-size: 22px;
            font-weight: bold;
            color: #007bff;
            margin: 20px 0;
        }
        .tour-actions {
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 5px;
            text-align: center;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            margin-right: 10px;
        }
        .btn-book {
            background: #28a745;
        }
        .btn-back {
            background: #6c63ff;
        }
    </style>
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
                <li><a href="tours.php" class="active">Tours</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="booking.php">Book Now</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </nav>
    </header>

    <!-- Tour Details Section -->
    <section class="section">
        <div class="container">
            <div class="tour-details">
                <img src="assets/images/raj.jpg" alt="Rajasthan Tour">
                <h2>Rajasthan Tour</h2>
                <p>
                    Discover the royal state of <b>Rajasthan</b>, famous for its majestic forts, palaces, deserts, and vibrant culture. 
                    Experience the <b>Thar Desert</b>, camel rides, colorful bazaars, and the heritage cities of Jaipur, Jodhpur, and Udaipur.
                </p>

                <div class="tour-info"><i class="fas fa-clock"></i> <b>Duration:</b> 5 Days 4 Nights</div>
                <div class="tour-info"><i class="fas fa-map-marker-alt"></i> <b>Stops:</b> Jaipur → Jodhpur → Udaipur → Jaisalmer</div>
                <div class="tour-info"><i class="fas fa-bed"></i> <b>Night Rest:</b> Heritage hotel stay</div>
                <div class="tour-info"><i class="fas fa-utensils"></i> <b>Meals:</b> Breakfast & Dinner included</div>

                <div class="tour-price">Price: ₹12,500</div>

                <h3>Itinerary</h3>
                <ul>
                    <li><b>Day 1:</b> Arrival at Jaipur → City Palace & Jantar Mantar → Overnight stay in Jaipur</li>
                    <li><b>Day 2:</b> Jaipur → Amber Fort → Drive to Jodhpur → Mehrangarh Fort visit</li>
                    <li><b>Day 3:</b> Jodhpur → Udaipur → City Palace & Lake Pichola visit → Overnight stay in Udaipur</li>
                    <li><b>Day 4:</b> Udaipur → Drive to Jaisalmer → Desert Safari & Camel Ride → Overnight stay in desert camp</li>
                    <li><b>Day 5:</b> Morning desert view → Return journey to Jaipur/Mumbai</li>
                </ul>

                <div class="tour-actions">
                    <?php if(isset($_SESSION['user'])): ?>
                        <a href="booking.php?tour=rajasthan" class="btn btn-book"><i class="fas fa-ticket-alt"></i> Book Now</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-book"><i class="fas fa-ticket-alt"></i> Login to Book</a>
                    <?php endif; ?>
                    <a href="tours.php" class="btn btn-back"><i class="fas fa-arrow-left"></i> Back to Tours</a>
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
                    <p><i class="fas fa-map-marker-alt"></i> Mumbai, Maharashtra, India</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 BusTicket. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
