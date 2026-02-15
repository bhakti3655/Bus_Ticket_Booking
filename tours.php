<?php
session_start();
require_once 'config/database.php';

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Fetch all active tours
$query = "SELECT * FROM tours WHERE status = 'active' ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tours - Bus Ticket Booking System</title>
    <link rel="stylesheet" href="assets/css/style.css">
  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .tours-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .tour-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.2s;
        }
        .tour-card:hover {
            transform: translateY(-5px);
        }
        .tour-card img {
            width: 100%;
            height: 180px;
            border-radius: 10px;
            object-fit: cover;
            margin-bottom: 15px;
        }
        .tour-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
        }
        .tour-card p {
            font-size: 14px;
            margin-bottom: 10px;
            color: #555;
        }
        .tour-info {
            font-size: 14px;
            margin-bottom: 5px;
        }
        .tour-price {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
            margin: 15px 0;
        }
        .tour-actions {
            display: flex;
            gap: 10px;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            border-radius: 5px;
            text-align: center;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
        }
        .btn-details {
            background: #6c63ff;
        }
        .btn-book {
            background: #28a745;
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

    <!-- Tours Section -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <h2 class="section-title">Popular Tours</h2>
            <div class="tours-container">
                <?php if(count($tours) > 0): ?>
                    <?php foreach($tours as $tour): ?>
                <div class="tour-card">
                            <img src="assets/images/<?= !empty($tour['image']) ? $tour['image'] : 'default-tour.jpg'; ?>" alt="<?= htmlspecialchars($tour['name']); ?>">
                            <h3><?= htmlspecialchars($tour['name']); ?></h3>
                            <p><?= htmlspecialchars(substr($tour['description'], 0, 120)) . '...'; ?></p>
                            <div class="tour-info"><i class="fas fa-clock"></i> Duration: <?= htmlspecialchars($tour['duration']); ?></div>
                            <?php if(!empty($tour['stops'])): ?>
                                <div class="tour-info"><i class="fas fa-map-marker-alt"></i> Stops: <?= htmlspecialchars($tour['stops']); ?></div>
                            <?php endif; ?>
                            <?php if(!empty($tour['night_rest'])): ?>
                                <div class="tour-info"><i class="fas fa-bed"></i> Night Rest: <?= htmlspecialchars(substr($tour['night_rest'], 0, 50)) . '...'; ?></div>
                            <?php endif; ?>
                            <?php if(!empty($tour['lunch_details'])): ?>
                                <div class="tour-info"><i class="fas fa-utensils"></i> Lunch: <?= htmlspecialchars(substr($tour['lunch_details'], 0, 50)) . '...'; ?></div>
                            <?php endif; ?>
                            <div class="tour-price">₹<?= number_format($tour['price'], 2); ?></div>
                    <div class="tour-actions">
                                <a href="tour-details.php?id=<?= $tour['id']; ?>" class="btn btn-details">
                                    <i class="fas fa-info-circle"></i> View Details
                                </a>
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <a href="booking.php?tour_id=<?= $tour['id']; ?>" class="btn btn-book">
                                        <i class="fas fa-calendar-check"></i> Book Now
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-book">
                                        <i class="fas fa-sign-in-alt"></i> Login to Book
                                    </a>
                                <?php endif; ?>
                    </div>
                </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-tours" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <h3>No tours available at the moment.</h3>
                        <p>Please check back later for exciting tour packages.</p>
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

</body>
</html>
