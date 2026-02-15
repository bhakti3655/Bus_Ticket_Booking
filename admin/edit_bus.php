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

// Validate ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    $_SESSION['bus_message'] = 'Invalid bus ID.';
    header('Location: buses.php');
    exit();
}

// Fetch existing bus
$stmt = $conn->prepare("SELECT * FROM buses WHERE id = ?");
$stmt->execute([$id]);
$bus = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bus) {
    $_SESSION['bus_message'] = 'Bus not found.';
    header('Location: buses.php');
    exit();
}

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

    // Validation
    if(empty($bus_name) || empty($bus_number) || empty($from_location) || empty($to_location) || $total_seats <= 0 || $fare <= 0) {
        $error = 'Please fill in all required fields with valid values.';
    } elseif($available_seats > $total_seats) {
        $error = 'Available seats cannot be more than total seats.';
    } else {
        // Ensure bus number uniqueness excluding current bus
        $check_stmt = $conn->prepare("SELECT id FROM buses WHERE bus_number = ? AND id != ?");
        $check_stmt->execute([$bus_number, $id]);
        if($check_stmt->fetch()) {
            $error = 'Bus number already exists. Please use a different bus number.';
        }
    }

    // Handle image upload (optional)
    $new_bus_image = $bus['bus_image'];
    $replacing_image = false;
    if(!$error && isset($_FILES['bus_image']) && $_FILES['bus_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/';
        $file_extension = strtolower(pathinfo($_FILES['bus_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if(in_array($file_extension, $allowed_extensions)) {
            $image_name = uniqid('bus_', true) . '.' . $file_extension;
            $upload_path = $upload_dir . $image_name;
            if(move_uploaded_file($_FILES['bus_image']['tmp_name'], $upload_path)) {
                $new_bus_image = $image_name;
                $replacing_image = true;
            } else {
                $error = 'Failed to upload image.';
            }
        } else {
            $error = 'Invalid file format. Please upload JPG, PNG, GIF, or WebP images only.';
        }
    }

    if(!$error) {
        $upd = $conn->prepare("UPDATE buses SET bus_name=?, bus_number=?, total_seats=?, available_seats=?, from_location=?, to_location=?, departure_time=?, arrival_time=?, departure_date=?, fare=?, bus_type=?, amenities=?, bus_image=?, status=? WHERE id=?");
        $ok = $upd->execute([$bus_name, $bus_number, $total_seats, $available_seats, $from_location, $to_location, $departure_time, $arrival_time, $departure_date, $fare, $bus_type, $amenities, $new_bus_image, $status, $id]);
        if($ok) {
            // Remove old image if replaced
            if($replacing_image && !empty($bus['bus_image'])) {
                $old_path = '../assets/images/' . $bus['bus_image'];
                if (is_file($old_path)) {
                    @unlink($old_path);
                }
            }
            $_SESSION['bus_message'] = 'Bus updated successfully!';
            header('Location: buses.php');
            exit();
        } else {
            $error = 'Error updating bus. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Bus | Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .image-preview-container { margin-top: 10px; text-align: center; }
        .image-preview { max-width: 300px; max-height: 200px; border-radius: 8px; border: 2px solid #ddd; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .form-help { font-size: 12px; color: #666; margin-top: 5px; }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Edit Bus</h1>
                <p class="page-subtitle">Update bus route and schedule details</p>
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
                            <label for="bus_name" class="form-label">Bus Name *</label>
                            <input type="text" id="bus_name" name="bus_name" class="form-control" value="<?= htmlspecialchars($_POST['bus_name'] ?? $bus['bus_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="bus_number" class="form-label">Bus Number *</label>
                            <input type="text" id="bus_number" name="bus_number" class="form-control" value="<?= htmlspecialchars($_POST['bus_number'] ?? $bus['bus_number']); ?>" required>
                            <div class="form-help">Unique bus registration number</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="from_location" class="form-label">From Location *</label>
                            <input type="text" id="from_location" name="from_location" class="form-control" value="<?= htmlspecialchars($_POST['from_location'] ?? $bus['from_location']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="to_location" class="form-label">To Location *</label>
                            <input type="text" id="to_location" name="to_location" class="form-control" value="<?= htmlspecialchars($_POST['to_location'] ?? $bus['to_location']); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="total_seats" class="form-label">Total Seats *</label>
                            <input type="number" id="total_seats" name="total_seats" class="form-control" min="1" max="100" value="<?= htmlspecialchars($_POST['total_seats'] ?? $bus['total_seats']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="available_seats" class="form-label">Available Seats *</label>
                            <input type="number" id="available_seats" name="available_seats" class="form-control" min="0" value="<?= htmlspecialchars($_POST['available_seats'] ?? $bus['available_seats']); ?>" required>
                            <div class="form-help">Cannot exceed total seats</div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="departure_time" class="form-label">Departure Time *</label>
                            <input type="time" id="departure_time" name="departure_time" class="form-control" value="<?= htmlspecialchars($_POST['departure_time'] ?? $bus['departure_time']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="arrival_time" class="form-label">Arrival Time *</label>
                            <input type="time" id="arrival_time" name="arrival_time" class="form-control" value="<?= htmlspecialchars($_POST['arrival_time'] ?? $bus['arrival_time']); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="departure_date" class="form-label">Departure Date *</label>
                            <input type="date" id="departure_date" name="departure_date" class="form-control" value="<?= htmlspecialchars($_POST['departure_date'] ?? $bus['departure_date']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="fare" class="form-label">Fare (₹) *</label>
                            <input type="number" id="fare" name="fare" class="form-control" step="0.01" min="0" value="<?= htmlspecialchars($_POST['fare'] ?? $bus['fare']); ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bus_type" class="form-label">Bus Type *</label>
                            <select id="bus_type" name="bus_type" class="form-control" required>
                                <option value="AC" <?= (($_POST['bus_type'] ?? $bus['bus_type']) == 'AC') ? 'selected' : ''; ?>>AC</option>
                                <option value="Non-AC" <?= (($_POST['bus_type'] ?? $bus['bus_type']) == 'Non-AC') ? 'selected' : ''; ?>>Non-AC</option>
                                <option value="Sleeper" <?= (($_POST['bus_type'] ?? $bus['bus_type']) == 'Sleeper') ? 'selected' : ''; ?>>Sleeper</option>
                                <option value="Semi-Sleeper" <?= (($_POST['bus_type'] ?? $bus['bus_type']) == 'Semi-Sleeper') ? 'selected' : ''; ?>>Semi-Sleeper</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" <?= (($_POST['status'] ?? $bus['status']) == 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="cancelled" <?= (($_POST['status'] ?? $bus['status']) == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="completed" <?= (($_POST['status'] ?? $bus['status']) == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="amenities" class="form-label">Amenities</label>
                        <textarea id="amenities" name="amenities" class="form-control" rows="3"><?= htmlspecialchars($_POST['amenities'] ?? $bus['amenities']); ?></textarea>
                        <div class="form-help">List all available amenities separated by commas</div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Current Image</label>
                            <div class="image-preview-container">
                                <?php if(!empty($bus['bus_image'])): ?>
                                    <img src="../assets/images/<?= htmlspecialchars($bus['bus_image']); ?>" alt="<?= htmlspecialchars($bus['bus_name']); ?>" class="image-preview">
                                <?php else: ?>
                                    <p style="color:#666;">No image uploaded.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="bus_image" class="form-label">Replace Image</label>
                            <input type="file" id="bus_image" name="bus_image" class="form-control" accept="image/*">
                            <div class="form-help">Supported formats: JPG, PNG, GIF, WebP (Max size: 5MB)</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Bus</button>
                        <a href="buses.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Buses</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('departure_date').min = new Date().toISOString().split('T')[0];

        document.querySelector('.form').addEventListener('submit', function(e) {
            const totalSeats = parseInt(document.getElementById('total_seats').value || '0', 10);
            const availableSeats = parseInt(document.getElementById('available_seats').value || '0', 10);
            if (availableSeats > totalSeats) {
                e.preventDefault();
                alert('Available seats cannot be more than total seats.');
                return false;
            }
            const image = document.getElementById('bus_image').files[0];
            if (image && image.size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert('Image size must be less than 5MB.');
                return false;
            }
        });
    </script>
</body>
</html>
