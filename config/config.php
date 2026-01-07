<?php
// Database configuration
$host = "localhost";
$user = "root";          // default XAMPP user
$pass = "";              // default XAMPP password is empty
$db   = "school_notice_board";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "✅ Database connected successfully!";
?>