<?php
/**
 * Database Connection File
 * This file establishes connection to MySQL database
 * Student-Level PHP Project
 */

// Database configuration constants
define('DB_HOST', 'localhost');        // Database host (usually localhost)
define('DB_USER', 'root');             // Database username (default: root)
define('DB_PASS', '');                 // Database password (default: empty for XAMPP)
define('DB_NAME', 'communityvoice');   // Database name

/**
 * Create database connection
 * Uses mysqli for MySQL connection
 */
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

/**
 * Check if connection was successful
 * If connection fails, display error and stop script
 */
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/**
 * Set character set to UTF-8
 * This supports international characters and emojis
 */
$conn->set_charset("utf8mb4");

?>
