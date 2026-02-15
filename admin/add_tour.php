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

$message = '';
$error = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $duration = trim($_POST['duration']);
    $stops = trim($_POST['stops']);
    $night_rest = trim($_POST['night_rest']);
    $lunch_details = trim($_POST['lunch_details']);
    $status = $_POST['status'];
    
    // Handle image upload
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../assets/images/';
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array($file_extension, $allowed_extensions)) {
            $image_name = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $image_name;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $image_name;
            }
        }
    }
    
    // Validation
    if(empty($name) || empty($price) || empty($duration)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Insert tour into database
        $query = "INSERT INTO tours (name, description, price, duration, stops, night_rest, lunch_details, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        
        if($stmt->execute([$name, $description, $price, $duration, $stops, $night_rest, $lunch_details, $image, $status])) {
            $message = 'Tour added successfully!';
            // Clear form data
            $_POST = array();
        } else {
            $error = 'Error adding tour. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Tour | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Add New Tour</h1>
                <p class="page-subtitle">Create a new tour package for your customers</p>
            </div>

            <?php if($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <form method="POST" enctype="multipart/form-data" class="form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">Tour Name *</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="price" class="form-label">Price (₹) *</label>
                            <input type="number" id="price" name="price" class="form-control" step="0.01" min="0" value="<?= htmlspecialchars($_POST['price'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="duration" class="form-label">Duration *</label>
                            <input type="text" id="duration" name="duration" class="form-control" placeholder="e.g., 2 Days 1 Night" value="<?= htmlspecialchars($_POST['duration'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" <?= (isset($_POST['status']) && $_POST['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?= (isset($_POST['status']) && $_POST['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="4" placeholder="Describe the tour package..."><?= htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="stops" class="form-label">Tour Stops</label>
                        <input type="text" id="stops" name="stops" class="form-control" placeholder="e.g., Ahmedabad - Surat - Saputara" value="<?= htmlspecialchars($_POST['stops'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="night_rest" class="form-label">Night Rest Details</label>
                        <textarea id="night_rest" name="night_rest" class="form-control" rows="3" placeholder="Describe accommodation details..."><?= htmlspecialchars($_POST['night_rest'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="lunch_details" class="form-label">Lunch Details</label>
                        <textarea id="lunch_details" name="lunch_details" class="form-control" rows="3" placeholder="Describe meal arrangements..."><?= htmlspecialchars($_POST['lunch_details'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="image" class="form-label">Tour Image</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <small class="form-text">Supported formats: JPG, PNG, GIF, WebP (Max size: 5MB)</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Tour
                        </button>
                        <a href="tours.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Tours
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.querySelector('.form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const price = document.getElementById('price').value;
            const duration = document.getElementById('duration').value.trim();
            
            if(!name || !price || !duration) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            if(parseFloat(price) <= 0) {
                e.preventDefault();
                alert('Price must be greater than 0.');
                return false;
            }
        });

        // Image preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Remove existing preview if any
                    const existingPreview = document.getElementById('image-preview');
                    if(existingPreview) {
                        existingPreview.remove();
                    }
                    
                    // Create new preview
                    const preview = document.createElement('div');
                    preview.id = 'image-preview';
                    preview.innerHTML = `
                        <div style="margin-top: 10px;">
                            <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 5px; border: 1px solid #ddd;">
                        </div>
                    `;
                    document.querySelector('.form-group:last-of-type').appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
