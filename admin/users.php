<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php"); // Redirect to admin login page
    exit();
}

// Database connection
$database = new Database();
$conn = $database->getConnection();

// --- Fetch all users ---
try {
    // Select all columns from the 'users' table
    $query = "SELECT id, name, email, mobile, address, created_at, profile_image, google_id FROM users ORDER BY created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $error_message = null; // Clear any previous error message
} catch (PDOException $e) {
    // Handle database connection or query errors
    $error_message = "Database Error: Could not fetch users. " . $e->getMessage();
    $users = []; // Ensure $users is an array even on error
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        /* Custom styles for user table */
        .user-profile-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }
        .table-container .table td, 
        .table-container .table th {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Manage Users</h1>
                <p class="page-subtitle">View and manage all registered users.</p>
            </div>
            
            <?php 
            // Display error message if any
            if ($error_message): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <?php 
            // Display success/error message after an action (e.g., deletion)
            if (isset($_SESSION['user_message'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_SESSION['user_message']); ?></div>
                <?php unset($_SESSION['user_message']); ?>
            <?php endif; ?>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>Joined On</th>
                            <th>Source</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?= htmlspecialchars($user['id']); ?></td>
                                    <td>
                                        <?php 
                                        $profile_src = 'assets/images/default-profile.png'; // Default image path
                                        if (!empty($user['profile_image'])) {
                                            // Assuming profile_image column holds a path or URL
                                            $profile_src = htmlspecialchars($user['profile_image']); 
                                        } 
                                        ?>
                                        <img src="<?= $profile_src; ?>" alt="Profile" class="user-profile-img">
                                    </td>
                                    <td><?= htmlspecialchars($user['name']); ?></td>
                                    <td><?= htmlspecialchars($user['email']); ?></td>
                                    <td><?= htmlspecialchars($user['mobile'] ?? 'N/A'); ?></td>
                                    <td><?= htmlspecialchars($user['address'] ?? 'N/A'); ?></td>
                                    <td><?= date('Y-m-d', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <?php if (!empty($user['google_id'])): ?>
                                            <span class="badge bg-danger">Google</span>
                                        <?php else: ?>
                                            <span class="badge bg-info">Standard</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_user.php?id=<?= $user['id']; ?>" class="btn btn-warning btn-sm" title="Edit User Details">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete_user.php?id=<?= $user['id']; ?>" 
                                           class="btn btn-danger btn-sm" 
                                           onclick="return confirm('Are you sure you want to delete user <?= htmlspecialchars($user['name']); ?>? This cannot be undone.');"
                                           title="Delete User">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">No registered users found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>