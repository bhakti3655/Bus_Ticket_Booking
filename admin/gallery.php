<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Fetch all gallery items (Tours/Destinations)
try {
    // The query is structured to fetch all relevant columns from the gallery table
    $query = "SELECT * FROM gallery ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Basic error handling in case of database connection or query failure
    $error_message = "Database Error: " . $e->getMessage();
    $gallery_items = []; // Ensure $gallery_items is an array even on error
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Gallery | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        /* Custom styles for the gallery list table */
        .gallery-preview {
            max-width: 100px;
            height: auto;
            border-radius: 4px;
        }
        .text-truncate {
            max-width: 250px; /* Constrain description width */
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Manage Gallery / Tours</h1>
                <p class="page-subtitle">Add, edit, and manage images and descriptions for tours and destinations.</p>
            </div>

            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
            
            <?php 
            // Display success/error message after an action (e.g., deletion)
            if (isset($_SESSION['gallery_message'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['gallery_message']); ?></div>
                <?php unset($_SESSION['gallery_message']); ?>
            <?php endif; ?>

            <div class="form-container">
                <a href="add_gallery.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Item
                </a>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Image</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($gallery_items) > 0): ?>
                            <?php foreach ($gallery_items as $item): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['id']); ?></td>
                                    <td><?= htmlspecialchars($item['title']); ?></td>
                                    <td><?= htmlspecialchars($item['category']); ?></td>
                                    <td>
                                        <img src="<?= htmlspecialchars($item['image_path']); ?>" 
                                             alt="<?= htmlspecialchars($item['title']); ?>" 
                                             class="gallery-preview">
                                    </td>
                                    <td class="text-truncate" title="<?= htmlspecialchars($item['description']); ?>">
                                        <?= htmlspecialchars($item['description']); ?>
                                    </td>
                                    <td>
                                        <?php if ($item['status'] == 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= ucfirst($item['status']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('Y-m-d', strtotime($item['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_gallery.php?id=<?= $item['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_gallery.php?id=<?= $item['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Are you sure you want to delete \'<?= htmlspecialchars($item['title']); ?>\'? This action is permanent.');">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No gallery items found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>