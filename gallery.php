<?php
session_start();
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Get gallery images
$gallery_query = "SELECT * FROM gallery WHERE status = 'active' ORDER BY created_at DESC";
$gallery_stmt = $conn->prepare($gallery_query);
$gallery_stmt->execute();
$gallery_images = $gallery_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique categories
$categories_query = "SELECT DISTINCT category FROM gallery WHERE status = 'active' AND category IS NOT NULL";
$categories_stmt = $conn->prepare($categories_query);
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Bus Ticket Booking System</title>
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

    <!-- Gallery Section -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <h2 class="section-title">Photo Gallery</h2>
            <p class="section-subtitle">Explore beautiful destinations and memorable moments from our tours</p>
            
            <!-- Category Navigation -->
            <div class="category-navigation" style="text-align: center; margin-bottom: 2rem;">
                <h3 style="margin-bottom: 1rem; color: #333;">Browse by Category</h3>
                <div class="category-buttons" style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                    <a href="hill.php" class="category-btn" style="display: inline-flex; align-items: center; padding: 10px 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 25px; transition: transform 0.3s;">
                        <i class="fas fa-mountain" style="margin-right: 8px;"></i>
                        Hill Stations
                    </a>
                    <a href="forest.php" class="category-btn" style="display: inline-flex; align-items: center; padding: 10px 20px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; text-decoration: none; border-radius: 25px; transition: transform 0.3s;">
                        <i class="fas fa-tree" style="margin-right: 8px;"></i>
                        Forests
                    </a>
                    <a href="temple.php" class="category-btn" style="display: inline-flex; align-items: center; padding: 10px 20px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; text-decoration: none; border-radius: 25px; transition: transform 0.3s;">
                        <i class="fas fa-pray" style="margin-right: 8px;"></i>
                        Temples
                    </a>
                    <a href="adventure.php" class="category-btn" style="display: inline-flex; align-items: center; padding: 10px 20px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; text-decoration: none; border-radius: 25px; transition: transform 0.3s;">
                        <i class="fas fa-camera" style="margin-right: 8px;"></i>
                        Adventure
                    </a>
        </div>
    </div>
            
            <!-- Category Filter -->
            <?php if(count($categories) > 0): ?>
                <div class="gallery-filter" style="text-align: center; margin-bottom: 2rem;">
                    <button class="btn btn-primary" onclick="filterGallery('all')">All</button>
                    <?php foreach($categories as $category): ?>
                        <button class="btn btn-secondary" onclick="filterGallery('<?= htmlspecialchars($category); ?>')">
                            <?= htmlspecialchars($category); ?>
                        </button>
                    <?php endforeach; ?>
        </div>
            <?php endif; ?>
            
            <!-- Gallery Grid -->
            <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <?php if(count($gallery_images) > 0): ?>
                    <?php foreach($gallery_images as $image): ?>
                        <div class="gallery-item" data-category="<?= htmlspecialchars($image['category'] ?? ''); ?>" 
                             style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s;">
                            <div class="gallery-image" style="position: relative; overflow: hidden;">
                                <img src="<?= htmlspecialchars($image['image_path']); ?>" 
                                     alt="<?= htmlspecialchars($image['title']); ?>"
                                     style="width: 100%; height: 250px; object-fit: cover; cursor: pointer;"
                                     onclick="openLightbox('<?= htmlspecialchars($image['image_path']); ?>', '<?= htmlspecialchars($image['title']); ?>', '<?= htmlspecialchars($image['description'] ?? ''); ?>')">
                                <?php if(!empty($image['category'])): ?>
                                    <div class="gallery-category" style="position: absolute; top: 10px; right: 10px; background: rgba(102, 126, 234, 0.9); color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">
                                        <?= htmlspecialchars($image['category']); ?>
        </div>
                                <?php endif; ?>
    </div>
                            <div class="gallery-content" style="padding: 15px;">
                                <h3 style="margin: 0 0 8px 0; font-size: 18px; color: #333;">
                                    <?= htmlspecialchars($image['title']); ?>
                                </h3>
                                <?php if(!empty($image['description'])): ?>
                                    <p style="margin: 0; color: #666; font-size: 14px; line-height: 1.4;">
                                        <?= htmlspecialchars(substr($image['description'], 0, 100)) . (strlen($image['description']) > 100 ? '...' : ''); ?>
                                    </p>
                                <?php endif; ?>
        </div>
    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px;">
                        <i class="fas fa-images" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                        <h3>No gallery images available</h3>
                        <p>Check back later for beautiful photos from our tours.</p>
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
        
        .gallery-item.hidden {
            display: none;
        }
        
        .btn.active {
            background: #667eea;
            color: white;
        }
        
        .category-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        }
    </style>

    <script>
        // Gallery filter functionality
        function filterGallery(category) {
            const items = document.querySelectorAll('.gallery-item');
            const buttons = document.querySelectorAll('.gallery-filter .btn');
            
            // Update button states
            buttons.forEach(btn => {
                btn.classList.remove('active');
                if (btn.textContent.toLowerCase().includes(category.toLowerCase()) || 
                    (category === 'all' && btn.textContent === 'All')) {
                    btn.classList.add('active');
                }
            });
            
            // Filter items
            items.forEach(item => {
                if (category === 'all' || item.dataset.category === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
        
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
        
        // Initialize gallery
        document.addEventListener('DOMContentLoaded', function() {
            // Set "All" as active by default
            const allBtn = document.querySelector('.gallery-filter .btn-primary');
            if (allBtn) {
                allBtn.classList.add('active');
            }
        });
    </script>
    
    <script src="assets/js/script.js"></script>
</body>
</html> 