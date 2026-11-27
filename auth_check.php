<?php
// Session validation and authentication check
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Check if session expired (optional)
if (isset($_SESSION['last_activity'])) {
    $timeout = 1800; // 30 minutes
    if ((time() - $_SESSION['last_activity']) > $timeout) {
        session_destroy();
        header("Location: ../auth/login.php?timeout=1");
        exit();
    }
}

$_SESSION['last_activity'] = time();
?>
