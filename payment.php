<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
$amount = 0;

// If coming from book_ticket.php, create the booking first
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$booking_id) {
    $train_id = isset($_POST['train_id']) ? intval($_POST['train_id']) : 0;
    $travel_date = isset($_POST['travel_date']) ? $_POST['travel_date'] : '';
    $passenger_name = isset($_POST['passenger_name']) ? $_POST['passenger_name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $seat_number = isset($_POST['seat_number']) ? $_POST['seat_number'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

    if ($train_id && $user_id && $passenger_name && $seat_number) {
        // Get train price
        $stmt = $conn->prepare("SELECT price FROM trains WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $train_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $train = $res->fetch_assoc();
            $price = $train['price'];

            // Create booking
            $stmt = $conn->prepare("INSERT INTO bookings (user_id, train_id, booking_date, seats, passenger_name, passenger_email, passenger_phone, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $status = 'pending';
            $stmt->bind_param("iisssssds", $user_id, $train_id, $travel_date, $seat_number, $passenger_name, $email, $phone, $price, $status);
            if ($stmt->execute()) {
                $booking_id = $stmt->insert_id;
                $amount = $price;
            } else {
                die('Error creating booking');
            }
        }
    }
}

// Fetch booking details if we have a booking_id
if ($booking_id) {
    $stmt = $conn->prepare("SELECT b.*, t.price FROM bookings b JOIN trains t ON b.train_id = t.id WHERE b.id = ? LIMIT 1");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $booking = $res->fetch_assoc();
        $amount = $booking['price'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <div class="form-container">
                <h1>Complete Payment</h1>
                
                <div id="payment-summary"></div>
                
                <form action="payment_success.php" onsubmit="return processPayment(<?php echo $booking_id; ?>, document.getElementById('amount').value);">
                    <input type="hidden" id="booking_id" value="<?php echo $booking_id; ?>">
                    
                    <div class="form-group">
                        <label for="amount">Amount:</label>
                        <input type="number" id="amount" name="amount" step="0.01" placeholder="0.00" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-name">Cardholder Name:</label>
                        <input type="text" id="card-name" name="card-name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-number">Card Number:</label>
                        <input type="text" id="card-number" name="card-number" placeholder="1234 5678 9012 3456" maxlength="19" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-expiry">Expiry Date:</label>
                        <input type="text" id="card-expiry" name="card-expiry" placeholder="MM/YY" maxlength="5" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-cvv">CVV:</label>
                        <input type="text" id="card-cvv" name="card-cvv" placeholder="123" maxlength="4" required>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-success" style="width: 100%;">Pay Now</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/payment.js"></script>
</body>
</html>
