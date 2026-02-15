<?php
session_start();
require_once 'config/database.php';

// Check if 'id' is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$tour_id = $_GET['id'];

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Fetch tour details by ID
$query = "SELECT * FROM tours WHERE id = :id";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id', $tour_id);
$stmt->execute();

$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    echo "<h2>Tour not found!</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($tour['title']); ?> - Tour Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f9f9f9;
        }
        .tour-container {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            margin-top: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .tour-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }
        .price {
            font-size: 1.8rem;
            font-weight: bold;
            color: #007bff;
        }
        .btn-book {
            background-color: #28a745;
            color: white;
            font-weight: 500;
        }
        .btn-book:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="tour-container">
        <div class="row">
            <div class="col-md-6">
                <img src="uploads/<?= htmlspecialchars($tour['image']); ?>" alt="<?= htmlspecialchars($tour['name']); ?>" class="tour-image">
            </div>
            <div class="col-md-6">
            <h2><?= htmlspecialchars($tour['name']); ?></h2>
                <p><?= nl2br(htmlspecialchars($tour['description'])); ?></p>

                <ul class="list-group mb-3">
                    <li class="list-group-item"><strong>Duration:</strong> <?= htmlspecialchars($tour['duration']); ?></li>
                    <li class="list-group-item"><strong>Stops:</strong> <?= htmlspecialchars($tour['stops']); ?></li>
                    <li class="list-group-item"><strong>Night Rest:</strong> <?= htmlspecialchars($tour['night_rest']); ?></li>
                    <li class="list-group-item"><strong>Meals:</strong> <?= htmlspecialchars($tour['meals']); ?></li>
                </ul>

                <div class="price mb-3">₹<?= number_format($tour['price'], 2); ?></div>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="book-tour.php?id=<?= $tour['id']; ?>" class="btn btn-book btn-lg">Book Now</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-book btn-lg">Login to Book</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


</body>
</html>
