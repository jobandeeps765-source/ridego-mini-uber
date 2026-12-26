<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to book a ride']);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

require_once 'config.php';
$conn = get_db_connection();
if (!$conn) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$user_id = $_SESSION['user_id'];
$pickup_location = trim($_POST['pickup_location'] ?? '');
$dropoff_location = trim($_POST['dropoff_location'] ?? '');
$distance = floatval($_POST['distance'] ?? 0);
$ride_type = trim($_POST['ride_type'] ?? '');
$promo_code = strtoupper(trim($_POST['promo_code'] ?? ''));

if (empty($pickup_location)) { echo json_encode(['success' => false, 'message' => 'Pickup location is required']); exit; }
if (empty($dropoff_location)) { echo json_encode(['success' => false, 'message' => 'Drop-off location is required']); exit; }
if ($distance <= 0 || $distance > 1000) { echo json_encode(['success' => false, 'message' => 'Please enter a valid distance']); exit; }

$valid_ride_types = ['economy', 'comfort', 'xl'];
if (!in_array($ride_type, $valid_ride_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid ride type selected']);
    exit;
}

$fares = [
    'economy' => ['rate_per_km' => 12, 'base_fare' => 30],
    'comfort' => ['rate_per_km' => 18, 'base_fare' => 50],
    'xl'      => ['rate_per_km' => 25, 'base_fare' => 80]
];
$rate_per_km = $fares[$ride_type]['rate_per_km'];
$base_fare = $fares[$ride_type]['base_fare'];
$calculated_fare = ($distance * $rate_per_km) + $base_fare;
$discount = 0;
$applied_promo = null;
if ($promo_code !== '') {
    if ($promo_code === 'RIDEGO10') {
        $discount = round($calculated_fare * 0.10, 2);
        $applied_promo = $promo_code;
    } elseif ($promo_code === 'GREEN20' && $ride_type === 'economy') {
        $discount = round($calculated_fare * 0.20, 2);
        $applied_promo = $promo_code;
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid promo code for selected ride (use RIDEGO10 or GREEN20 for Economy)']);
        exit;
    }
}
$calculated_fare = round(max($calculated_fare - $discount, 0), 2);

$sql = "INSERT INTO rides (user_id, pickup_location, dropoff_location, ride_type, distance, fare, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'isssdd', $user_id, $pickup_location, $dropoff_location, $ride_type, $distance, $calculated_fare);

if (mysqli_stmt_execute($stmt)) {
    $booking_id = mysqli_insert_id($conn);
    echo json_encode([
        'success' => true,
        'message' => 'Ride booked successfully!',
        'booking_id' => $booking_id,
        'fare' => $calculated_fare,
        'discount' => $discount,
        'promo_code' => $applied_promo,
        'ride_code' => 'RG-' . strtoupper(substr(md5($booking_id . '-' . $user_id), 0, 6))
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to book ride. Please try again.']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
