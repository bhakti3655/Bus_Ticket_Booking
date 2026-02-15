<?php
// Admin Navigation Bar
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
?>

<header class="admin-header">
    <div class="container-fluid">
        <nav class="navbar">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-user-shield"></i> Admin Panel
            </a>
            
            <div class="navbar-nav d-flex flex-row">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a class="nav-link" href="tours.php">
                    <i class="fas fa-route"></i> Tours
                </a>
                <a class="nav-link" href="buses.php">
                    <i class="fas fa-bus"></i> Buses
                </a>
                <a class="nav-link" href="bookings.php">
                    <i class="fas fa-ticket-alt"></i> Bookings
                </a>
                <a class="nav-link" href="gallery.php">
                    <i class="fas fa-image"></i> Gallery
                </a>
                <a class="nav-link" href="users.php">
                    <i class="fas fa-users"></i> Users
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>
    </div>
</header>
