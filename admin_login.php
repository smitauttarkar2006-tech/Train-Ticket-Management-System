<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Train Ticket System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <main>
        <div class="form-container">
            <h1>Admin Login</h1>
            
            <?php
            if (isset($_GET['error'])) {
                $errors = array(
                    'invalid' => 'Invalid email or password',
                    'required' => 'Please fill all fields'
                );
                $error = htmlspecialchars($_GET['error']);
                if (isset($errors[$error])) {
                    echo '<div class="alert alert-danger">' . $errors[$error] . '</div>';
                }
            }
            ?>
            
            <form method="POST" action="admin_login.php">
                <div class="form-group">
                    <label for="email">Admin Email:</label>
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
                    <a href="../index.php">Back to Home</a>
                </p>
            </form>
        </div>
    </main>
</body>
</html>

<?php
// Process login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once("../config/db.php");
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        header("Location: admin_login.php?error=required");
        exit();
    }
    
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ? AND role = 'admin'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            
            header("Location: admin_dashboard.php");
            exit();
        }
    }
    
    header("Location: admin_login.php?error=invalid");
    exit();
}
?>
