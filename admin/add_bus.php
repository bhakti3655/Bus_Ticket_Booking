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
    $bus_name = trim($_POST['bus_name']);
    $bus_number = trim($_POST['bus_number']);
    $total_seats = intval($_POST['total_seats']);
    $available_seats = intval($_POST['available_seats']);
    $from_location = trim($_POST['from_location']);
    $to_location = trim($_POST['to_location']);
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $departure_date = $_POST['departure_date'];
    $fare = floatval($_POST['fare']);
    $bus_type = $_POST['bus_type'];
    $amenities = trim($_POST['amenities']);
    $status = $_POST['status'];
    
    // Handle image upload
    $bus_image = '';
    if(isset($_FILES['bus_image']) && $_FILES['bus_image']['error'] == 0) {
        $upload_dir = '../assets/images/';
        $file_extension = strtolower(pathinfo($_FILES['bus_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(in_array($file_extension, $allowed_extensions)) {
            $image_name = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $image_name;
            
            if(move_uploaded_file($_FILES['bus_image']['tmp_name'], $upload_path)) {
                $bus_image = $image_name;
            }
        } else {
            $error = 'Invalid file format. Please upload JPG, PNG, GIF, or WebP images only.';
        }
    }
    
    // Validation
    if(empty($bus_name) || empty($bus_number) || empty($from_location) || empty($to_location) || $total_seats <= 0 || $fare <= 0) {
        $error = 'Please fill in all required fields with valid values.';
    } elseif($available_seats > $total_seats) {
        $error = 'Available seats cannot be more than total seats.';
    } else {
        // Check if bus number already exists
        $check_stmt = $conn->prepare("SELECT id FROM buses WHERE bus_number = ?");
        $check_stmt->execute([$bus_number]);
        if($check_stmt->fetch()) {
            $error = 'Bus number already exists. Please use a different bus number.';
        } else {
            // Insert bus into database
            $query = "INSERT INTO buses (bus_name, bus_number, total_seats, available_seats, from_location, to_location, departure_time, arrival_time, departure_date, fare, bus_type, amenities, bus_image, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            
            if($stmt->execute([$bus_name, $bus_number, $total_seats, $available_seats, $from_location, $to_location, $departure_time, $arrival_time, $departure_date, $fare, $bus_type, $amenities, $bus_image, $status])) {
                $message = 'Bus added successfully!';
                // Clear form data
                $_POST = array();
            } else {
                $error = 'Error adding bus. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Bus | Admin Panel</title>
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
        .form-help {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .route-display {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            color: #495057;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Add New Bus</h1>
                <p class="page-subtitle">Create a new bus route and schedule for your customers</p>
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
                            <label for="bus_name" class="form-label">Bus Name *</label>
                            <input type="text" id="bus_name" name="bus_name" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['bus_name'] ?? ''); ?>" 
                                   placeholder="e.g., Luxury AC Bus" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="bus_number" class="form-label">Bus Number *</label>
                            <input type="text" id="bus_number" name="bus_number" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['bus_number'] ?? ''); ?>" 
                                   placeholder="e.g., GJ01AB1234" required>
                            <div class="form-help">Unique bus registration number</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="from_location" class="form-label">From Location *</label>
                            <input type="text" id="from_location" name="from_location" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['from_location'] ?? ''); ?>" 
                                   placeholder="e.g., Ahmedabad" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="to_location" class="form-label">To Location *</label>
                            <input type="text" id="to_location" name="to_location" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['to_location'] ?? ''); ?>" 
                                   placeholder="e.g., Mumbai" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="total_seats" class="form-label">Total Seats *</label>
                            <input type="number" id="total_seats" name="total_seats" class="form-control" 
                                   min="1" max="100" value="<?= htmlspecialchars($_POST['total_seats'] ?? ''); ?>" 
                                   required onchange="updateAvailableSeats()">
                        </div>
                        
                        <div class="form-group">
                            <label for="available_seats" class="form-label">Available Seats *</label>
                            <input type="number" id="available_seats" name="available_seats" class="form-control" 
                                   min="0" value="<?= htmlspecialchars($_POST['available_seats'] ?? ''); ?>" 
                                   required>
                            <div class="form-help">Cannot exceed total seats</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="departure_time" class="form-label">Departure Time *</label>
                            <input type="time" id="departure_time" name="departure_time" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['departure_time'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="arrival_time" class="form-label">Arrival Time *</label>
                            <input type="time" id="arrival_time" name="arrival_time" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['arrival_time'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="departure_date" class="form-label">Departure Date *</label>
                            <input type="date" id="departure_date" name="departure_date" class="form-control" 
                                   value="<?= htmlspecialchars($_POST['departure_date'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="fare" class="form-label">Fare (₹) *</label>
                            <input type="number" id="fare" name="fare" class="form-control" 
                                   step="0.01" min="0" value="<?= htmlspecialchars($_POST['fare'] ?? ''); ?>" 
                                   placeholder="0.00" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bus_type" class="form-label">Bus Type *</label>
                            <select id="bus_type" name="bus_type" class="form-control" required>
                                <option value="">Select Bus Type</option>
                                <option value="AC" <?= (isset($_POST['bus_type']) && $_POST['bus_type'] == 'AC') ? 'selected' : ''; ?>>AC</option>
                                <option value="Non-AC" <?= (isset($_POST['bus_type']) && $_POST['bus_type'] == 'Non-AC') ? 'selected' : ''; ?>>Non-AC</option>
                                <option value="Sleeper" <?= (isset($_POST['bus_type']) && $_POST['bus_type'] == 'Sleeper') ? 'selected' : ''; ?>>Sleeper</option>
                                <option value="Semi-Sleeper" <?= (isset($_POST['bus_type']) && $_POST['bus_type'] == 'Semi-Sleeper') ? 'selected' : ''; ?>>Semi-Sleeper</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" <?= (isset($_POST['status']) && $_POST['status'] == 'active') ? 'selected' : 'selected'; ?>>Active</option>
                                <option value="cancelled" <?= (isset($_POST['status']) && $_POST['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="completed" <?= (isset($_POST['status']) && $_POST['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="amenities" class="form-label">Amenities</label>
                        <textarea id="amenities" name="amenities" class="form-control" rows="3" 
                                  placeholder="e.g., AC, WiFi, Charging Points, Water Bottle, Blanket"><?= htmlspecialchars($_POST['amenities'] ?? ''); ?></textarea>
                        <div class="form-help">List all available amenities separated by commas</div>
                    </div>

                    <div class="form-group">
                        <label for="bus_image" class="form-label">Bus Image</label>
                        <input type="file" id="bus_image" name="bus_image" class="form-control" accept="image/*">
                        <div class="form-help">Supported formats: JPG, PNG, GIF, WebP (Max size: 5MB)</div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Add Bus
                        </button>
                        <a href="buses.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Buses
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Form validation
        document.querySelector('.form').addEventListener('submit', function(e) {
            const busName = document.getElementById('bus_name').value.trim();
            const busNumber = document.getElementById('bus_number').value.trim();
            const fromLocation = document.getElementById('from_location').value.trim();
            const toLocation = document.getElementById('to_location').value.trim();
            const totalSeats = parseInt(document.getElementById('total_seats').value);
            const availableSeats = parseInt(document.getElementById('available_seats').value);
            const fare = parseFloat(document.getElementById('fare').value);
            const busType = document.getElementById('bus_type').value;
            
            if(!busName || !busNumber || !fromLocation || !toLocation || !totalSeats || !availableSeats || !fare || !busType) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            if(availableSeats > totalSeats) {
                e.preventDefault();
                alert('Available seats cannot be more than total seats.');
                return false;
            }
            
            if(fare <= 0) {
                e.preventDefault();
                alert('Fare must be greater than 0.');
                return false;
            }

            // Check file size if image is selected
            const image = document.getElementById('bus_image').files[0];
            if(image && image.size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert('Image size must be less than 5MB.');
                return false;
            }
        });

        // Update available seats when total seats change
        function updateAvailableSeats() {
            const totalSeats = document.getElementById('total_seats').value;
            const availableSeats = document.getElementById('available_seats');
            
            if(totalSeats && !availableSeats.value) {
                availableSeats.value = totalSeats;
                availableSeats.max = totalSeats;
            }
        }

        // Image preview functionality
        document.getElementById('bus_image').addEventListener('change', function(e) {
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
                        <p style="margin-top: 8px; color: #666; font-size: 14px;">Bus Image Preview</p>
                    `;
                    
                    // Insert after the file input
                    const imageInput = document.getElementById('bus_image');
                    imageInput.parentNode.insertBefore(previewContainer, imageInput.nextSibling);
                };
                reader.readAsDataURL(file);
            }
        });

        // Set minimum date to today
        document.getElementById('departure_date').min = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>
