<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

$tour_id = isset($_GET['tour_id']) ? intval($_GET['tour_id']) : null;
$tour = null;

// If tour_id is provided, fetch tour details
if ($tour_id) {
    $query = "SELECT * FROM tours WHERE id = :id AND status = 'active'";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $tour_id);
    $stmt->execute();
    $tour = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch available buses for booking
$busQuery = "SELECT * FROM buses WHERE status = 'active' AND departure_date >= CURDATE() ORDER BY departure_date, departure_time";
$busStmt = $conn->prepare($busQuery);
$busStmt->execute();
$buses = $busStmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_id = $_POST['bus_id'];
    $tour_id = $_POST['tour_id'] ?? null;
    $passenger_name = $_POST['passenger_name'];
    $passenger_mobile = $_POST['passenger_mobile'];
    $passenger_email = $_POST['passenger_email'];
    $total_passengers = intval($_POST['total_passengers']);
    $payment_method = $_POST['payment_method'];
    
    // Generate booking number
    $booking_number = 'BT' . date('Ymd') . rand(1000, 9999);
    
    // Calculate total amount
    $bus_fare_query = "SELECT fare FROM buses WHERE id = :bus_id";
    $bus_fare_stmt = $conn->prepare($bus_fare_query);
    $bus_fare_stmt->bindParam(':bus_id', $bus_id);
    $bus_fare_stmt->execute();
    $bus_fare = $bus_fare_stmt->fetchColumn();
    
    $tour_price = 0;
    if ($tour_id) {
        $tour_price_query = "SELECT price FROM tours WHERE id = :tour_id";
        $tour_price_stmt = $conn->prepare($tour_price_query);
        $tour_price_stmt->bindParam(':tour_id', $tour_id);
        $tour_price_stmt->execute();
        $tour_price = $tour_price_stmt->fetchColumn();
    }
    
    $total_amount = ($bus_fare + $tour_price) * $total_passengers;
    
    try {
        // Insert booking
        $insertQuery = "INSERT INTO bookings (user_id, bus_id, tour_id, booking_number, passenger_name, passenger_mobile, passenger_email, total_passengers, total_amount, payment_method, payment_status, booking_status) 
                       VALUES (:user_id, :bus_id, :tour_id, :booking_number, :passenger_name, :passenger_mobile, :passenger_email, :total_passengers, :total_amount, :payment_method, 'pending', 'confirmed')";
        
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':user_id', $_SESSION['user_id']);
        $insertStmt->bindParam(':bus_id', $bus_id);
        $insertStmt->bindParam(':tour_id', $tour_id);
        $insertStmt->bindParam(':booking_number', $booking_number);
        $insertStmt->bindParam(':passenger_name', $passenger_name);
        $insertStmt->bindParam(':passenger_mobile', $passenger_mobile);
        $insertStmt->bindParam(':passenger_email', $passenger_email);
        $insertStmt->bindParam(':total_passengers', $total_passengers);
        $insertStmt->bindParam(':total_amount', $total_amount);
        $insertStmt->bindParam(':payment_method', $payment_method);
        
        if ($insertStmt->execute()) {
            // Update available seats
            $updateSeats = "UPDATE buses SET available_seats = available_seats - :passengers WHERE id = :bus_id";
            $updateStmt = $conn->prepare($updateSeats);
            $updateStmt->bindParam(':passengers', $total_passengers);
            $updateStmt->bindParam(':bus_id', $bus_id);
            $updateStmt->execute();
            
            // Redirect to success page
            header("Location: booking_success.php?booking_number=" . $booking_number);
            exit();
        }
    } catch (PDOException $e) {
        $error_message = "Booking failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Journey - Bus Ticket Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #6c757d;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
            --info-color: #17a2b8;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .booking-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin: 50px 0;
        }

        .booking-header {
            background: var(--primary-color);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .booking-content {
            padding: 40px;
        }

        .tour-preview {
            background: var(--light-color);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #dee2e6;
        }

        .tour-preview img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        .bus-option {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .bus-option:hover {
            border-color: var(--primary-color);
            background-color: #f8f9ff;
        }

        .bus-option.selected {
            border-color: var(--primary-color);
            background-color: #e3f2fd;
        }

        .bus-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .bus-details h6 {
            margin: 0;
            color: var(--dark-color);
            font-weight: 600;
        }

        .bus-details p {
            margin: 5px 0 0 0;
            color: var(--secondary-color);
            font-size: 0.9rem;
        }

        .bus-fare {
            text-align: right;
        }

        .bus-fare .price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--success-color);
        }

        .bus-fare .per {
            font-size: 0.8rem;
            color: var(--secondary-color);
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .payment-option {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-option:hover {
            border-color: var(--primary-color);
            background-color: #f8f9ff;
        }

        .payment-option.selected {
            border-color: var(--primary-color);
            background-color: #e3f2fd;
        }

        .payment-option i {
            font-size: 1.5rem;
            margin-bottom: 8px;
            display: block;
        }

        .booking-summary {
            background: var(--light-color);
            border-radius: 10px;
            padding: 25px;
            margin-top: 30px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .summary-total {
            border-top: 2px solid #dee2e6;
            padding-top: 15px;
            margin-top: 15px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .btn-book {
            background: linear-gradient(135deg, var(--success-color) 0%, #20c997 100%);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }

        .alert {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 25px;
        }

        @media (max-width: 768px) {
            .booking-content {
                padding: 25px;
            }
            
            .bus-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .bus-fare {
                text-align: left;
            }
            
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="booking-container">
            <div class="booking-header">
                <h2><i class="fas fa-ticket-alt me-2"></i>Book Your Journey</h2>
                <p class="mb-0">Complete your booking in simple steps</p>
            </div>
            
            <div class="booking-content">
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i><?= $error_message; ?>
                    </div>
                <?php endif; ?>

                <!-- Tour Preview (if tour is selected) -->
                <?php if ($tour): ?>
                    <div class="tour-preview">
                        <h5><i class="fas fa-map-marked-alt me-2"></i>Selected Tour Package</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <img src="assets/images/<?= htmlspecialchars($tour['image']); ?>" alt="<?= htmlspecialchars($tour['name']); ?>">
                            </div>
                            <div class="col-md-8">
                                <h6><?= htmlspecialchars($tour['name']); ?></h6>
                                <p><?= htmlspecialchars($tour['description']); ?></p>
                                <div class="row">
                                    <div class="col-6">
                                        <small><i class="fas fa-clock me-1"></i><strong>Duration:</strong> <?= htmlspecialchars($tour['duration']); ?></small>
                                    </div>
                                    <div class="col-6">
                                        <small><i class="fas fa-money-bill-wave me-1"></i><strong>Price:</strong> ₹<?= number_format($tour['price'], 2); ?> per person</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" id="bookingForm">
                    <?php if ($tour_id): ?>
                        <input type="hidden" name="tour_id" value="<?= $tour_id; ?>">
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Passenger Name</label>
                                <input type="text" class="form-control" name="passenger_name" required value="<?= htmlspecialchars($_SESSION['user_name'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"><i class="fas fa-phone me-2"></i>Mobile Number</label>
                                <input type="tel" class="form-control" name="passenger_mobile" required pattern="[0-9]{10}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"><i class="fas fa-envelope me-2"></i>Email Address</label>
                                <input type="email" class="form-control" name="passenger_email" required value="<?= htmlspecialchars($_SESSION['user_email'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"><i class="fas fa-users me-2"></i>Number of Passengers</label>
                                <select class="form-select" name="total_passengers" required id="totalPassengers">
                                    <option value="">Select passengers</option>
                                    <option value="1">1 Passenger</option>
                                    <option value="2">2 Passengers</option>
                                    <option value="3">3 Passengers</option>
                                    <option value="4">4 Passengers</option>
                                    <option value="5">5 Passengers</option>
                                    <option value="6">6+ Passengers</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Bus Selection -->
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-bus me-2"></i>Select Bus</label>
                        <div id="busOptions">
                            <?php foreach ($buses as $bus): ?>
                                <div class="bus-option" data-bus-id="<?= $bus['id']; ?>" data-fare="<?= $bus['fare']; ?>">
                                    <input type="radio" name="bus_id" value="<?= $bus['id']; ?>" style="display: none;" required>
                                    <div class="bus-info">
                                        <div class="bus-details">
                                            <h6><?= htmlspecialchars($bus['bus_name']); ?> (<?= htmlspecialchars($bus['bus_number']); ?>)</h6>
                                            <p><i class="fas fa-route me-1"></i><?= htmlspecialchars($bus['from_location']); ?> → <?= htmlspecialchars($bus['to_location']); ?></p>
                                            <p><i class="fas fa-clock me-1"></i><?= date('g:i A', strtotime($bus['departure_time'])); ?> - <?= date('g:i A', strtotime($bus['arrival_time'])); ?> | <?= date('M d, Y', strtotime($bus['departure_date'])); ?></p>
                                            <p><i class="fas fa-chair me-1"></i><?= $bus['available_seats']; ?> seats available | <?= htmlspecialchars($bus['bus_type']); ?></p>
                                        </div>
                                        <div class="bus-fare">
                                            <div class="price">₹<?= number_format($bus['fare'], 0); ?></div>
                                            <div class="per">per person</div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-credit-card me-2"></i>Payment Method</label>
                        <div class="payment-methods">
                            <div class="payment-option" data-payment="UPI">
                                <i class="fas fa-mobile-alt"></i>
                                <div>UPI</div>
                                <input type="radio" name="payment_method" value="UPI" style="display: none;" required>
                            </div>
                            <div class="payment-option" data-payment="Card">
                                <i class="fas fa-credit-card"></i>
                                <div>Card</div>
                                <input type="radio" name="payment_method" value="Card" style="display: none;" required>
                            </div>
                            <div class="payment-option" data-payment="Google Pay">
                                <i class="fab fa-google-pay"></i>
                                <div>Google Pay</div>
                                <input type="radio" name="payment_method" value="Google Pay" style="display: none;" required>
                            </div>
                            <div class="payment-option" data-payment="Other">
                                <i class="fas fa-wallet"></i>
                                <div>Other</div>
                                <input type="radio" name="payment_method" value="Other" style="display: none;" required>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Summary -->
                    <div class="booking-summary">
                        <h5><i class="fas fa-receipt me-2"></i>Booking Summary</h5>
                        <div class="summary-item">
                            <span>Bus Fare:</span>
                            <span id="busFare">₹0</span>
                        </div>
                        <?php if ($tour): ?>
                            <div class="summary-item">
                                <span>Tour Package:</span>
                                <span>₹<?= number_format($tour['price'], 2); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="summary-item">
                            <span>Number of Passengers:</span>
                            <span id="passengerCount">0</span>
                        </div>
                        <div class="summary-item summary-total">
                            <span>Total Amount:</span>
                            <span id="totalAmount">₹0</span>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-success btn-book">
                            <i class="fas fa-calendar-check me-2"></i>Confirm Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const busOptions = document.querySelectorAll('.bus-option');
            const paymentOptions = document.querySelectorAll('.payment-option');
            const totalPassengersSelect = document.getElementById('totalPassengers');
            const tourPrice = <?= $tour ? $tour['price'] : 0; ?>;
            
            // Bus selection
            busOptions.forEach(option => {
                option.addEventListener('click', function() {
                    busOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    this.querySelector('input[type="radio"]').checked = true;
                    updateSummary();
                });
            });
            
            // Payment method selection
            paymentOptions.forEach(option => {
                option.addEventListener('click', function() {
                    paymentOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    this.querySelector('input[type="radio"]').checked = true;
                });
            });
            
            // Update summary when passengers change
            totalPassengersSelect.addEventListener('change', updateSummary);
            
            function updateSummary() {
                const selectedBus = document.querySelector('.bus-option.selected');
                const passengers = parseInt(totalPassengersSelect.value) || 0;
                
                if (selectedBus) {
                    const busfare = parseFloat(selectedBus.dataset.fare);
                    const totalBusFare = busfare * passengers;
                    const totalTourPrice = tourPrice * passengers;
                    const totalAmount = totalBusFare + totalTourPrice;
                    
                    document.getElementById('busFare').textContent = `₹${totalBusFare.toLocaleString()}`;
                    document.getElementById('passengerCount').textContent = passengers;
                    document.getElementById('totalAmount').textContent = `₹${totalAmount.toLocaleString()}`;
                } else {
                    document.getElementById('busFare').textContent = '₹0';
                    document.getElementById('passengerCount').textContent = passengers;
                    document.getElementById('totalAmount').textContent = `₹${(tourPrice * passengers).toLocaleString()}`;
                }
            }
        });
    </script>
</body>
</html>