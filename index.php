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
    <title>Train Ticket Management System - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <div class="container">
            <!-- Hero Section -->
            <div class="dashboard-header" style="background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); text-align: center; padding: 3rem 2rem;">
                <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Train Ticket Management System</h1>
                <p style="font-size: 1.2rem; margin-bottom: 2rem;">Book your train tickets online - Fast, Secure, and Convenient</p>
                
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <div>
                        <a href="auth/login.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Login to Book</a>
                        <a href="auth/register.php" class="btn btn-secondary" style="margin-left: 1rem; padding: 1rem 2rem; font-size: 1.1rem;">Register Now</a>
                    </div>
                <?php else: ?>
                    <div>
                        <a href="user/search_train.php" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1.1rem;">Search Trains</a>
                        <a href="user/dashboard.php" class="btn btn-secondary" style="margin-left: 1rem; padding: 1rem 2rem; font-size: 1.1rem;">Go to Dashboard</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Features Section -->
            <div style="margin-top: 3rem;">
                <h2 style="text-align: center; color: #2c3e50; margin-bottom: 2rem;">Why Choose Us?</h2>
                
                <div class="grid">
                    <div class="card">
                        <h3 class="card-title">🚀 Fast Booking</h3>
                        <p class="card-body">Book your tickets in seconds with our intuitive interface.</p>
                    </div>
                    
                    <div class="card">
                        <h3 class="card-title">🎤 Voice Search</h3>
                        <p class="card-body">Use voice commands to search for trains - powered by AI.</p>
                    </div>
                    
                    <div class="card">
                        <h3 class="card-title">💳 Secure Payment</h3>
                        <p class="card-body">Multiple payment options with bank-level security.</p>
                    </div>
                    
                    <div class="card">
                        <h3 class="card-title">📱 Mobile Friendly</h3>
                        <p class="card-body">Book on the go with our responsive mobile design.</p>
                    </div>
                    
                    <div class="card">
                        <h3 class="card-title">📋 Easy Management</h3>
                        <p class="card-body">Track all your bookings and download invoices easily.</p>
                    </div>
                    
                    <div class="card">
                        <h3 class="card-title">🔒 Privacy Secured</h3>
                        <p class="card-body">Your personal information is encrypted and secure.</p>
                    </div>
                </div>
            </div>
            
            <!-- About Section -->
            <div class="card" style="margin-top: 3rem; background: linear-gradient(135deg, #f5f5f5 0%, #fff 100%);">
                <h2 style="color: #2c3e50; margin-bottom: 1rem;">About Our System</h2>
                <p style="color: #555; line-height: 1.8;">
                    Train Ticket Management System is a comprehensive solution for booking train tickets online. 
                    We provide a seamless experience for users to search, book, and manage their train reservations. 
                    Our platform features advanced technologies including voice recognition for hands-free searching, 
                    secure payment processing, and real-time booking confirmation.
                </p>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
</body>
</html>
