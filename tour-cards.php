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
    <title>Tour Cards - Bus Ticket Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/tour-cards.css">
</head>
<body>
    <!-- Header Navigation -->
    <header class="header sticky-top">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <i class="fas fa-bus me-2"></i>BusTicket
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">
                                <i class="fas fa-home me-1"></i>Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="tours.php">
                                <i class="fas fa-map-marked-alt me-1"></i>Tours
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="gallery.php">
                                <i class="fas fa-images me-1"></i>Gallery
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="booking.php">
                                <i class="fas fa-ticket-alt me-1"></i>Book Now
                            </a>
                        </li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-user me-1"></i><?= htmlspecialchars($_SESSION['user_name']); ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="dashboard.php">
                                        <i class="fas fa-dashboard me-1"></i>Dashboard
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="logout.php">
                                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                                    </a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="login.php">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="register.php">
                                    <i class="fas fa-user-plus me-1"></i>Register
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">
                                <i class="fas fa-phone me-1"></i>Contact
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold text-white mb-4">Popular Tour Packages</h1>
                    <p class="lead text-white mb-4">Explore the most beautiful destinations across India with our comfortable bus tours. Experience culture, adventure, and natural beauty.</p>
                </div>
                <div class="col-lg-4">
                    <div class="search-box">
                        <h5 class="mb-3">Find Your Perfect Tour</h5>
                        <form class="row g-2">
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Search destinations..." id="searchTours">
                            </div>
                            <div class="col-6">
                                <select class="form-select" id="filterPrice">
                                    <option value="">Price Range</option>
                                    <option value="0-2000">Under ₹2,000</option>
                                    <option value="2000-3000">₹2,000 - ₹3,000</option>
                                    <option value="3000-5000">₹3,000 - ₹5,000</option>
                                    <option value="5000+">Above ₹5,000</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <select class="form-select" id="filterDuration">
                                    <option value="">Duration</option>
                                    <option value="1">1 Day</option>
                                    <option value="2">2 Days</option>
                                    <option value="3">3+ Days</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tour Cards Section -->
    <section class="tours-section py-5">
        <div class="container">
            <div class="row g-4" id="toursContainer">
                <?php if(count($tours) > 0): ?>
                    <?php foreach($tours as $tour): ?>
                        <div class="col-lg-4 col-md-6 tour-item" 
                             data-price="<?= $tour['price']; ?>" 
                             data-duration="<?= $tour['duration']; ?>" 
                             data-name="<?= strtolower($tour['name']); ?>">
                            <div class="tour-card h-100">
                                <!-- Tour Image -->
                                <div class="tour-image-container">
                                    <img src="assets/images/<?= !empty($tour['image']) ? htmlspecialchars($tour['image']) : 'default-tour.jpg'; ?>" 
                                         alt="<?= htmlspecialchars($tour['name']); ?>" 
                                         class="tour-image">
                                    <div class="tour-overlay">
                                        <div class="tour-price-badge">
                                            <span class="price">₹<?= number_format($tour['price'], 0); ?></span>
                                            <small>per person</small>
                                        </div>
                                        <div class="tour-actions-overlay">
                                            <a href="tour-details.php?id=<?= $tour['id']; ?>" 
                                               class="btn btn-light btn-sm me-2" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button class="btn btn-light btn-sm" 
                                                    onclick="addToWishlist(<?= $tour['id']; ?>)" 
                                                    title="Add to Wishlist">
                                                <i class="fas fa-heart"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tour Content -->
                                <div class="tour-content">
                                    <div class="tour-header">
                                        <h5 class="tour-title"><?= htmlspecialchars($tour['name']); ?></h5>
                                        <div class="tour-rating">
                                            <span class="stars">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star-half-alt"></i>
                                            </span>
                                            <small class="text-muted">(4.5)</small>
                                        </div>
                                    </div>

                                    <p class="tour-description">
                                        <?= htmlspecialchars(substr($tour['description'], 0, 120)) . '...'; ?>
                                    </p>

                                    <!-- Tour Details -->
                                    <div class="tour-details">
                                        <div class="detail-item">
                                            <i class="fas fa-clock text-primary"></i>
                                            <span><strong>Duration:</strong> <?= htmlspecialchars($tour['duration']); ?></span>
                                        </div>
                                        
                                        <?php if(!empty($tour['stops'])): ?>
                                        <div class="detail-item">
                                            <i class="fas fa-map-marker-alt text-danger"></i>
                                            <span><strong>Route:</strong> <?= htmlspecialchars(substr($tour['stops'], 0, 40)) . '...'; ?></span>
                                        </div>
                                        <?php endif; ?>

                                        <?php if(!empty($tour['night_rest'])): ?>
                                        <div class="detail-item">
                                            <i class="fas fa-bed text-info"></i>
                                            <span><strong>Stay:</strong> <?= htmlspecialchars(substr($tour['night_rest'], 0, 30)) . '...'; ?></span>
                                        </div>
                                        <?php endif; ?>

                                        <?php if(!empty($tour['lunch_details'])): ?>
                                        <div class="detail-item">
                                            <i class="fas fa-utensils text-warning"></i>
                                            <span><strong>Meals:</strong> <?= htmlspecialchars(substr($tour['lunch_details'], 0, 30)) . '...'; ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Tour Price and Actions -->
                                    <div class="tour-footer">
                                        <div class="price-section">
                                            <span class="price-label">Starting from</span>
                                            <span class="price-amount">₹<?= number_format($tour['price'], 0); ?></span>
                                        </div>
                                        
                                        <div class="action-buttons">
                                            <a href="tour-details.php?id=<?= $tour['id']; ?>" 
                                               class="btn btn-outline-primary btn-sm flex-fill me-2">
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </a>
                                            
                                            <?php if(isset($_SESSION['user_id'])): ?>
                                                <a href="booking.php?tour_id=<?= $tour['id']; ?>" 
                                                   class="btn btn-success btn-sm flex-fill">
                                                    <i class="fas fa-calendar-check me-1"></i>Book Now
                                                </a>
                                            <?php else: ?>
                                                <a href="login.php" 
                                                   class="btn btn-success btn-sm flex-fill">
                                                    <i class="fas fa-sign-in-alt me-1"></i>Login to Book
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Special Offers Badge -->
                                <?php if($tour['price'] < 2000): ?>
                                <div class="special-offer-badge">
                                    <span>Budget Friendly</span>
                                </div>
                                <?php elseif($tour['price'] > 3500): ?>
                                <div class="special-offer-badge premium">
                                    <span>Premium</span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="no-tours-container text-center py-5">
                            <i class="fas fa-map-marked-alt display-1 text-muted mb-4"></i>
                            <h3 class="mb-3">No Tours Available</h3>
                            <p class="text-muted mb-4">We're currently updating our tour packages. Please check back soon for exciting new destinations!</p>
                            <a href="contact.php" class="btn btn-primary">
                                <i class="fas fa-phone me-2"></i>Contact Us for Custom Tours
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Load More Button -->
            <?php if(count($tours) >= 6): ?>
            <div class="text-center mt-5">
                <button class="btn btn-outline-primary btn-lg" id="loadMoreBtn">
                    <i class="fas fa-plus me-2"></i>Load More Tours
                </button>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="fw-bold">Why Choose Our Tours?</h2>
                    <p class="text-muted">Experience the best of travel with our carefully curated tour packages</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5>Safe & Secure</h5>
                        <p>Your safety is our priority with verified drivers and well-maintained buses</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h5>Best Prices</h5>
                        <p>Competitive pricing with no hidden charges and flexible payment options</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5>24/7 Support</h5>
                        <p>Round-the-clock customer support for any assistance you need</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <h5>Expert Guides</h5>
                        <p>Experienced local guides to make your journey memorable and informative</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <h5 class="mb-3">
                        <i class="fas fa-bus me-2"></i>BusTicket
                    </h5>
                    <p class="text-light">Your trusted partner for comfortable and safe bus travel across India. Experience the beauty of incredible destinations with us.</p>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="tours.php" class="text-light text-decoration-none">Tours</a></li>
                        <li><a href="gallery.php" class="text-light text-decoration-none">Gallery</a></li>
                        <li><a href="booking.php" class="text-light text-decoration-none">Book Now</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="contact.php" class="text-light text-decoration-none">Contact Us</a></li>
                        <li><a href="faq.php" class="text-light text-decoration-none">FAQ</a></li>
                        <li><a href="terms.php" class="text-light text-decoration-none">Terms & Conditions</a></li>
                        <li><a href="privacy.php" class="text-light text-decoration-none">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="mb-3">Destinations</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Saputara</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Matheran</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Gir Forest</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Dwarka</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="mb-3">Contact Info</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            +91 98765 43210
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            info@busticket.com
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Ahmedabad, Gujarat, India
                        </li>
                        <li>
                            <i class="fas fa-clock me-2"></i>
                            24/7 Available
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 BusTicket. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">Made with <i class="fas fa-heart text-danger"></i> in India</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Search functionality
        document.getElementById('searchTours').addEventListener('input', function() {
            filterTours();
        });

        document.getElementById('filterPrice').addEventListener('change', function() {
            filterTours();
        });

        document.getElementById('filterDuration').addEventListener('change', function() {
            filterTours();
        });

        function filterTours() {
            const searchTerm = document.getElementById('searchTours').value.toLowerCase();
            const priceRange = document.getElementById('filterPrice').value;
            const duration = document.getElementById('filterDuration').value;
            
            const tourItems = document.querySelectorAll('.tour-item');
            
            tourItems.forEach(item => {
                let show = true;
                
                // Search filter
                if (searchTerm && !item.dataset.name.includes(searchTerm)) {
                    show = false;
                }
                
                // Price filter
                if (priceRange && show) {
                    const price = parseFloat(item.dataset.price);
                    if (priceRange === '0-2000' && price >= 2000) show = false;
                    if (priceRange === '2000-3000' && (price < 2000 || price >= 3000)) show = false;
                    if (priceRange === '3000-5000' && (price < 3000 || price >= 5000)) show = false;
                    if (priceRange === '5000+' && price < 5000) show = false;
                }
                
                // Duration filter
                if (duration && show) {
                    const tourDuration = item.dataset.duration.toLowerCase();
                    if (duration === '1' && !tourDuration.includes('1 day')) show = false;
                    if (duration === '2' && !tourDuration.includes('2 day')) show = false;
                    if (duration === '3' && (!tourDuration.includes('3 day') && !tourDuration.includes('night'))) show = false;
                }
                
                item.style.display = show ? 'block' : 'none';
            });
        }

        // Wishlist functionality
        function addToWishlist(tourId) {
            // Check if user is logged in
            <?php if (!isset($_SESSION['user_id'])): ?>
                alert('Please login to add tours to wishlist');
                window.location.href = 'login.php';
                return;
            <?php endif; ?>
            
            // Add to wishlist logic here
            fetch('api/add_to_wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({tour_id: tourId})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Tour added to wishlist!');
                } else {
                    alert('Error adding to wishlist');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Load more functionality
        document.getElementById('loadMoreBtn')?.addEventListener('click', function() {
            // Load more tours logic here
            alert('Load more functionality would be implemented here');
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe tour cards for animation
        document.querySelectorAll('.tour-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    </script>
</body>
</html>