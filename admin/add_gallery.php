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
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $status = $_POST['status'];
    
    // Handle image upload
    $image_path = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = '../assets/images/';
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array($file_extension, $allowed_extensions)) {
            $image_name = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $image_name;
            
            if(move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_path = 'assets/images/' . $image_name;
            }
        } else {
            $error = 'Invalid file format. Please upload JPG, PNG, GIF, or WebP images only.';
        }
    } else {
        $error = 'Please select an image to upload.';
    }
    
    // Validation
    if(empty($title) || empty($image_path)) {
        $error = 'Please fill in all required fields and upload an image.';
    } else {
        // Insert gallery item into database
        $query = "INSERT INTO gallery (title, description, image_path, category, status) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        
        if($stmt->execute([$title, $description, $image_path, $category, $status])) {
            $message = 'Gallery item added successfully!';
            // Clear form data
            $_POST = array();
        } else {
            $error = 'Error adding gallery item. Please try again.';
        }
    }
}

// Get existing categories for dropdown
$categories_query = "SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL ORDER BY category";
$categories_stmt = $conn->prepare($categories_query);
$categories_stmt->execute();
$existing_categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Gallery Item | Admin Panel</title>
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
        .category-suggestions {
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        }
        .category-suggestions span {
            display: inline-block;
            background: #f8f9fa;
            padding: 2px 6px;
            margin: 2px;
            border-radius: 3px;
            cursor: pointer;
            border: 1px solid #dee2e6;
        }
        .category-suggestions span:hover {
            background: #e9ecef;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Add New Gallery Item</h1>
                <p class="page-subtitle">Upload and manage images for your gallery and tour destinations</p>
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
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" id="title" name="title" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['title'] ?? ''); ?>" 
                                   placeholder="Enter gallery item title" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" id="category" name="category" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['category'] ?? ''); ?>" 
                                   placeholder="e.g., Hill Station, Temple, Wildlife, Desert" 
                                   list="category-suggestions">
                            <?php if(count($existing_categories) > 0): ?>
                                <div class="category-suggestions">
                                    <small>Existing categories: 
                                        <?php foreach($existing_categories as $cat): ?>
                                            <span onclick="document.getElementById('category').value = '<?= htmlspecialchars($cat); ?>'">
                                                <?= htmlspecialchars($cat); ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="4" 
                                  placeholder="Describe this gallery item..."><?= htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="image" class="form-label">Image *</label>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                            <small class="form-text">Supported formats: JPG, PNG, GIF, WebP (Max size: 5MB)</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" <?= (isset($_POST['status']) && $_POST['status'] == 'active') ? 'selected' : 'selected'; ?>>Active</option>
                                <option value="inactive" <?= (isset($_POST['status']) && $_POST['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Gallery Item
                        </button>
                        <a href="gallery.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Gallery
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.querySelector('.form').addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const image = document.getElementById('image').files[0];
            
            if(!title) {
                e.preventDefault();
                alert('Please enter a title for the gallery item.');
                return false;
            }
            
            if(!image) {
                e.preventDefault();
                alert('Please select an image to upload.');
                return false;
            }
            
            // Check file size (5MB limit)
            if(image.size > 5 * 1024 * 1024) {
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
                        <p style="margin-top: 8px; color: #666; font-size: 14px;">Image Preview</p>
                    `;
                    
                    // Insert after the file input
                    const imageInput = document.getElementById('image');
                    imageInput.parentNode.insertBefore(previewContainer, imageInput.nextSibling);
                };
                reader.readAsDataURL(file);
            }
        });

        // Auto-suggest categories
        const categoryInput = document.getElementById('category');
        const commonCategories = [
            'Hill Station', 'Temple', 'Wildlife', 'Desert', 'Beach', 'Forest',
            'Adventure', 'Heritage', 'Cultural', 'Religious', 'Nature', 'City Tour'
        ];

        categoryInput.addEventListener('input', function() {
            const value = this.value.toLowerCase();
            if(value.length > 0) {
                const matches = commonCategories.filter(cat => 
                    cat.toLowerCase().includes(value)
                );
                
                // Show suggestions (you can enhance this with a dropdown)
                console.log('Suggestions:', matches);
            }
        });
    </script>
</body>
</html>
