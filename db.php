<?php
// Database Connection Configuration
$servername = "localhost";
$username = "root";
$password = "SHWETA@90366";
$database = "train_ticket_system";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Define constants
define("DB_HOST", $servername);
define("DB_USER", $username);
define("DB_PASS", $password);
define("DB_NAME", $database);

?>
