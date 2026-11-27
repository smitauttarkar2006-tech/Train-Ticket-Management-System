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
    <title>Update Train - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main>
        <div class="container">
            <h1>Update Train Seats</h1>
            
            <table>
                <thead>
                    <tr>
                        <th>Train ID</th>
                        <th>Train Name</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Total Seats</th>
                        <th>Available Seats</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM trains");
                    
                    if ($result && $result->num_rows > 0) {
                        while ($train = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $train['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($train['train_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($train['from_city']) . '</td>';
                            echo '<td>' . htmlspecialchars($train['to_city']) . '</td>';
                            echo '<td>' . $train['total_seats'] . '</td>';
                            echo '<td>' . $train['available_seats'] . '</td>';
                            echo '<td>$' . $train['price'] . '</td>';
                            echo '<td><button class="btn btn-primary" onclick="editTrain(' . $train['id'] . ')">Edit</button></td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="8" style="text-align: center;">No trains found</td></tr>';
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
