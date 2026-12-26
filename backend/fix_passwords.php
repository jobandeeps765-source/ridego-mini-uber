<?php
// Fix password hash for all users
require_once 'config.php';

$conn = get_db_connection();
if (!$conn) {
    die("Connection failed");
}

// Generate correct hash
$hash = password_hash('password123', PASSWORD_DEFAULT);
echo "Generated hash: $hash\n";

// Update all users
$sql = "UPDATE users SET password = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $hash);

if (mysqli_stmt_execute($stmt)) {
    echo "All user passwords updated to 'password123'\n";
} else {
    echo "Error: " . mysqli_error($conn) . "\n";
}

// Verify
$sql = "SELECT email FROM users";
$result = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    echo "User: " . $row['email'] . " - OK\n";
}

mysqli_close($conn);
?>
