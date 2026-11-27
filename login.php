<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: login_action.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main>
        <div class="form-container">
            <h1>User Login</h1>
            
            <?php
            if (isset($_GET['error'])) {
                $errors = array(
                    'invalid' => 'Invalid email or password',
                    'required' => 'Please fill all fields',
                    'timeout' => 'Your session has expired. Please login again.'
                );
                $error = htmlspecialchars($_GET['error']);
                if (isset($errors[$error])) {
                    echo '<div class="alert alert-danger">' . $errors[$error] . '</div>';
                }
            }
            ?>
            
            <form method="POST" action="login_action.php">
                <div class="form-group">
                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
                </div>
                
                <p style="text-align: center;">
                    Don't have an account? <a href="register.php">Register here</a>
                </p>
                
                <p style="text-align: center;">
                    <a href="../admin/admin_login.php">Admin Login</a>
                </p>
            </form>
        </div>
    </main>
</body>
</html>
