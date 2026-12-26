<?php
/**
 * Database Configuration File
 * Mini Uber Booking System (RideGo)
 *
 * This file handles database connection using MySQLi procedural style.
 * Update the credentials below to match your local environment.
 */

// Database connection constants
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mini_uber');

/**
 * Get database connection
 * @return mysqli|false Returns mysqli object on success, false on failure
 */
function get_db_connection() {
    // Create database connection using MySQLi
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    // Check if connection was successful
    if (!$conn) {
        // Log error for debugging (in production, don't display errors to users)
        error_log("Database connection failed: " . mysqli_connect_error());
        return false;
    }

    // Set charset to UTF-8 for proper character encoding
    mysqli_set_charset($conn, 'utf8mb4');

    return $conn;
}

/**
 * Close database connection
 * @param mysqli $conn The database connection to close
 */
function close_db_connection($conn) {
    if ($conn) {
        mysqli_close($conn);
    }
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
