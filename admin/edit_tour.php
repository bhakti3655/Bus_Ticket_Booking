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

$tour = null;
$message = '';
$error = '';

// Validate ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['tour_message'] = 'Invalid tour ID.';
    header('Location: tours.php');
    exit();
}

// Fetch existing tour
$stmt = $conn->prepare("SELECT * FROM tours WHERE id = ?");
$stmt->execute([$id]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    $_SESSION['tour_message'] = 'Tour not found.';
    header('Location: tours.php');
    exit();
}

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $duration = trim($_POST['duration'] ?? '');
    $stops = trim($_POST['stops'] ?? '');
    $night_rest = trim($_POST['night_rest'] ?? '');
    $lunch_details = trim($_POST['lunch_details'] ?? '');
    $status = $_POST['status'] ?? 'active';

    if ($name === '' || $price <= 0 || $duration === '') {
        $error = 'Please fill in all required fields (Name, Price, Duration).';
    } else {
        $newImagePath = $tour['image'];
        $replacingImage = false;

        // Handle image upload if provided
        if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/images/';
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if(in_array($file_extension, $allowed_extensions)) {
                $image_name = uniqid() . '.' . $file_extension;
                $upload_path = $uploadDir . $image_name;
                
                if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $newImagePath = $image_name;
                    $replacingImage = true;
                } else {
                    $error = 'Failed to upload image.';
                }
            } else {
                $error = 'Invalid file format. Please upload JPG, PNG, GIF, or WebP images only.';
            }
        }

        if ($error === '') {
            // Update tour in database
            $update_stmt = $conn->prepare(
                "UPDATE tours SET name = ?, description = ?, price = ?, duration = ?, stops = ?, night_rest = ?, lunch_details = ?, image = ?, status = ? WHERE id = ?"
            );
            
            if($update_stmt->execute([$name, $description, $price, $duration, $stops, $night_rest, $lunch_details, $newImagePath, $status, $id])) {
                // Delete old image file if replaced
                if ($replacingImage && !empty($tour['image'])) {
                    $old_image_path = '../assets/images/' . $tour['image'];
                    if (file_exists($old_image_path)) {
                        @unlink($old_image_path);
                    }
                }
                $_SESSION['tour_message'] = 'Tour updated successfully!';
                header('Location: tours.php');
                exit();
            } else {
                $error = 'Error updating tour. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Tour | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .image-preview-container {
            margin-top: 10px;
            text-align: center;
        }
        .image-preview {
            max-width: 300px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #ddd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .current-image {
            max-width: 300px;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #ddd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Edit Tour</h1>
                <p class="page-subtitle">Update tour package details and information</p>
            </div>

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
                            <input type="text" id="name" name="name" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['name'] ?? $tour['name']); ?>" 
                                   placeholder="Enter tour name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="price" class="form-label">Price (₹) *</label>
                            <input type="number" id="price" name="price" class="form-control" 
                                   step="0.01" min="0" 
                                   value="<?= htmlspecialchars($_POST['price'] ?? $tour['price']); ?>" 
                                   required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="duration" class="form-label">Duration *</label>
                            <input type="text" id="duration" name="duration" class="form-control" 
                                   placeholder="e.g., 2 Days 1 Night" 
                                   value="<?= htmlspecialchars($_POST['duration'] ?? $tour['duration']); ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" <?= (($_POST['status'] ?? $tour['status']) == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?= (($_POST['status'] ?? $tour['status']) == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="4" 
                                  placeholder="Describe the tour package..."><?= htmlspecialchars($_POST['description'] ?? $tour['description']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="stops" class="form-label">Tour Stops</label>
                        <input type="text" id="stops" name="stops" class="form-control" 
                               placeholder="e.g., Ahmedabad - Surat - Saputara" 
                               value="<?= htmlspecialchars($_POST['stops'] ?? $tour['stops']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="night_rest" class="form-label">Night Rest Details</label>
                        <textarea id="night_rest" name="night_rest" class="form-control" rows="3" 
                                  placeholder="Describe accommodation details..."><?= htmlspecialchars($_POST['night_rest'] ?? $tour['night_rest']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="lunch_details" class="form-label">Lunch Details</label>
                        <textarea id="lunch_details" name="lunch_details" class="form-control" rows="3" 
                                  placeholder="Describe meal arrangements..."><?= htmlspecialchars($_POST['lunch_details'] ?? $tour['lunch_details']); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Current Image</label>
                            <div class="image-preview-container">
                                <?php if(!empty($tour['image'])): ?>
                                    <img src="../assets/images/<?= htmlspecialchars($tour['image']); ?>" 
                                         alt="<?= htmlspecialchars($tour['name']); ?>" 
                                         class="current-image">
                                <?php else: ?>
                                    <p style="color: #666; font-style: italic;">No image uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="image" class="form-label">Replace Image</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                            <small class="form-text">Supported formats: JPG, PNG, GIF, WebP (Max size: 5MB)</small>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Tour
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
                alert('Please fill in all required fields (Name, Price, Duration).');
                return false;
            }
            
            if(parseFloat(price) <= 0) {
                e.preventDefault();
                alert('Price must be greater than 0.');
                return false;
            }

            // Check file size if image is selected
            const image = document.getElementById('image').files[0];
            if(image && image.size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert('Image size must be less than 5MB.');
                return false;
            }
        });

        // Image preview functionality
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
                    const previewContainer = document.createElement('div');
                    previewContainer.id = 'image-preview';
                    previewContainer.className = 'image-preview-container';
                    previewContainer.innerHTML = `
                        <img src="${e.target.result}" alt="Preview" class="image-preview">
                        <p style="margin-top: 8px; color: #666; font-size: 14px;">New Image Preview</p>
                    `;
                    
                    // Insert after the file input
                    const imageInput = document.getElementById('image');
                    imageInput.parentNode.insertBefore(previewContainer, imageInput.nextSibling);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
