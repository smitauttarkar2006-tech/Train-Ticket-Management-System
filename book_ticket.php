<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");

$train_id = isset($_GET['train_id']) ? intval($_GET['train_id']) : 0;
$date = isset($_GET['date']) ? htmlspecialchars($_GET['date']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <div class="form-container">
                <h1>Book Your Ticket</h1>
                
                <form id="booking-form" method="POST" action="payment.php" onsubmit="return validateForm('booking-form');">
                    <input type="hidden" name="train_id" value="<?php echo $train_id; ?>">
                    <input type="hidden" name="travel_date" value="<?php echo $date; ?>">
                    
                    <div class="form-group">
                        <label for="passenger_name">Full Name:</label>
                        <input type="text" id="passenger_name" name="passenger_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="seat_number">Seat Number:</label>
                        <input type="text" id="seat_number" name="seat_number" placeholder="e.g., A1, B5" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number:</label>
                        <input type="text" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Proceed to Payment</button>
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
