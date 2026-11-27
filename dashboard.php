<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <div class="dashboard-header">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
                <p>Manage your train bookings and tickets</p>
            </div>
            
            <div class="grid">
                <div class="card">
                    <h3 class="card-title">🚂 Search Trains</h3>
                    <p class="card-body">Find and book trains to your destination</p>
                    <a href="search_train.php" class="btn btn-primary">Search Now</a>
                </div>
                
                <div class="card">
                    <h3 class="card-title">📋 My Bookings</h3>
                    <p class="card-body">View your booking history and status</p>
                    <a href="booking_history.php" class="btn btn-primary">View Bookings</a>
                </div>
                
                <div class="card">
                    <h3 class="card-title">📄 Download Invoice</h3>
                    <p class="card-body">Download your booking invoices</p>
                    <a href="booking_history.php" class="btn btn-primary">View Invoices</a>
                </div>
            </div>
            
            <div class="card">
                <h3 class="card-title">Quick Stats</h3>
                <div class="card-body">
                    <?php
                    $user_id = $_SESSION['user_id'];
                    
                    // Get booking count
                    $result = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE user_id = $user_id");
                    $booking_count = $result->fetch_assoc()['count'];
                    
                    // Get total spent
                    $result = $conn->query("SELECT SUM(total_price) as total FROM bookings WHERE user_id = $user_id");
                    $row = $result->fetch_assoc();
                    $total_spent = $row['total'] ?? 0;
                    ?>
                    <p><strong>Total Bookings:</strong> <?php echo $booking_count; ?></p>
                    <p><strong>Total Amount Spent:</strong> $<?php echo number_format($total_spent, 2); ?></p>
                </div>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
