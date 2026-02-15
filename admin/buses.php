<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Fetch all buses
$query = "SELECT * FROM buses ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->execute();
$buses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Buses | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Manage Buses</h1>
                <p class="page-subtitle">Add, edit, and manage bus routes and schedules</p>
            </div>

            <div class="form-container">
                <a href="add_bus.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Bus
                </a>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Bus Name</th>
                            <th>Bus Number</th>
                            <th>Route</th>
                            <th>Type</th>
                            <th>Available Seats</th>
                            <th>Fare</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($buses) > 0): ?>
                            <?php foreach($buses as $bus): ?>
                                <tr>
                                    <td><?= htmlspecialchars($bus['id']); ?></td>
                                    <td><?= htmlspecialchars($bus['bus_name']); ?></td>
                                    <td><?= htmlspecialchars($bus['bus_number']); ?></td>
                                    <td><?= htmlspecialchars($bus['from_location'] . ' → ' . $bus['to_location']); ?></td>
                                    <td><?= htmlspecialchars($bus['bus_type']); ?></td>
                                    <td><?= htmlspecialchars($bus['available_seats'] . '/' . $bus['total_seats']); ?></td>
                                    <td>₹<?= htmlspecialchars($bus['fare']); ?></td>
                                    <td>
                                        <?php if($bus['status'] == 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary"><?= ucfirst($bus['status']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_bus.php?id=<?= $bus['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="delete_bus.php?id=<?= $bus['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this bus?');">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">No buses found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
