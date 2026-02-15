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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
	$_SESSION['gallery_message'] = 'Invalid request.';
	header('Location: gallery.php');
	exit();
}

// Fetch the item to get image path
$stmt = $conn->prepare('SELECT image_path, title FROM gallery WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
	$_SESSION['gallery_message'] = 'Gallery item not found.';
	header('Location: gallery.php');
	exit();
}

// Delete record
$del = $conn->prepare('DELETE FROM gallery WHERE id = ?');
if ($del->execute([$id])) {
	// Delete image file from filesystem
	if (!empty($item['image_path'])) {
		$fs = '../' . ltrim($item['image_path'], '/');
		if (is_file($fs)) {
			@unlink($fs);
		}
	}
	$_SESSION['gallery_message'] = "'" . $item['title'] . "' deleted successfully.";
} else {
	$_SESSION['gallery_message'] = 'Failed to delete gallery item.';
}

header('Location: gallery.php');
exit();
