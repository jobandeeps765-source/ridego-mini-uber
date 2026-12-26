<?php
/**
 * Database Configuration File
 * Mini Uber Booking System (RideGo)
 */

function env_value($key, $default = '') {
    $value = getenv($key);
    if ($value === false || $value === '') {
        return $default;
    }
    return $value;
}

define('DB_HOST', env_value('DB_HOST', 'localhost'));
define('DB_USER', env_value('DB_USER', 'root'));
define('DB_PASS', env_value('DB_PASS', ''));
define('DB_NAME', env_value('DB_NAME', 'mini_uber'));
define('DB_PORT', (int) env_value('DB_PORT', '3306'));

function db_bootstrap($conn) {
    static $done = false;
    if ($done || !$conn) return;
    $done = true;

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(15) NOT NULL,
        role ENUM('user','driver') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS rides (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        pickup_location VARCHAR(200) NOT NULL,
        dropoff_location VARCHAR(200) NOT NULL,
        ride_type ENUM('economy','comfort','xl') NOT NULL,
        distance DECIMAL(5,2) NOT NULL,
        fare DECIMAL(8,2) NOT NULL,
        status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
        booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    $res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users");
    $row = $res ? mysqli_fetch_assoc($res) : null;
    if ($row && (int)$row['c'] === 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name,email,password,phone,role) VALUES (?,?,?,?,?)");
        if ($stmt) {
            $name='John Doe'; $email='john@example.com'; $pass='password123'; $phone='9876543210'; $role='user';
            mysqli_stmt_bind_param($stmt, 'sssss', $name,$email,$pass,$phone,$role);
            mysqli_stmt_execute($stmt);
            $name='Jane Smith'; $email='jane@example.com'; $pass='password123'; $phone='9876543211'; $role='user';
            mysqli_stmt_bind_param($stmt, 'sssss', $name,$email,$pass,$phone,$role);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

function get_db_connection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        return false;
    }
    mysqli_set_charset($conn, 'utf8mb4');
    db_bootstrap($conn);
    return $conn;
}

function close_db_connection($conn) {
    if ($conn) {
        mysqli_close($conn);
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
