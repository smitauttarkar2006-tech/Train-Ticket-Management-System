<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main>
        <div class="form-container">
            <h1>Create New Account</h1>
            
            <?php
            if (isset($_GET['error'])) {
                $errors = array(
                    'email_exists' => 'Email already registered',
                    'password_mismatch' => 'Passwords do not match',
                    'required' => 'Please fill all fields',
                    'invalid_email' => 'Please enter a valid email address',
                    'short_password' => 'Password must be at least 6 characters'
                );
                $error = htmlspecialchars($_GET['error']);
                if (isset($errors[$error])) {
                    echo '<div class="alert alert-danger">' . $errors[$error] . '</div>';
                }
            }
            
            if (isset($_GET['success'])) {
                echo '<div class="alert alert-success">Registration successful! <a href="login.php">Login now</a></div>';
            }
            ?>
            
            <form method="POST" action="register_action.php">
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="text" id="phone" name="phone" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
                </div>
                
                <p style="text-align: center;">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </form>
        </div>
    </main>
</body>
</html>
