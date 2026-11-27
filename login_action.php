<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once("../config/db.php");

// Check request method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        header("Location: login.php?error=required");
        exit();
    }
    
    // Query user from database
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ? AND role = 'user'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['last_activity'] = time();
            
            header("Location: ../user/dashboard.php");
            exit();
        }
    }
    
    // Login failed
    header("Location: login.php?error=invalid");
    exit();
}

// Direct access prevention
header("Location: login.php");
?>
