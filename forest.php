<?php
session_start();
require_once 'config/database.php';

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Get Forest tours from database
$tours_query = "SELECT * FROM tours WHERE status = 'active' AND (name LIKE '%forest%' OR name LIKE '%wildlife%' OR name LIKE '%Gir%' OR stops LIKE '%forest%' OR stops LIKE '%wildlife%') ORDER BY created_at DESC";
$tours_stmt = $conn->prepare($tours_query);
$tours_stmt->execute();
$forest_tours = $tours_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get Forest gallery items from database
$gallery_query = "SELECT * FROM gallery WHERE status = 'active' AND (category = 'Forest' OR category = 'Wildlife' OR title LIKE '%forest%' OR title LIKE '%wildlife%' OR title LIKE '%Gir%') ORDER BY created_at DESC";
$gallery_stmt = $conn->prepare($gallery_query);
$gallery_stmt->execute();
$forest_gallery = $gallery_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forest Tours & Wildlife - Bus Ticket Booking System</title>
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
                <?php if(isset($_SESSION['user_id'])): ?>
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
    <section class="hero" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('assets/images/forest-bg.jpg'); background-size: cover; background-position: center; height: 60vh; display: flex; align-items: center; justify-content: center; text-align: center; color: white;">
        <div class="hero-content">
            <h1 style="font-size: 3rem; margin-bottom: 1rem;"><i class="fas fa-tree"></i> Forest & Wildlife</h1>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">Explore nature trails and wildlife sanctuaries</p>
            <a href="#tours" class="btn btn-primary" style="padding: 12px 30px; font-size: 1.1rem;">Explore Tours</a>
        </div>
    </section>

    <!-- Forest Tours Section -->
    <?php if (!empty($forest_tours)): ?>
        <section class="section" id="tours">
            <div class="container">
                <h2 class="section-title">Forest & Wildlife Tours</h2>
                <p class="section-subtitle">Discover the beauty of nature and wildlife with our guided tours</p>
                
                <div class="tours-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 2rem;">
                    <?php foreach($forest_tours as $tour): ?>
                        <div class="tour-card" style="background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); overflow: hidden;">
                            <img src="assets/images/<?= !empty($tour['image']) ? $tour['image'] : 'default-tour.jpg'; ?>" 
                                 alt="<?= htmlspecialchars($tour['name']); ?>" 
                                 style="width: 100%; height: 200px; object-fit: cover;">
                            <div style="padding: 20px;">
                                <h3 style="margin: 0 0 10px 0; font-size: 20px; color: #333;">
                                    <?= htmlspecialchars($tour['name']); ?>
                                </h3>
                                <p style="color: #666; margin: 0 0 10px 0; font-size: 14px;">
                                    <?= htmlspecialchars(substr($tour['description'], 0, 120)) . '...'; ?>
                                </p>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                                    <span style="font-size: 18px; font-weight: bold; color: #007bff;">
                                        ₹<?= number_format($tour['price'], 2); ?>
                                    </span>
                                    <?php if(isset($_SESSION['user_id'])): ?>
                                        <a href="booking.php?tour_id=<?= $tour['id']; ?>" 
                                           style="background: #28a745; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 14px;">
                                            Book Now
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" 
                                           style="background: #6c757d; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 14px;">
                                            Login to Book
                                        </a>
                                    <?php endif; ?>
        </div>
    </div>
</div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Forest Gallery Section -->
    <?php if (!empty($forest_gallery)): ?>
        <section class="section">
            <div class="container">
                <h2 class="section-title">Forest & Wildlife Gallery</h2>
                <p class="section-subtitle">Beautiful moments from nature and wildlife experiences</p>
                
                <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 2rem;">
                    <?php foreach($forest_gallery as $image): ?>
                        <div class="gallery-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                            <div style="position: relative;">
                                <img src="<?= htmlspecialchars($image['image_path']); ?>" 
                                     alt="<?= htmlspecialchars($image['title']); ?>"
                                     style="width: 100%; height: 200px; object-fit: cover; cursor: pointer;"
                                     onclick="openLightbox('<?= htmlspecialchars($image['image_path']); ?>', '<?= htmlspecialchars($image['title']); ?>', '<?= htmlspecialchars($image['description'] ?? ''); ?>')">
                                <div style="position: absolute; top: 10px; right: 10px; background: rgba(17, 153, 142, 0.9); color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">
                                    <?= htmlspecialchars($image['category']); ?>
                                </div>
                            </div>
                            <div style="padding: 15px;">
                                <h3 style="margin: 0 0 8px 0; font-size: 16px; color: #333;">
                                    <?= htmlspecialchars($image['title']); ?>
                                </h3>
                                <?php if(!empty($image['description'])): ?>
                                    <p style="margin: 0; color: #666; font-size: 13px; line-height: 1.4;">
                                        <?= htmlspecialchars(substr($image['description'], 0, 80)) . (strlen($image['description']) > 80 ? '...' : ''); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
        </div>
    </div>
        </section>
    <?php endif; ?>

    <!-- Empty State -->
    <?php if (empty($forest_tours) && empty($forest_gallery)): ?>
        <section class="section">
            <div class="container">
                <div style="text-align: center; padding: 60px 20px;">
                    <i class="fas fa-tree" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <h3>No Forest Tours Available</h3>
                    <p>Check back later for exciting forest and wildlife tour packages.</p>
                    <a href="tours.php" class="btn btn-primary" style="margin-top: 1rem;">View All Tours</a>
        </div>
    </div>
        </section>
    <?php endif; ?>
    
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

    <!-- Lightbox Styles -->
    <style>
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
            border-radius: 8px;
        }
        
        .lightbox-close {
            position: absolute;
            right: 1rem;
            top: 1rem;
            color: white;
            font-size: 2rem;
            cursor: pointer;
            background: rgba(0,0,0,0.5);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .lightbox-close:hover {
            background: rgba(0,0,0,0.8);
        }
        
        .lightbox-content h3 {
            color: white;
            margin-top: 1rem;
        }
        
        .lightbox-content p {
            color: #ccc;
            margin-top: 0.5rem;
        }
    </style>

    <script>
        // Lightbox functionality
        function openLightbox(imageSrc, title, description) {
            // Create lightbox overlay
            const lightbox = document.createElement('div');
            lightbox.className = 'lightbox';
            lightbox.style.display = 'block';
            lightbox.innerHTML = `
                <div class="lightbox-content">
                    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
                    <img src="${imageSrc}" alt="${title}">
                    <h3>${title}</h3>
                    ${description ? `<p>${description}</p>` : ''}
                </div>
            `;
            
            document.body.appendChild(lightbox);
            
            // Close on overlay click
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) {
                    closeLightbox();
                }
            });
            
            // Close on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeLightbox();
                }
            });
        }
        
        function closeLightbox() {
            const lightbox = document.querySelector('.lightbox');
            if (lightbox) {
                lightbox.remove();
            }
        }
    </script>

</body>
</html>