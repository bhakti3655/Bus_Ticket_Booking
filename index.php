<?php
session_start();
require_once 'config/database.php';

// Get featured tours
$database = new Database();
$conn = $database->getConnection();

$featured_tours_query = "SELECT * FROM tours WHERE status = 'active' LIMIT 6";
$featured_tours_stmt = $conn->prepare($featured_tours_query);
$featured_tours_stmt->execute();
$featured_tours = $featured_tours_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bus Ticket Booking System - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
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
                <?php if(isset($_SESSION['user_id'])): ?>a
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Book Your Bus Tickets Online</h1>
            <p>Travel comfortably with our premium bus services to popular destinations across India</p>
            <a href="booking.php" class="cta-button">Book Now</a>
        </div>
    </section>

    <!-- Search Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Search Buses</h2>
            <div class="form-container">
                <form id="search-form">
                    <div class="grid grid-3">
                        <div class="form-group">
                            <label for="from_location" class="form-label">From</label>
                            <select id="from_location" name="from_location" class="form-control" required>
                                <option value="">Select Departure City</option>
                                <option value="Ahmedabad">Ahmedabad</option>
                                <option value="Mumbai">Mumbai</option>
                                <option value="Delhi">Delhi</option>
                                <option value="Bangalore">Bangalore</option>
                                <option value="Chennai">Chennai</option>
                                <option value="Kolkata">Kolkata</option>
                                <option value="Hyderabad">Hyderabad</option>
                                <option value="Pune">Pune</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="to_location" class="form-label">To</label>
                            <select id="to_location" name="to_location" class="form-control" required>
                                <option value="">Select Destination City</option>
                                <option value="Saputara">Saputara</option>
                                <option value="Matheran">Matheran</option>
                                <option value="Polo Forest">Polo Forest</option>
                                <option value="Gir">Gir Wildlife Sanctuary</option>
                                <option value="Dwarka">Dwarka</option>
                                <option value="Kutch">Kutch</option>
                                <option value="Ahmedabad">Ahmedabad</option>
                                <option value="Mumbai">Mumbai</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="travel_date" class="form-label">Travel Date</label>
                            <input type="date" id="travel_date" name="travel_date" class="form-control" required>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="searchBuses()">
                        <i class="fas fa-search"></i> Search Buses
                    </button>
                </form>
            </div>
            <div id="search-results"></div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section" style="background: #f8f9fa;">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="grid grid-4">
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-shield-alt" style="font-size: 3rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>Safe Travel</h3>
                        <p>Well-maintained buses with experienced drivers for your safety</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-clock" style="font-size: 3rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>On Time</h3>
                        <p>Punctual departure and arrival times guaranteed</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-credit-card" style="font-size: 3rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>Easy Payment</h3>
                        <p>Multiple payment options including UPI, cards, and digital wallets</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body text-center">
                        <i class="fas fa-headset" style="font-size: 3rem; color: #667eea; margin-bottom: 1rem;"></i>
                        <h3>24/7 Support</h3>
                        <p>Round the clock customer support for all your queries</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Tours Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Popular Tours</h2>
            <div class="grid grid-3">
                <?php foreach($featured_tours as $tour): ?>
                <div class="card">
                    <img src="assets/images/tours/<?php echo $tour['image']; ?>" alt="<?php echo $tour['name']; ?>" class="card-img">
                    <div class="card-body">
                        <h3 class="card-title"><?php echo $tour['name']; ?></h3>
                        <p class="card-text"><?php echo substr($tour['description'], 0, 100); ?>...</p>
                        <p><strong>Duration:</strong> <?php echo $tour['duration']; ?></p>
                        <p class="card-price">₹<?php echo number_format($tour['price']); ?></p>
                        <button class="btn btn-primary" onclick="showTourDetails(<?php echo $tour['id']; ?>)">
                            View Details
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center" style="margin-top: 2rem;">
                <a href="tours.php" class="btn btn-primary">View All Tours</a>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="section" style="background: linear-gradient(45deg, #667eea, #764ba2); color: white;">
        <div class="container">
            <h2 class="section-title" style="color: white;">Our Numbers</h2>
            <div class="grid grid-4">
                <div class="text-center">
                    <h3 style="font-size: 3rem; margin-bottom: 0.5rem;">500+</h3>
                    <p>Happy Customers</p>
                </div>
                <div class="text-center">
                    <h3 style="font-size: 3rem; margin-bottom: 0.5rem;">50+</h3>
                    <p>Destinations</p>
                </div>
                <div class="text-center">
                    <h3 style="font-size: 3rem; margin-bottom: 0.5rem;">1000+</h3>
                    <p>Successful Trips</p>
                </div>
                <div class="text-center">
                    <h3 style="font-size: 3rem; margin-bottom: 0.5rem;">24/7</h3>
                    <p>Customer Support</p>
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
                    <div style="margin-top: 1rem;">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="index.php">Home</a>
                    <a href="tours.php">Tours</a>
                    <a href="gallery.php">Gallery</a>
                    <a href="booking.php">Book Now</a>
                    <a href="about.php">About Us</a>
                     <!-- <a href="adventure.php">Adventures</a> -->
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

    <!-- Modal Styles -->
    <style>
        .modal {
            display: block;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 80%;
            max-width: 600px;
            position: relative;
        }
        
        .close {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 2rem;
            cursor: pointer;
        }
        
        .lightbox {
            display: block;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
        }
        
        .lightbox-content {
            position: relative;
            margin: 5% auto;
            width: 80%;
            max-width: 800px;
            text-align: center;
        }
        
        .lightbox-content img {
            max-width: 100%;
            height: auto;
        }
        
        .lightbox-close {
            position: absolute;
            right: 1rem;
            top: 1rem;
            color: white;
            font-size: 2rem;
            cursor: pointer;
        }
        
        .text-center {
            text-align: center;
        }
        
        .error {
            border-color: #dc3545 !important;
        }
    </style>

    <script src="assets/js/script.js"></script>
</body>
</html> 