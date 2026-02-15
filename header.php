<?php
session_start();
?>

<nav>
  <ul>
    <li><a href="index.php">Home</a></li>
    <li><a href="tours.php">Tours</a></li>
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="book.php">Book Now</a></li>

    <?php if(isset($_SESSION['user_id'])): ?>
        <!-- Jo login thai gayo hoy to -->
        <li><a href="logout.php">Logout</a></li>
    <?php else: ?>
        <!-- Jo login nathi to -->
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
    <?php endif; ?>
  </ul>
</nav>
