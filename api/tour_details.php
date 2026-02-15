 <?php
header('Content-Type: application/json');
require_once '../config/database.php';


$database = new Database();
$conn = $database->getConnection();


$tour_id = $_GET['id'] ?? '';

if (empty($tour_id)) {
    echo json_encode(['error' => 'Tour ID is required']);
    exit();
}

$query = "SELECT * FROM tours WHERE id = ? AND status = 'active'";
$stmt = $conn->prepare($query);
$stmt->execute([$tour_id]);
$tour = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tour) {
    echo json_encode(['error' => 'Tour not found']);
    exit();
}
if (!empty($tour['assets/images/imagesss.jpg'])) {
    $tour['image_url'] = 'https://yourwebsite.com' . $tour['assets/images/imagesss.jpg'];
     //Replace with your actual domain name
}
 echo json_encode($tour);
?>  



