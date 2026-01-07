<?php
// includes/db.php

// Load configuration
require_once __DIR__ . '/config.php';

// Create a new MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Optional: set charset for proper encoding
$conn->set_charset("utf8mb4");

// You can now use $conn in other files by including db.php
?>