<?php
/**
 * RideGo - Mini Uber Booking System
 * Complete Ride Handler (complete_ride.php)
 *
 * AJAX-only backend handler for completing rides.
 * Updates ride status to 'completed'.
 */

// Step 1: Set response header to JSON
header('Content-Type: application/json');

// Start session
session_start();

// Step 2: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to manage rides'
    ]);
    exit;
}

// Step 3: Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

// Include database configuration
require_once 'config.php';

// Get database connection
$conn = get_db_connection();

if (!$conn) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit;
}

// Step 4: Get user input
$user_id = $_SESSION['user_id'];
$ride_id = intval($_POST['ride_id'] ?? 0);

// Validate ride ID
if ($ride_id <= 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid ride ID'
    ]);
    exit;
}

// Step 5: Verify ride belongs to user and is completable
$sql_check = "SELECT id, status FROM rides WHERE id = ? AND user_id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt_check, 'ii', $ride_id, $user_id);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

if (mysqli_num_rows($result_check) === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Ride not found'
    ]);
    mysqli_stmt_close($stmt_check);
    mysqli_close($conn);
    exit;
}

$ride = mysqli_fetch_assoc($result_check);
mysqli_stmt_close($stmt_check);

// Check if ride can be completed (only pending or confirmed)
if (!in_array($ride['status'], ['pending', 'confirmed'])) {
    echo json_encode([
        'success' => false,
        'message' => 'This ride cannot be completed'
    ]);
    mysqli_close($conn);
    exit;
}

// Step 6: Update ride status to completed
$sql_update = "UPDATE rides SET status = 'completed' WHERE id = ? AND user_id = ?";
$stmt_update = mysqli_prepare($conn, $sql_update);
mysqli_stmt_bind_param($stmt_update, 'ii', $ride_id, $user_id);

if (mysqli_stmt_execute($stmt_update)) {
    echo json_encode([
        'success' => true,
        'message' => 'Ride completed successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to complete ride'
    ]);
}

mysqli_stmt_close($stmt_update);
mysqli_close($conn);
?>
