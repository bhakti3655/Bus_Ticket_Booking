<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to book tickets.";
    header("Location: login.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

// Get bus details if bus_id is provided
$bus = null;
if (isset($_GET['bus_id'])) {
    $bus_id = $_GET['bus_id'];
    $bus_query = "SELECT * FROM buses WHERE id = ? AND status = 'active'";
    $bus_stmt = $conn->prepare($bus_query);
    $bus_stmt->execute([$bus_id]);
    $bus = $bus_stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all available buses
$buses_query = "SELECT * FROM buses WHERE status = 'active' AND departure_date >= CURDATE() ORDER BY departure_date, departure_time";
$buses_stmt = $conn->prepare($buses_query);
$buses_stmt->execute();
$available_buses = $buses_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bus_id = $_POST['bus_id'];
    $passenger_name = trim($_POST['passenger_name']);
    $passenger_mobile = trim($_POST['passenger_mobile']);
    $passenger_email = trim($_POST['passenger_email']);
    $total_passengers = (int)$_POST['total_passengers'];
    $payment_method = $_POST['payment_method'];
    
    $errors = [];
    
    // Validation
    if (empty($passenger_name)) {
        $errors[] = "Passenger name is required";
    }
    
    if (empty($passenger_mobile)) {
        $errors[] = "Mobile number is required";
    } elseif (strlen($passenger_mobile) != 10 || !is_numeric($passenger_mobile)) {
        $errors[] = "Mobile number must be exactly 10 digits";
    }
    
    if (empty($passenger_email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($passenger_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }
    
    if ($total_passengers < 1 || $total_passengers > 10) {
        $errors[] = "Number of passengers must be between 1 and 10";
    }
    
    if (empty($payment_method)) {
        $errors[] = "Please select a payment method";
    }
    
    // Check bus availability
    if (empty($errors)) {
        $bus_check_query = "SELECT * FROM buses WHERE id = ? AND available_seats >= ?";
        $bus_check_stmt = $conn->prepare($bus_check_query);
        $bus_check_stmt->execute([$bus_id, $total_passengers]);
        $selected_bus = $bus_check_stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$selected_bus) {
            $errors[] = "Selected bus is not available for the requested number of passengers";
        }
    }
    
    // If no errors, process booking
    if (empty($errors)) {
        $total_amount = $selected_bus['fare'] * $total_passengers;
        $booking_number = 'BK' . date('Ymd') . rand(1000, 9999);
        
        // Start transaction
        $conn->beginTransaction();
        
        try {
            // Create booking
            $booking_query = "INSERT INTO bookings (user_id, bus_id, booking_number, passenger_name, passenger_mobile, passenger_email, total_passengers, total_amount, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $booking_stmt = $conn->prepare($booking_query);
            $booking_stmt->execute([
                $_SESSION['user_id'],
                $bus_id,
                $booking_number,
                $passenger_name,
                $passenger_mobile,
                $passenger_email,
                $total_passengers,
                $total_amount,
                $payment_method
            ]);
            
            $booking_id = $conn->lastInsertId();
            
            // Update bus available seats
            $update_bus_query = "UPDATE buses SET available_seats = available_seats - ? WHERE id = ?";
            $update_bus_stmt = $conn->prepare($update_bus_query);
            $update_bus_stmt->execute([$total_passengers, $bus_id]);
            
            $conn->commit();
            
            // Redirect to payment page
            header("Location: payment.php?booking_id=" . $booking_id);
            exit();
            
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Booking failed. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Bus Tickets - Bus Ticket Booking System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">
                <i class="fas fa-bus"></i> BusTicket
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="tours.php">Tours</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="booking.php">Book Now</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Booking Form -->
    <section class="section" style="margin-top: 100px;">
        <div class="container">
            <h2 class="section-title">Book Your Bus Tickets</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>











            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="bus_id" class="form-label">Select Bus *</label>
                        <select id="bus_id" name="bus_id" class="form-control" required>
                            <option value="">Choose a bus</option>
                            <option value="">AC</option>
                            <option value="">Non-Ac</option>

                            <?php foreach($available_buses as $available_bus): ?>
                                <option value="<?php echo $available_bus['id']; ?>" 
                                        <?php echo ($bus && $bus['id'] == $available_bus['id']) ? 'selected' : ''; ?>>
                                    <?php echo $available_bus['bus_name']; ?> - 
                                    <?php echo $available_bus['from_location']; ?> to <?php echo $available_bus['to_location']; ?> - 
                                    <?php echo date('d M Y', strtotime($available_bus['departure_date'])); ?> - 
                                    ₹<?php echo $available_bus['fare']; ?> - 
                                    <?php echo $available_bus['available_seats']; ?> seats available -->
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label for="passenger_name" class="form-label">Passenger Name *</label>
                            <input type="text" id="passenger_name" name="passenger_name" class="form-control" 
                                   value="<?php echo isset($_POST['passenger_name']) ? htmlspecialchars($_POST['passenger_name']) : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="passenger_mobile" class="form-label">Mobile Number *</label>
                            <input type="text" id="passenger_mobile" name="passenger_mobile" class="form-control" 
                                   value="<?php echo isset($_POST['passenger_mobile']) ? htmlspecialchars($_POST['passenger_mobile']) : ''; ?>" 
                                   maxlength="10" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="passenger_email" class="form-label">Email Address *</label>
                        <input type="email" id="passenger_email" name="passenger_email" class="form-control" 
                               value="<?php echo isset($_POST['passenger_email']) ? htmlspecialchars($_POST['passenger_email']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="total_passengers" class="form-label">Number of Passengers *</label>
                        <select id="total_passengers" name="total_passengers" class="form-control" required>
                            <option value="">Select number of passengers</option>
                            <?php for($i = 1; $i <= 10; $i++): ?>
                                <option value="<?php echo $i; ?>" 
                                        <?php echo (isset($_POST['total_passengers']) && $_POST['total_passengers'] == $i) ? 'selected' : ''; ?>>
                                    <?php echo $i; ?> passenger<?php echo $i > 1 ? 's' : ''; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Payment Method *</label>
                        <div class="payment-methods">
                            <div class="payment-method" data-method="UPI">
                                <div class="payment-icon">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <h4>UPI</h4>
                                <p>Pay using UPI apps</p>
                            </div>
                            <div class="payment-method" data-method="Card">
                                <div class="payment-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <h4>Credit/Debit Card</h4>
                                <p>Pay with your card</p>
                            </div>
                            <div class="payment-method" data-method="Google Pay">
                                <div class="payment-icon">
                                    <i class="fab fa-google-pay"></i>
                                </div>
                                <h4>Google Pay</h4>
                                <p>Quick and secure</p>
                            </div>
                            <div class="payment-method" data-method="Other">
                                <div class="payment-icon">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <h4>Other Wallets</h4>
                                <p>Paytm, PhonePe, etc.</p>
                            </div>
                        </div>
                        <input type="hidden" name="payment_method" id="payment_method" required>
                    </div>
                    
                    <div id="fare-calculation" style="display: none; margin: 1rem 0; padding: 1rem; background: #f8f9fa; border-radius: 8px;">
                        <h4>Fare Calculation</h4>
                        <p><strong>Base Fare:</strong> ₹<span id="base-fare">0</span></p>
                        <p><strong>Number of Passengers:</strong> <span id="passenger-count">0</span></p>
                        <p><strong>Total Amount:</strong> ₹<span id="total-amount">0</span></p>
                    </div>
                    
                    <form method="post" action="payment_success.php">
    <button type="submit" class="btn btn-primary" style="width: 100%;">
        <i class="fas fa-ticket-alt"></i> Proceed to Payment
    </button>
</form>
                    
                </form>
            </div>
        </div>
       
   <script>
    // Base fare (you can fetch this dynamically from server)
    const baseFare = 500; // Example ₹500 per passenger

    // Handle payment method selection
    const methods = document.querySelectorAll(".payment-method");
    const paymentInput = document.getElementById("payment_method");

    methods.forEach(method => {
        method.addEventListener("click", function () {
            // Remove active class from all
            methods.forEach(m => m.classList.remove("active"));

            // Highlight selected
            this.classList.add("active");

            // Set hidden input
            paymentInput.value = this.getAttribute("data-method");
        });
    });

    // Fare calculation function
    function calculateFare(passengers) {
        const total = baseFare * passengers;

        document.getElementById("base-fare").innerText = baseFare;
        document.getElementById("passenger-count").innerText = passengers;
        document.getElementById("total-amount").innerText = total;

        // Show fare calculation box
        document.getElementById("fare-calculation").style.display = "block";
    }

    // Example: auto calculate fare on page load (with 2 passengers)
    window.onload = function () {
        calculateFare(2); // Change dynamically based on passenger input
    };

    // Prevent form submit if payment method not selected
    document.querySelector("form").addEventListener("submit", function (e) {
        if (!paymentInput.value) {
            e.preventDefault();
            alert("Please select a payment method before proceeding.");
        }
    });
</script>

   
    };
    </section>
    </body>
</script>
  
    



    </section>
    

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>BusTicket</h3>
                    <p>Your trusted partner for comfortable and safe bus travel across India.</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="index.php">Home</a>
                    <a href="tours.php">Tours</a>
                    <a href="gallery.php">Gallery</a>
                    <a href="booking.php">Book Now</a>
                </div>
                <div class="footer-section">
                    <h3>Support</h3>
                    <a href="contact.php">Contact Us</a>
                    <a href="faq.php">FAQ</a>
                    <a href="terms.php">Terms & Conditions</a>
                </div>
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-phone"></i> +91 98765 43210</p>
                    <p><i class="fas fa-envelope"></i> info@busticket.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> Ahmedabad, Gujarat, India</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 BusTicket. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Fare calculation
        document.getElementById('bus_id').addEventListener('change', function() {
            const busSelect = this;
            const selectedOption = busSelect.options[busSelect.selectedIndex];
            const fareCalculation = document.getElementById('fare-calculation');
            
            if (selectedOption.value) {
                // Extract fare from option text (assuming format: ... - ₹500 - ...)
                const fareMatch = selectedOption.text.match(/₹(\d+)/);
                if (fareMatch) {
                    const baseFare = parseInt(fareMatch[1]);
                    document.getElementById('base-fare').textContent = baseFare;
                    fareCalculation.style.display = 'block';
                    updateTotalAmount();
                }
            } else {
                fareCalculation.style.display = 'none';
            }
        });
        
        document.getElementById('total_passengers').addEventListener('change', updateTotalAmount);
        
        function updateTotalAmount() {
            const baseFare = parseInt(document.getElementById('base-fare').textContent) || 0;
            const passengers = parseInt(document.getElementById('total_passengers').value) || 0;
            const totalAmount = baseFare * passengers;
            
            document.getElementById('passenger-count').textContent = passengers;
            document.getElementById('total-amount').textContent = totalAmount;
        }
    </script>
    
    <script src="assets/js/script.js"></script>
</body>
</html> 