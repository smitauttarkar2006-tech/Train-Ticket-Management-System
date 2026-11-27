<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1>My Bookings</h1>
            
            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Train</th>
                        <th>Date</th>
                        <th>Seats</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Sample booking data - in production, query from database
                    $bookings = array(
                        array('id' => 'BK001', 'train' => 'Express 101', 'date' => '2026-01-15', 'seats' => 'A1, A2', 'price' => 150, 'status' => 'Confirmed'),
                        array('id' => 'BK002', 'train' => 'Rapid 202', 'date' => '2026-01-20', 'seats' => 'B5', 'price' => 65, 'status' => 'Confirmed'),
                    );
                    
                    if (count($bookings) > 0) {
                        foreach ($bookings as $booking) {
                            echo '<tr>';
                            echo '<td>' . $booking['id'] . '</td>';
                            echo '<td>' . $booking['train'] . '</td>';
                            echo '<td>' . $booking['date'] . '</td>';
                            echo '<td>' . $booking['seats'] . '</td>';
                            echo '<td>$' . $booking['price'] . '</td>';
                            echo '<td><span style="color: #27ae60; font-weight: bold;">' . $booking['status'] . '</span></td>';
                            echo '<td><a href="download_invoice.php?booking_id=' . $booking['id'] . '" class="btn btn-primary">Download</a></td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="7" style="text-align: center;">No bookings found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
