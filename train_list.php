<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");

$from = isset($_GET['from']) ? htmlspecialchars($_GET['from']) : ''; 
$to = isset($_GET['to']) ? htmlspecialchars($_GET['to']) : '';
$date = isset($_GET['date']) ? htmlspecialchars($_GET['date']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Trains - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1>Available Trains</h1>
            
            <div class="card" style="margin-bottom: 2rem;">
                <p><strong>From:</strong> <?php echo $from; ?> | <strong>To:</strong> <?php echo $to; ?> | <strong>Date:</strong> <?php echo $date; ?></p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Train Name</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Available Seats</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Sample data - in production, query from database
                    $trains = array(
                        array('id' => 1, 'name' => 'Express 101', 'departure' => '08:00 AM', 'arrival' => '02:00 PM', 'seats' => 45, 'price' => 75),
                        array('id' => 2, 'name' => 'Rapid 202', 'departure' => '10:30 AM', 'arrival' => '04:30 PM', 'seats' => 20, 'price' => 65),
                        array('id' => 3, 'name' => 'Premium 303', 'departure' => '02:00 PM', 'arrival' => '08:00 PM', 'seats' => 8, 'price' => 120),
                    );
                    
                    foreach ($trains as $train) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($train['name']) . '</td>';
                        echo '<td>' . $train['departure'] . '</td>';
                        echo '<td>' . $train['arrival'] . '</td>';
                        echo '<td>' . $train['seats'] . '</td>';
                        echo '<td>$' . $train['price'] . '</td>';
                        echo '<td><a href="book_ticket.php?train_id=' . $train['id'] . '&date=' . $date . '" class="btn btn-primary">Book</a></td>';
                        echo '</tr>';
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
