<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Temple Page</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>


<body>

    <!-- Navigation Header -->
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
        
       <header>
        <center>
        <h1>-------------------------------------------</h1>
        <h1>----------------------------------------</h1>
        
       <h1>Welcome to the Temple Page</h1>
       </center>
        
    </header>



    <?php
// Simple data array for temples
$temples = [
    'dwarka' => [
        'name' => 'Dwarka Temple',
        'description' => 'Dwarka Temple, also known as Dwarkadhish Temple, is a famous Hindu temple dedicated to Lord Krishna in Dwarka, Gujarat.',
        'location' => 'Dwarka, Gujarat',
        'timings' => '6:00 AM - 9:00 PM',
        'image' => 'assets/images/dw.jpg'
    ],
    'somnath' => [
        'name' => 'Somnath Temple',
        'description' => 'Somnath Temple is one of the twelve Jyotirlinga shrines of Lord Shiva, located in Somnath, Gujarat.',
        'location' => 'Somnath, Gujarat',
        'timings' => '5:00 AM - 9:30 PM',
        'image' => 'assets/images/som.jpg'
    ],
    'modhera' =>[
        'name' =>'Modhera Sun Temple',
        'description' =>'The Sun Temple of Modhera is a Hindu temple dedicated to the solar deity Surya located in the village of Modhera in Mehsana district, Gujarat, India.',
        'location' =>'Mehsana,Gujarat',
        'timings' =>'8:00 AM-6:00 PM',
        'image' => 'assets/images/sun.jpg'
    ],
    'swaminarayan' =>[
        'name' =>'BAPS Swaminarayan Temple',
        'description' =>'Swaminarayan Temple is a Hindu temple city of Rajkot in Rajklot district, Gujarat.',
        'location' =>'Rajkot,Gujarat',
        'timings' =>'8:00 AM-8:00 PM',
        'image' => 'assets/images/swa.webp'
    ],
    'bhadreshwar' =>[
        'name' =>'Bhadreshwar Jain Temple',
        'description' =>'Bhadreshwar Jain Temple, also known as Vasai Jain Temple , is a temple of historical importance located in Bhadreshwar village in Mundra taluka of Kutch, Gujarat, India. ',
        'location' =>'Mehsana,Gujarat',
        'timings' =>'10:00 AM-5:30 PM',
        'image' => 'assets/images/jain.jpg'
    ],
    'ambaji' =>[
        'name' =>'Ambaji Temple',
        'description' =>'Ambaji is a census town in Banaskantha district in the state of Gujarat, India.',
        'location' =>'Mehsana,Gujarat',
        'timings' =>'7:00 AM-5:00 PM',
        'image' => 'assets/images/amb.jpg'
    ],
    'nilkhanthdham' =>[
        'name' =>'Nilkhanthdham Temple',
        'description' =>'Nilkanthdham Swaminarayan Temple is located he village of Poicha, near Rajpipla Narmada District, Gujarat,India.',
        'location' =>'Rajpipla Narmada ,Gujarat',
        'timings' =>'8:00 AM-6:00 PM',
        'image' => 'assets/images/nil.webp'
    ],
    'salangpur' =>[
        'name' =>'Shree Kashtabhanjan Dev Hanumanji Temple',
        'description' =>'This mandir of Hanumanji was located in Salangpur village which is in Gujarat.',
        'location' =>'Salangpur,Gujarat',
        'timings' =>'8:00 AM-6:00 PM',
        'image' => 'assets/images/sarangpur.jpg'
    ],
    'Jagannath Temple' =>[
        'name' =>'Jagannath Temple',
        'description' =>'Lakhota lake also known as lakhota talab, is a very beautiful lake and offers a scenic view to the visitors located at Jamnagar, Gujarat.',
        'location' =>'Jamnagar,Gujarat',
        'timings' =>'7:00 AM-4:15 PM',
        'image' => 'assets/images/jag.jpg'
    ],
    'Ram Madhi' =>[
        'name' =>'Ram Madhi Temple',
        'description' =>'Ram Madhi temple is situated near the Tapi river where you can explore the river view and also get the peace surat in district, Gujarat, India.',
        'location' =>'Surat,Gujarat',
        'timings' =>'10:00 AM-4:00 PM',
        'image' => 'assets/images/ram.webp'
    ]
    // Add more temples if you want
];
?>



<div class="temple-container">
    <?php foreach ($temples as $key => $temple): ?>
        <div class="temple-card">
            <img src="<?= htmlspecialchars($temple['image']) ?>" alt="<?= htmlspecialchars($temple['name']) ?>">
            <h2><?= htmlspecialchars($temple['name']) ?></h2>
            <p><strong>Location:</strong> <?= htmlspecialchars($temple['location']) ?></p>
            <p><?= htmlspecialchars($temple['description']) ?></p>
            <p><strong>Timings:</strong> <?= htmlspecialchars($temple['timings']) ?></p>
            <a href="booking.php?destination=<?= urlencode($temple['name']) ?>" class="book-btn">Book Bus</a>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>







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