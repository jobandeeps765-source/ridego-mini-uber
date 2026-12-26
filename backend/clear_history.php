<?php
/**
 * RideGo - Mini Uber Booking System
 * Clear Ride History Handler (clear_history.php)
 *
 * AJAX-only backend handler for deleting all ride history.
 * Only deletes completed and cancelled rides.
 */

header('Content-Type: application/json');

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to manage rides'
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

require_once 'config.php';

$conn = get_db_connection();

if (!$conn) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Delete all rides for this user
$sql = "DELETE FROM rides WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $user_id);

if (mysqli_stmt_execute($stmt)) {
    $deleted = mysqli_stmt_affected_rows($stmt);
    echo json_encode([
        'success' => true,
        'message' => $deleted . ' ride(s) deleted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to clear ride history'
    ]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
