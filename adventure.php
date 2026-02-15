<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Adventure Page</title>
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




    <!-- Page Title Header -->

    <header>
        <center>
        <h1>-------------------------------------------</h1>
        <h1>----------------------------------------</h1>
        
       <h1>Welcome to the Adventure Page</h1>
       </center>
        
    </header>
    

    <!-- Adventure Cards -->
     <center><h1>Air-base Adventure</h1></center>
    <main class="adventure-container">
        <div class="adventure-card">
            <h2>Paragliding</h2>
            <p>Soaring through the sky with a parachute-like wing.</p>
        <img src="assets/images/im1.jpg" class="slide-image" alt="Mountain Hiking">
         <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
    </div>
           
 
        <div class="adventure-card">
            <h2>Hot Air Ballooning</h2>
            <p>Experiencing the serenity of floating high above the ground.</p>
            
            <img src="assets/images/im2.jpg" alt="Whitewater Rafting" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

        <div class="adventure-card">
            <h2>Skydiving</h2>
            <p>Experience the ultimate thrill of freefalling from the skies.</p>
                
            <img src="assets/images/im3.jpg" alt="Skydiving" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

       </main>


       <center><h1>Snow-base Adventure</h1></center>
    <main class="adventure-container">
        <div class="adventure-card">
            <h2>Skiing and Snowboarding</h2>
            <p> Sliding down snow-covered slopes</p>
            
        <img src="assets/images/im4.jpg" class="slide-image" alt="Mountain Hiking">
         <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
    </div>
           
 
        <div class="adventure-card">
            <h2>Heli-Skiing</h2>
            <p>Skiing in remote areas accessible only by helicopter.</p>
            
            <img src="assets/images/im5.jpg" alt="Whitewater Rafting" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

        <div class="adventure-card">
            <h2>Snowmobiling</h2>
            <p>Riding a motorized snow vehicle.</p>
                 
            <img src="assets/images/im6.webp" alt="Skydiving" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

       </main>


       <center><h1>Land-base Adventure</h1></center>
    <main class="adventure-container">
        <div class="adventure-card">
            <h2>Mountain Hiking</h2>
            <p>Conquer challenging peaks and enjoy breathtaking views.</p>
        <img src="assets/images/img1.jpg" class="slide-image" alt="Mountain Hiking">
         <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
    </div>
           
 
        <div class="adventure-card">
            <h2>Rock Climbing</h2>
            <p>Scaling cliffs and rock formations.</p>
           
            <img src="assets/images/im7.jpg" alt="Whitewater Rafting" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

        <div class="adventure-card">
            <h2>Off-Roading</h2>
            <p>Driving on challenging terrains in vehicles like ATVs or jeeps.</p>
                
            <img src="assets/images/im8.jpg" alt="Skydiving" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

       </main>


       <center><h1>Water-base Adventure</h1></center>
    <main class="adventure-container">
        <div class="adventure-card">
            <h2>Surfing and Wakeboarding</h2>
            <p>Riding on waves or being pulled behind a boat.</p>
        <img src="assets/images/im9.jpg" class="slide-image" alt="Mountain Hiking">
         <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
    </div>
           
 
        <div class="adventure-card">
            <h2>Whitewater Rafting</h2>
            <p>Navigate wild rivers with adrenaline-pumping fun.</p>
            
            <img src="assets/images/img2.jpg" alt="Whitewater Rafting" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

        <div class="adventure-card">
            <h2>Scuba Diving and Snorkeling</h2>
            <p>Exploring underwater worlds, coral reefs, and marine life.</p>
                
            <img src="assets/images/im10.jpg" alt="Skydiving" class="adventure-image" />
             <a href="booking.php?destination=Skydiving" 
           style="display:inline-block; margin-top:10px; padding:10px 15px; background:#007BFF; color:#fff; text-decoration:none; border-radius:5px; font-weight:bold;">
           Book Bus
        </a>
        </div>

       </main>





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

<script>
let slideIndex = 0;
showSlides();

function showSlides() {
    let slides = document.getElementsByClassName("slide");
    
    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";  
    }

    slideIndex++;
    if (slideIndex > slides.length) { slideIndex = 1 }

    slides[slideIndex - 1].style.display = "block";
    setTimeout(showSlides, 3000); // Change slide every 3 seconds
}
</script>
</body>
</html>
