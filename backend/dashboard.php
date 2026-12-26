<?php
/**
 * RideGo - Mini Uber Booking System
 * User Dashboard (dashboard.php)
 *
 * Main dashboard showing user stats, recent rides, and quick actions.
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
$user_email = $_SESSION['user_email'];
$user_role = $_SESSION['user_role'];

// Step 2: Get user statistics

// Count total rides
$sql_total_rides = "SELECT COUNT(*) as total FROM rides WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql_total_rides);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$total_rides = mysqli_fetch_assoc($result)['total'] ?? 0;
mysqli_stmt_close($stmt);

// Calculate total spent (excluding cancelled rides)
$sql_total_spent = "SELECT COALESCE(SUM(fare), 0) as total_spent FROM rides WHERE user_id = ? AND status != 'cancelled'";
$stmt = mysqli_prepare($conn, $sql_total_spent);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$total_spent = mysqli_fetch_assoc($result)['total_spent'] ?? 0;
mysqli_stmt_close($stmt);

// Count completed rides
$sql_completed = "SELECT COUNT(*) as completed FROM rides WHERE user_id = ? AND status = 'completed'";
$stmt = mysqli_prepare($conn, $sql_completed);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$completed_rides = mysqli_fetch_assoc($result)['completed'] ?? 0;
mysqli_stmt_close($stmt);

// Count cancelled rides
$sql_cancelled = "SELECT COUNT(*) as cancelled FROM rides WHERE user_id = ? AND status = 'cancelled'";
$stmt = mysqli_prepare($conn, $sql_cancelled);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$cancelled_rides = mysqli_fetch_assoc($result)['cancelled'] ?? 0;
mysqli_stmt_close($stmt);

// Step 3: Get last 3 recent rides
$sql_recent = "SELECT id, pickup_location, dropoff_location, ride_type, fare, status, booked_at
              FROM rides
              WHERE user_id = ?
              ORDER BY booked_at DESC
              LIMIT 3";
$stmt = mysqli_prepare($conn, $sql_recent);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$recent_rides = [];
while ($row = mysqli_fetch_assoc($result)) {
    $recent_rides[] = $row;
}
mysqli_stmt_close($stmt);

// Close database connection
mysqli_close($conn);

// Get first letter of user name for avatar
$avatar_letter = strtoupper(substr($user_name, 0, 1));

// Helper function to format date
function format_date($date_string) {
    $timestamp = strtotime($date_string);
    return date('M j, Y', $timestamp);
}

// Helper function to get status badge class
function get_status_class($status) {
    return 'badge-' . $status;
}

// Helper function to get ride type icon
function get_ride_icon($type) {
    switch ($type) {
        case 'economy':
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>';
        case 'comfort':
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>';
        case 'xl':
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="22" height="14"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg>';
        default:
            return '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="3" width="15" height="13"/><polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RideGo</title>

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
            <!-- Sidebar Header -->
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

            <!-- Sidebar Navigation -->
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="sidebar-link active">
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
                <a href="ride_history.php" class="sidebar-link">
                    <span class="sidebar-link-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12,6 12,12 16,14"/>
                        </svg>
                    </span>
                    <span class="sidebar-link-text">Ride History</span>
                </a>
            </nav>

            <!-- Sidebar Footer (User Info) -->
            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar"><?php echo htmlspecialchars($avatar_letter); ?></div>
                    <div>
                        <div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
                        <div class="user-role"><?php echo htmlspecialchars(ucfirst($user_role)); ?></div>
                    </div>
                </div>
                <a href="logout.php" class="btn btn-outline btn-block" style="color: white; border-color: rgba(255,255,255,0.3);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16,17 21,12 16,7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
                <p class="page-subtitle">Here's an overview of your ride activity</p>
            </div>

            <div class="alert alert-success" style="margin-bottom:16px;">
                <span class="alert-icon">&#127873;</span>
                <span><strong>New:</strong> Use promo <code>RIDEGO10</code> for 10% off, or <code>GREEN20</code> for 20% off Economy rides.</span>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <!-- Total Rides -->
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo number_format($total_rides); ?></div>
                        <div class="stat-label">Total Rides</div>
                    </div>
                </div>

                <!-- Total Spent -->
                <div class="stat-card">
                    <div class="stat-icon success">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">&#8377;<?php echo number_format($total_spent, 2); ?></div>
                        <div class="stat-label">Total Spent</div>
                    </div>
                </div>

                <!-- Completed Rides -->
                <div class="stat-card">
                    <div class="stat-icon info">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22,4 12,14.01 9,11.01"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value"><?php echo number_format($completed_rides); ?></div>
                        <div class="stat-label">Completed Rides</div>
                    </div>
                </div>

                <!-- User Rating -->
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26 12,2"/>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <div class="stat-value">4.8</div>
                        <div class="stat-label">Your Rating</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="quick-actions">
                    <a href="book_ride.php" class="quick-action-card">
                        <div class="quick-action-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="quick-action-title">Book a New Ride</div>
                            <div class="quick-action-description">Start a new ride booking</div>
                        </div>
                    </a>
                    <a href="ride_history.php" class="quick-action-card">
                        <div class="quick-action-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12,6 12,12 16,14"/>
                            </svg>
                        </div>
                        <div>
                            <div class="quick-action-title">View Ride History</div>
                            <div class="quick-action-description">Check all your past rides</div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Rides -->
            <div class="recent-rides">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <h3 class="card-title">Recent Rides</h3>
                        <a href="ride_history.php" class="btn btn-sm btn-outline">View All</a>
                    </div>

                    <?php if (empty($recent_rides)): ?>
                        <!-- Empty State -->
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <rect x="1" y="3" width="15" height="13"/>
                                    <polygon points="16,8 20,8 23,11 23,16 16,16 16,8"/>
                                    <circle cx="5.5" cy="18.5" r="2.5"/>
                                    <circle cx="18.5" cy="18.5" r="2.5"/>
                                </svg>
                            </div>
                            <h4 class="empty-state-title">No rides yet</h4>
                            <p class="empty-state-description">You haven't booked any rides. Book your first ride to get started!</p>
                            <a href="book_ride.php" class="btn btn-primary">Book Your First Ride</a>
                        </div>
                    <?php else: ?>
                        <div class="rides-list">
                            <?php foreach ($recent_rides as $ride): ?>
                                <div class="ride-item">
                                    <div class="ride-item-icon">
                                        <?php echo get_ride_icon($ride['ride_type']); ?>
                                    </div>
                                    <div class="ride-item-details">
                                        <div class="ride-item-route">
                                            <?php echo htmlspecialchars($ride['pickup_location']); ?>
                                            &rarr;
                                            <?php echo htmlspecialchars($ride['dropoff_location']); ?>
                                        </div>
                                        <div class="ride-item-meta">
                                            <?php echo ucfirst(htmlspecialchars($ride['ride_type'])); ?> &bull;
                                            <?php echo format_date($ride['booked_at']); ?>
                                        </div>
                                    </div>
                                    <div class="ride-item-fare">
                                        &#8377;<?php echo number_format($ride['fare'], 2); ?>
                                    </div>
                                    <div class="ride-item-badge">
                                        <span class="badge <?php echo get_status_class($ride['status']); ?>">
                                            <?php echo ucfirst(htmlspecialchars($ride['status'])); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
