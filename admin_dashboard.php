<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once("../config/db.php");

// Check admin session
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <div class="dashboard-header">
                <h1>Admin Dashboard</h1>
                <p>Manage trains, bookings, and system operations</p>
            </div>
            
            <div class="grid">
                <div class="card">
                    <h3 class="card-title">🚂 Add Train</h3>
                    <p class="card-body">Add new trains to the system</p>
                    <a href="add_train.php" class="btn btn-primary">Add Train</a>
                </div>
                
                <div class="card">
                    <h3 class="card-title">✏️ Update Train</h3>
                    <p class="card-body">Update train details and seats</p>
                    <a href="update_train.php" class="btn btn-primary">Update Train</a>
                </div>
                
                <div class="card">
                    <h3 class="card-title">📋 View Bookings</h3>
                    <p class="card-body">View all user bookings</p>
                    <a href="view_bookings.php" class="btn btn-primary">View Bookings</a>
                </div>
            </div>
            
            <div class="card">
                <h3 class="card-title">System Overview</h3>
                <div class="card-body">
                    <?php
                    $trains_count = $conn->query("SELECT COUNT(*) as count FROM trains")->fetch_assoc()['count'];
                    $bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
                    $users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'")->fetch_assoc()['count'];
                    ?>
                    <p><strong>Total Trains:</strong> <?php echo $trains_count; ?></p>
                    <p><strong>Total Bookings:</strong> <?php echo $bookings_count; ?></p>
                    <p><strong>Total Users:</strong> <?php echo $users_count; ?></p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 2rem;">
                <a href="#" onclick="confirmLogout(); return false;" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
