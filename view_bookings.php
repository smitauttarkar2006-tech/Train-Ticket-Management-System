<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once("../config/db.php");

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
    <title>View Bookings - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1>All Bookings</h1>
            
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Train</th>
                        <th>Date</th>
                        <th>Seats</th>
                        <th>Price</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT b.*, u.name, u.email, t.train_name FROM bookings b JOIN users u ON b.user_id = u.id JOIN trains t ON b.train_id = t.id");
                    
                    if ($result && $result->num_rows > 0) {
                        while ($booking = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $booking['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($booking['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($booking['email']) . '</td>';
                            echo '<td>' . htmlspecialchars($booking['train_name']) . '</td>';
                            echo '<td>' . $booking['booking_date'] . '</td>';
                            echo '<td>' . htmlspecialchars($booking['seats']) . '</td>';
                            echo '<td>$' . $booking['total_price'] . '</td>';
                            echo '<td><span style="color: #27ae60; font-weight: bold;">' . htmlspecialchars($booking['status']) . '</span></td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="8" style="text-align: center;">No bookings found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
            
            <div style="text-align: center; margin-top: 2rem;">
                <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
