<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])) {
	header("Location: index.php");
	exit();
}

$database = new Database();
$conn = $database->getConnection();

$item = null;
$message = '';
$error = '';

// Validate ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	$_SESSION['gallery_message'] = 'Invalid gallery item.';
	header('Location: gallery.php');
	exit();
}

// Fetch existing item
$stmt = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
	$_SESSION['gallery_message'] = 'Gallery item not found.';
	header('Location: gallery.php');
	exit();
}

// Existing categories for suggestions
$categories_stmt = $conn->prepare("SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL ORDER BY category");
$categories_stmt->execute();
$existing_categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = trim($_POST['title'] ?? '');
	$description = trim($_POST['description'] ?? '');
	$category = trim($_POST['category'] ?? '');
	$status = $_POST['status'] ?? 'active';

	if ($title === '') {
		$error = 'Title is required.';
	} else {
		$newImagePath = $item['image_path'];
		$replacingImage = false;

		if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
			$uploadDirFilesystem = '../assets/images/';
			$publicPathPrefix = 'assets/images/';

			$extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
			$allowed = ['jpg','jpeg','png','gif','webp'];
			if(in_array($extension, $allowed, true)) {
				$newName = uniqid('gal_', true) . '.' . $extension;
				$destFs = $uploadDirFilesystem . $newName;
				if (move_uploaded_file($_FILES['image']['tmp_name'], $destFs)) {
					$newImagePath = $publicPathPrefix . $newName;
					$replacingImage = true;
				} else {
					$error = 'Failed to upload image.';
				}
			} else {
				$error = 'Invalid image format. Allowed: JPG, PNG, GIF, WebP.';
			}
		}

		if ($error === '') {
			$update = $conn->prepare(
				"UPDATE gallery SET title = ?, description = ?, image_path = ?, category = ?, status = ? WHERE id = ?"
			);
			$ok = $update->execute([$title, $description, $newImagePath, $category, $status, $id]);

			if ($ok) {
				// Delete old image file if replaced
				if ($replacingImage && !empty($item['image_path'])) {
					$oldFs = '../' . ltrim($item['image_path'], '/');
					if (is_file($oldFs)) {
						@unlink($oldFs);
					}
				}
				$_SESSION['gallery_message'] = 'Gallery item updated successfully.';
				header('Location: gallery.php');
				exit();
			} else {
				$error = 'Failed to update gallery item.';
			}
		}
	}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Edit Gallery Item | Admin Panel</title>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
	<link rel="stylesheet" href="assets/css/admin.css">
	<style>
		.image-preview { max-width: 300px; max-height: 200px; border-radius: 8px; border: 2px solid #ddd; }
		.category-suggestions { margin-top: 5px; font-size: 12px; color: #666; }
		.category-suggestions span { display:inline-block; background:#f8f9fa; padding:2px 6px; margin:2px; border-radius:3px; cursor:pointer; border:1px solid #dee2e6; }
		.category-suggestions span:hover { background:#e9ecef; }
	</style>
</head>
<body>
	<?php include 'includes/navbar.php'; ?>

	<div class="main-content">
		<div class="container">
			<div class="page-header">
				<h1 class="page-title">Edit Gallery Item</h1>
				<p class="page-subtitle">Update details or replace the image</p>
			</div>

			<?php if($error): ?>
				<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error); ?></div>
			<?php endif; ?>

			<div class="form-container">
				<form method="POST" enctype="multipart/form-data" class="form">
					<div class="form-row">
						<div class="form-group">
							<label for="title" class="form-label">Title *</label>
							<input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($_POST['title'] ?? $item['title']); ?>" required>
						</div>
						<div class="form-group">
							<label for="category" class="form-label">Category</label>
							<input type="text" id="category" name="category" class="form-control" value="<?= htmlspecialchars($_POST['category'] ?? ($item['category'] ?? '')); ?>" placeholder="e.g., Hill Station, Temple, Wildlife">
							<?php if(count($existing_categories) > 0): ?>
								<div class="category-suggestions">
									<small>Existing categories:
										<?php foreach($existing_categories as $cat): ?>
											<span onclick="document.getElementById('category').value='<?= htmlspecialchars($cat); ?>'"><?= htmlspecialchars($cat); ?></span>
										<?php endforeach; ?>
									</small>
								</div>
							<?php endif; ?>
						</div>
					</div>

					<div class="form-group">
						<label for="description" class="form-label">Description</label>
						<textarea id="description" name="description" class="form-control" rows="4" placeholder="Describe this gallery item..."><?= htmlspecialchars($_POST['description'] ?? ($item['description'] ?? '')); ?></textarea>
					</div>

					<div class="form-row">
						<div class="form-group">
							<label class="form-label">Current Image</label>
							<div>
								<img src="../<?= htmlspecialchars($item['image_path']); ?>" alt="<?= htmlspecialchars($item['title']); ?>" class="image-preview">
							</div>
						</div>
						<div class="form-group">
							<label for="image" class="form-label">Replace Image</label>
							<input type="file" id="image" name="image" class="form-control" accept="image/*">
							<small class="form-text">Supported formats: JPG, PNG, GIF, WebP (Max size: 5MB)</small>
						</div>
					</div>

					<div class="form-group">
						<label for="status" class="form-label">Status</label>
						<select id="status" name="status" class="form-control">
							<option value="active" <?= (($item['status'] ?? 'active') === 'active' ? 'selected' : ''); ?>>Active</option>
							<option value="inactive" <?= (($item['status'] ?? '') === 'inactive' ? 'selected' : ''); ?>>Inactive</option>
						</select>
					</div>

					<div class="form-actions">
						<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
						<a href="gallery.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Cancel</a>
					</div>
				</form>
			</div>
		</div>
	</div>

	<script>
	// Basic client validation
	document.querySelector('.form').addEventListener('submit', function(e) {
		const title = document.getElementById('title').value.trim();
		if (!title) {
			e.preventDefault();
			alert('Please enter a title.');
			return false;
		}
		const image = document.getElementById('image').files[0];
		if (image && image.size > 5 * 1024 * 1024) {
			e.preventDefault();
			alert('Image size must be less than 5MB.');
			return false;
		}
	});
	</script>
</body>
</html>
