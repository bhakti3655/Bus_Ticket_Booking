<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Fetch all tours
$query = "SELECT * FROM tours ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$tours = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Tours | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Manage Tours</h1>
                <p class="page-subtitle">Add, edit, and manage tour packages</p>
            </div>

            <?php 
            // Display success/error message after an action (e.g., edit/delete)
            if (isset($_SESSION['tour_message'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['tour_message']); ?></div>
                <?php unset($_SESSION['tour_message']); ?>
            <?php endif; ?>

            <div class="form-container">
                <a href="add_tour.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Tour
                </a>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tour Name</th>
                            <th>From Location</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($tours) > 0): ?>
                            <?php foreach($tours as $tour): ?>
                                <tr>
                                    <td><?= htmlspecialchars($tour['id']); ?></td>
                                    <td><?= htmlspecialchars($tour['name']); ?></td>
                                    <td><?= htmlspecialchars($tour['from_location'] ?? 'N/A'); ?></td>
                                    <td>₹<?= htmlspecialchars($tour['price']); ?></td>
                                    <td>
                                        <?php if($tour['status'] == 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d M Y', strtotime($tour['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_tour.php?id=<?= $tour['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_tour.php?id=<?= $tour['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this tour?');">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No tours found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
