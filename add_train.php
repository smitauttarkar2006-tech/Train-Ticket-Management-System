<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once("../config/db.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $train_name = trim($_POST['train_name']);
    $from_city = trim($_POST['from_city']);
    $to_city = trim($_POST['to_city']);
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $total_seats = intval($_POST['total_seats']);
    $price = floatval($_POST['price']);
    
    $stmt = $conn->prepare("INSERT INTO trains (train_name, from_city, to_city, departure_time, arrival_time, total_seats, available_seats, price, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("sssssiid", $train_name, $from_city, $to_city, $departure_time, $arrival_time, $total_seats, $total_seats, $price);
    
    if ($stmt->execute()) {
        $success_msg = "Train added successfully!";
    } else {
        $error_msg = "Error adding train.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Train - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <div class="form-container">
                <h1>Add New Train</h1>
                
                <?php
                if (isset($success_msg)) {
                    echo '<div class="alert alert-success">' . $success_msg . '</div>';
                }
                if (isset($error_msg)) {
                    echo '<div class="alert alert-danger">' . $error_msg . '</div>';
                }
                ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="train_name">Train Name:</label>
                        <input type="text" id="train_name" name="train_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="from_city">From City:</label>
                        <input type="text" id="from_city" name="from_city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="to_city">To City:</label>
                        <input type="text" id="to_city" name="to_city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="departure_time">Departure Time:</label>
                        <input type="time" id="departure_time" name="departure_time" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="arrival_time">Arrival Time:</label>
                        <input type="time" id="arrival_time" name="arrival_time" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="total_seats">Total Seats:</label>
                        <input type="number" id="total_seats" name="total_seats" min="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price per Ticket:</label>
                        <input type="number" id="price" name="price" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Add Train</button>
                    </div>
                </form>
                
                <p style="text-align: center; margin-top: 1rem;">
                    <a href="admin_dashboard.php">Back to Dashboard</a>
                </p>
            </div>
        </div>
    </main>
    
    <?php include '../includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
</body>
</html>
