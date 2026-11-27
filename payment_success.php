<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");

// If POST, record payment and update booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : 'pending';

    if (!$booking_id || $amount <= 0) {
        http_response_code(400);
        echo 'Invalid payment data';
        exit();
    }

    // Fetch booking to validate ownership
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if (!$res || $res->num_rows === 0) {
        http_response_code(404);
        echo 'Booking not found';
        exit();
    }
    $booking = $res->fetch_assoc();

    if (!isset($_SESSION['admin_id']) && (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $booking['user_id'])) {
        http_response_code(403);
        echo 'Unauthorized';
        exit();
    }

    // Insert payment record
    $transaction_id = uniqid('tx_');
    $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?)");
    $method = 'card';
    $pay_status = ($status === 'success') ? 'completed' : 'failed';
    $stmt->bind_param("idsss", $booking_id, $amount, $method, $transaction_id, $pay_status);
    $stmt->execute();

    // Update booking status if success
    if ($pay_status === 'completed') {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = ?");
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
    }

    echo 'OK';
    exit();
}

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <div class="card" style="max-width: 600px; margin: 2rem auto; text-align: center;">
                <h1 style="color: #27ae60;">✓ Payment Successful!</h1>
                
                <div class="card-body" style="margin: 2rem 0;">
                    <p><strong>Booking ID:</strong> <?php echo $booking_id; ?></p>
                    <p><strong>Status:</strong> <span style="color: #27ae60;">Confirmed</span></p>
                    <p>Your ticket has been confirmed and a confirmation email has been sent to your registered email address.</p>
                </div>
                
                <div style="margin: 2rem 0;">
                    <a href="booking_history.php" class="btn btn-primary">View My Bookings</a>
                    <a href="download_invoice.php?booking_id=<?php echo $booking_id; ?>" class="btn btn-secondary" style="margin-left: 10px;">Download Invoice</a>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
