<?php
header('Content-Type: application/json');
session_start();
require_once '../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['tour_id']) || empty($input['tour_id'])) {
    echo json_encode(['success' => false, 'message' => 'Tour ID is required']);
    exit();
}

$tour_id = intval($input['tour_id']);
$user_id = $_SESSION['user_id'];

try {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Create wishlist table if it doesn't exist
    $createTableQuery = "CREATE TABLE IF NOT EXISTS wishlist (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        tour_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
        UNIQUE KEY unique_wishlist (user_id, tour_id)
    )";
    $conn->exec($createTableQuery);
    
    // Check if tour is already in wishlist
    $checkQuery = "SELECT id FROM wishlist WHERE user_id = :user_id AND tour_id = :tour_id";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':user_id', $user_id);
    $checkStmt->bindParam(':tour_id', $tour_id);
    $checkStmt->execute();
    
    if ($checkStmt->rowCount() > 0) {
        // Remove from wishlist if already exists
        $deleteQuery = "DELETE FROM wishlist WHERE user_id = :user_id AND tour_id = :tour_id";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->bindParam(':user_id', $user_id);
        $deleteStmt->bindParam(':tour_id', $tour_id);
        $deleteStmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Tour removed from wishlist', 'action' => 'removed']);
    } else {
        // Add to wishlist
        $insertQuery = "INSERT INTO wishlist (user_id, tour_id) VALUES (:user_id, :tour_id)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':user_id', $user_id);
        $insertStmt->bindParam(':tour_id', $tour_id);
        $insertStmt->execute();
        
        echo json_encode(['success' => true, 'message' => 'Tour added to wishlist', 'action' => 'added']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>