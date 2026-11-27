<?php
// Common Header
?>
<header>
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <?php
                $logo_full_path = $_SERVER['DOCUMENT_ROOT'] . '/trainticket/assets/images/logo.png';
                if (file_exists($logo_full_path)) {
                    echo '<img src="/trainticket/assets/images/logo.png" alt="Logo" class="logo-img">';
                }
                ?>
                <span class="logo-text">TrainTicket</span>
            </div>
            <ul class="nav-menu">
                <?php
                if (isset($_SESSION['user_id'])) {
                    echo '<li><a href="/trainticket/user/dashboard.php">Dashboard</a></li>';
                    echo '<li><a href="/trainticket/user/booking_history.php">My Bookings</a></li>';
                    echo '<li><a href="/trainticket/auth/logout.php">Logout</a></li>';
                } else {
                    echo '<li><a href="/trainticket/auth/login.php">Login</a></li>';
                    echo '<li><a href="/trainticket/auth/register.php">Register</a></li>';
                }
                ?>
            </ul>
        </div>
    </nav>
</header>
