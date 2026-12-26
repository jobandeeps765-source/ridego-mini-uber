<?php
/**
 * RideGo - Mini Uber Booking System
 * Ride History Page (ride_history.php)
 *
 * Displays full ride history with stats and sortable table.
 * Protected page - requires user to be logged in.
 */

// Start session
session_start();

// Step 1: Check if user is logged in (session guard)
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database configuration
require_once 'config.php';

// Get database connection
$conn = get_db_connection();

// Get user data
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Step 2: Get ride statistics

// Total rides count
$sql_total = "SELECT COUNT(*) as total FROM rides WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql_total);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$stats['total_rides'] = mysqli_fetch_assoc($result)['total'] ?? 0;
mysqli_stmt_close($stmt);

// Total spent (excluding cancelled)
$sql_spent = "SELECT COALESCE(SUM(fare), 0) as total_spent FROM rides WHERE user_id = ? AND status != 'cancelled'";
$stmt = mysqli_prepare($conn, $sql_spent);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$stats['total_spent'] = mysqli_fetch_assoc($result)['total_spent'] ?? 0;
mysqli_stmt_close($stmt);

// Completed rides count
$sql_completed = "SELECT COUNT(*) as completed FROM rides WHERE user_id = ? AND status = 'completed'";
$stmt = mysqli_prepare($conn, $sql_completed);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$stats['completed'] = mysqli_fetch_assoc($result)['completed'] ?? 0;
mysqli_stmt_close($stmt);

// Cancelled rides count
$sql_cancelled = "SELECT COUNT(*) as cancelled FROM rides WHERE user_id = ? AND status = 'cancelled'";
$stmt = mysqli_prepare($conn, $sql_cancelled);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$stats['cancelled'] = mysqli_fetch_assoc($result)['cancelled'] ?? 0;
mysqli_stmt_close($stmt);

// Step 3: Get all rides for this user (newest first)
$sql_rides = "SELECT id, pickup_location, dropoff_location, ride_type, distance, fare, status, booked_at 
              FROM rides 
              WHERE user_id = ? 
              ORDER BY booked_at DESC";
$stmt = mysqli_prepare($conn, $sql_rides);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$rides = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rides[] = $row;
}
mysqli_stmt_close($stmt);

// Close database connection
mysqli_close($conn);

// Get first letter of user name for avatar
$avatar_letter = strtoupper(substr($user_name, 0, 1));

// Helper function to format date
function format_date($date_string) {
    $timestamp = strtotime($date_string);
    return date('M j, Y \a\t g:i A', $timestamp);
}

// Helper function to get status badge class
function get_status_class($status) {
    return 'badge-' . $status;
}

// Helper function to get ride type display name
function get_ride_type_name($type) {
    return ucfirst(htmlspecialchars($type));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ride History - RideGo</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="dashboard.php" class="sidebar-brand">
                    <div class="sidebar-brand-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </div>
                    RideGo
                </a>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="sidebar-link">
                    <span class="sidebar-link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"/>
                            <rect x="14" y="3" width="7" height="7"/>
                            <rect x="14" y="14" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/>
                        </svg>
                    </span>
                    <span class="sidebar-link-text">Dashboard</span>
                </a>
                <a href="book_ride.php" class="sidebar-link">
                    <span class="sidebar-link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </span>
                    <span class="sidebar-link-text">Book a Ride</span>
                </a>
                <a href="ride_history.php" class="sidebar-link active">
                    <span class="sidebar-link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12,6 12,12 16,14"/>
                        </svg>
                    </span>
                    <span class="sidebar-link-text">Ride History</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar"><?php echo htmlspecialchars($avatar_letter); ?></div>
                    <div>
                        <div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
                        <div class="user-role"><?php echo htmlspecialchars(ucfirst($_SESSION['user_role'])); ?></div>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-outline btn-block" style="color: white; border-color: rgba(255,255,255,0.3);">
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 class="page-title">Ride History</h1>
                    <p class="page-subtitle">View all your past and current rides</p>
                </div>
                <?php if (!empty($rides)): ?>
                    <button class="btn btn-sm" style="background-color: #ef4444; color: white; border-color: #ef4444;" onclick="clearHistory()">
                        Clear All History
                    </button>
                <?php endif; ?>
            </div>

            <!-- Stats Row -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo number_format($stats['total_rides']); ?></div>
                        <div class="stat-label">Total Rides</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon success">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">&#8377;<?php echo number_format($stats['total_spent'], 2); ?></div>
                        <div class="stat-label">Total Spent</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon info">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22,4 12,14.01 9,11.01"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo number_format($stats['completed']); ?></div>
                        <div class="stat-label">Completed</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background-color: var(--error-light); color: var(--error);">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo number_format($stats['cancelled']); ?></div>
                        <div class="stat-label">Cancelled</div>
                    </div>
                </div>
            </div>

            <!-- Rides Table -->
            <div class="table-container">
                <?php if (empty($rides)): ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12,6 12,12 16,14"/>
                            </svg>
                        </div>
                        <h4 class="empty-state-title">No rides yet</h4>
                        <p class="empty-state-description">You haven't booked any rides. Book your first ride to get started!</p>
                        <a href="book_ride.php" class="btn btn-primary">Book Your First Ride</a>
                    </div>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Route</th>
                                <th>Ride Type</th>
                                <th>Distance</th>
                                <th>Fare</th>
                                <th>Status</th>
                                <th>Booked On</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rides as $ride): ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($ride['id']); ?></strong></td>
                                    <td>
                                        <div style="font-weight: 500;">
                                            <?php echo htmlspecialchars($ride['pickup_location']); ?>
                                        </div>
                                        <div class="text-sm text-muted">
                                            &#8594; <?php echo htmlspecialchars($ride['dropoff_location']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo get_ride_type_name($ride['ride_type']); ?></td>
                                    <td><?php echo htmlspecialchars($ride['distance']); ?> km</td>
                                    <td><strong>&#8377;<?php echo number_format($ride['fare'], 2); ?></strong></td>
                                    <td>
                                        <span class="badge <?php echo get_status_class($ride['status']); ?>">
                                            <?php echo ucfirst(htmlspecialchars($ride['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.875rem;">
                                            <?php echo format_date($ride['booked_at']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($ride['status'] === 'confirmed' || $ride['status'] === 'pending'): ?>
                                            <div style="display: flex; gap: 6px;">
                                                <button class="btn btn-sm btn-primary" onclick="completeRide(<?php echo $ride['id']; ?>)">
                                                    Complete
                                                </button>
                                                <button class="btn btn-sm" style="background-color: #ef4444; color: white; border-color: #ef4444;" onclick="cancelRide(<?php echo $ride['id']; ?>)">
                                                    Cancel
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Cancel & Complete Ride Script -->
    <script>
        function cancelRide(rideId) {
            if (confirm('Are you sure you want to cancel this ride?')) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'cancel_ride.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                alert('Ride cancelled successfully');
                                location.reload();
                            } else {
                                alert(response.message || 'Failed to cancel ride');
                            }
                        } catch (e) {
                            alert('An error occurred');
                        }
                    }
                };

                xhr.send('ride_id=' + rideId);
            }
        }

        function completeRide(rideId) {
            if (confirm('Mark this ride as completed?')) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'complete_ride.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                alert('Ride completed successfully');
                                location.reload();
                            } else {
                                alert(response.message || 'Failed to complete ride');
                            }
                        } catch (e) {
                            alert('An error occurred');
                        }
                    }
                };

                xhr.send('ride_id=' + rideId);
            }
        }

        function clearHistory() {
            if (confirm('Are you sure you want to delete ALL ride history? This cannot be undone.')) {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'clear_history.php', true);
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            if (response.success) {
                                alert(response.message);
                                location.reload();
                            } else {
                                alert(response.message || 'Failed to clear history');
                            }
                        } catch (e) {
                            alert('An error occurred');
                        }
                    }
                };

                xhr.send();
            }
        }
    </script>
</body>
</html>
