<?php
session_start();
require_once 'config/database.php';

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Get Hill Station tours from database
$tours_query = "SELECT * FROM tours WHERE status = 'active' AND (name LIKE '%hill%' OR name LIKE '%mountain%' OR name LIKE '%Saputara%' OR name LIKE '%Matheran%' OR stops LIKE '%hill%' OR stops LIKE '%mountain%') ORDER BY created_at DESC";
$tours_stmt = $conn->prepare($tours_query);
$tours_stmt->execute();
$hill_tours = $tours_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get Hill Station gallery items from database
$gallery_query = "SELECT * FROM gallery WHERE status = 'active' AND (category = 'Hill Station' OR title LIKE '%hill%' OR title LIKE '%mountain%' OR title LIKE '%Saputara%' OR title LIKE '%Matheran%') ORDER BY created_at DESC";
$gallery_stmt = $conn->prepare($gallery_query);
$gallery_stmt->execute();
$hill_gallery = $gallery_stmt->fetchAll(PDO::FETCH_ASSOC);

// If no database items found, use fallback data
if (empty($hill_tours) && empty($hill_gallery)) {
$hillstations = [
    [
        "name" => "Pavagadh",
        "location" => "Panchmahal,Gujarat",
        "image" => "assets/images/pava.jpg",
        "description" => "Pavagadh is a place in the Panchmahal district of the Indian state of Gujarat where a famous temple of Mahakali is located."
    ],
    [
        "name" => "Osam",
        "location" => "Rajkot,Gujarat",
        "image" => "assets/images/osam.jpg",
        "description" => " Visitors can find a peaceful picnic spot with two large ponds, visit spots like the Hidimba swing and Bhim's Thali, and enjoy the scenic view of the surrounding area, particularly during the monsoon season."
    ],
    [
        "name" => "Saputara",
        "location" => "Surat,Gujarat",
        "image" => "assets/images/saputara.jpg",
        "description" => "Saputara is a paradise for both art and environment enthusiasts. You can explore scenic tourist spots such as Sunset Point, Lake Garden, Gira Waterfalls, Vansda National Park and Saputara Lake."
    ],
    [
        "name" => "Matheran",
        "location" => "Mumbai,Maharashtra",
        "image" => "assets/images/mathrean.jpg",
        "description" => "Matheran, a charming hill station in Maharashtra, is renowned for its lush green landscapes, serene ambiance, and pollution-free environment."
    ]
];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hill Stations</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    <!-- Navigation -->
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo"><i class="fas fa-bus"></i> BusTicket</a>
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
        <header>
        <center>
        <h1>-------------------------------------------</h1>
        <h1>----------------------------------------</h1>
        
       <h1>Welcome to the Hillstations Page</h1>
       </center>
        
    </header>

    <!-- Hero Section -->
    <section class="hero" style="background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('assets/images/bg-hill.jpg'); background-size: cover; background-position: center; height: 60vh; display: flex; align-items: center; justify-content: center; text-align: center; color: white; margin-top: 80px;">
        <div class="hero-content">
            <h1 style="font-size: 3rem; margin-bottom: 1rem;"><i class="fas fa-mountain"></i> Hill Stations</h1>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">Discover breathtaking views and serene mountain landscapes</p>
        </div>
    </section>

    <!-- Combined Hill Station Content -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">Explore Hill Stations</h2>
            <p class="section-subtitle">Tours, destinations, and beautiful moments from hill stations</p>
            
            <!-- Content Grid - Tours and Gallery Items Combined -->
            <div class="content-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 2rem;">
                
                <!-- Tours Section -->
                <?php if (!empty($hill_tours)): ?>
                    <?php foreach($hill_tours as $tour): ?>
                        <div class="content-item tour-item" style="background: white; border-radius: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s; position: relative;">
                            <!-- Tour Badge -->
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 2;">
                                <i class="fas fa-route"></i> Tour Package
                            </div>
                            
                            <div style="position: relative;">
                                <img src="assets/images/<?= !empty($tour['image']) ? $tour['image'] : 'default-tour.jpg'; ?>" 
                                     alt="<?= htmlspecialchars($tour['name']); ?>" 
                                     style="width: 100%; height: 220px; object-fit: cover;">
                                
                                <!-- Price Tag -->
                                <div style="position: absolute; bottom: 15px; right: 15px; background: rgba(0,123,255,0.9); color: white; padding: 8px 12px; border-radius: 20px; font-weight: bold;">
                                    ₹<?= number_format($tour['price'], 0); ?>
                                </div>
                            </div>
                            
                            <div style="padding: 20px;">
                                <h3 style="margin: 0 0 10px 0; font-size: 20px; color: #333; font-weight: bold;">
                                    <?= htmlspecialchars($tour['name']); ?>
                                </h3>
                                
                                <?php if(!empty($tour['duration'])): ?>
                                    <div style="display: flex; align-items: center; margin-bottom: 8px; color: #666; font-size: 14px;">
                                        <i class="fas fa-clock" style="margin-right: 8px; color: #007bff;"></i>
                                        <?= htmlspecialchars($tour['duration']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if(!empty($tour['stops'])): ?>
                                    <div style="display: flex; align-items: center; margin-bottom: 8px; color: #666; font-size: 14px;">
                                        <i class="fas fa-map-marker-alt" style="margin-right: 8px; color: #dc3545;"></i>
                                        <?= htmlspecialchars(substr($tour['stops'], 0, 40)) . (strlen($tour['stops']) > 40 ? '...' : ''); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <p style="color: #666; margin: 10px 0 15px 0; font-size: 14px; line-height: 1.5;">
                                    <?= htmlspecialchars(substr($tour['description'], 0, 100)) . '...'; ?>
                                </p>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 18px; font-weight: bold; color: #28a745;">
                                        ₹<?= number_format($tour['price'], 2); ?>
                                    </span>
                                    <?php if(isset($_SESSION['user_id'])): ?>
                                        <a href="booking.php?tour_id=<?= $tour['id']; ?>" 
                                           style="background: linear-gradient(135deg, #28a745, #20c997); color: white; padding: 10px 20px; border-radius: 25px; text-decoration: none; font-size: 14px; font-weight: bold; transition: all 0.3s;">
                                            <i class="fas fa-calendar-check"></i> Book Now
                                        </a>
                                    <?php else: ?>
                                        <a href="login.php" 
                                           style="background: linear-gradient(135deg, #6c757d, #495057); color: white; padding: 10px 20px; border-radius: 25px; text-decoration: none; font-size: 14px; font-weight: bold;">
                                            <i class="fas fa-sign-in-alt"></i> Login to Book
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Gallery Items Section -->
                <?php if (!empty($hill_gallery)): ?>
                    <?php foreach($hill_gallery as $image): ?>
                        <div class="content-item gallery-item" style="background: white; border-radius: 15px; box-shadow: 0 6px 20px rgba(0,0,0,0.1); overflow: hidden; transition: transform 0.3s; position: relative;">
                            <!-- Gallery Badge -->
                            <div style="position: absolute; top: 15px; left: 15px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; z-index: 2;">
                                <i class="fas fa-camera"></i> Gallery
                            </div>
                            
                            <div style="position: relative;">
                                <img src="<?= htmlspecialchars($image['image_path']); ?>" 
                                     alt="<?= htmlspecialchars($image['title']); ?>"
                                     style="width: 100%; height: 220px; object-fit: cover; cursor: pointer;"
                                     onclick="openLightbox('<?= htmlspecialchars($image['image_path']); ?>', '<?= htmlspecialchars($image['title']); ?>', '<?= htmlspecialchars($image['description'] ?? ''); ?>')">
                                
                                <!-- View Icon Overlay -->
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.7); color: white; padding: 10px; border-radius: 50%; opacity: 0; transition: opacity 0.3s;" class="view-overlay">
                                    <i class="fas fa-search-plus" style="font-size: 20px;"></i>
                                </div>
                            </div>
                            
                            <div style="padding: 20px;">
                                <h3 style="margin: 0 0 10px 0; font-size: 18px; color: #333; font-weight: bold;">
                                    <?= htmlspecialchars($image['title']); ?>
                                </h3>
                                
                                <?php if(!empty($image['category'])): ?>
                                    <div style="display: flex; align-items: center; margin-bottom: 8px; color: #666; font-size: 14px;">
                                        <i class="fas fa-tag" style="margin-right: 8px; color: #667eea;"></i>
                                        <?= htmlspecialchars($image['category']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if(!empty($image['description'])): ?>
                                    <p style="margin: 10px 0 0 0; color: #666; font-size: 14px; line-height: 1.5;">
                                        <?= htmlspecialchars(substr($image['description'], 0, 80)) . (strlen($image['description']) > 80 ? '...' : ''); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div style="margin-top: 15px;">
                                    <button onclick="openLightbox('<?= htmlspecialchars($image['image_path']); ?>', '<?= htmlspecialchars($image['title']); ?>', '<?= htmlspecialchars($image['description'] ?? ''); ?>')" 
                                            style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 8px 16px; border: none; border-radius: 20px; font-size: 13px; cursor: pointer; width: 100%;">
                                        <i class="fas fa-eye"></i> View Full Size
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
            </div>
            
            <!-- Empty State -->
            <?php if (empty($hill_tours) && empty($hill_gallery)): ?>
                <div style="text-align: center; padding: 60px 20px; grid-column: 1 / -1;">
                    <i class="fas fa-mountain" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <h3>No Hill Station Content Available</h3>
                    <p>Check back later for exciting hill station tours and beautiful gallery images.</p>
                    <a href="tours.php" class="btn btn-primary" style="margin-top: 1rem;">View All Tours</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Fallback Hill Station Cards (if no database items) -->
    <?php if (empty($hill_tours) && empty($hill_gallery) && isset($hillstations)): ?>
    <main class="temple-container">
        <?php foreach ($hillstations as $station): ?>
            <div class="temple-card">
                <img src="<?= htmlspecialchars($station['image']) ?>" alt="<?= htmlspecialchars($station['name']) ?>">
                <h2><?= htmlspecialchars($station['name']) ?></h2>
                <p><strong>Location:</strong> <?= htmlspecialchars($station['location']) ?></p>
                <p><?= htmlspecialchars($station['description']) ?></p>
                <a href="booking.php?destination=<?= urlencode($station['name']) ?>" class="book-btn">
                   Book Bus
                </a>
            </div>
        <?php endforeach; ?>
    </main>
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
                    <a href="about.php">About Us</a>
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
