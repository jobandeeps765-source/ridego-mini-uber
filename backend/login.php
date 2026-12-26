<?php

session_start();

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Initialize variables
$email = '';
$errors = [];

// Step 1: Check if user was just registered (show success message)
$registration_success = isset($_SESSION['registration_success']);
if ($registration_success) {
    unset($_SESSION['registration_success']);
}

// Step 2: Process form submission when POST request is made
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Include database configuration
    require_once 'config.php';

    // Get database connection
    $db = get_db_connection();
$conn = $db;

    // Step 2.1: Get and sanitize form inputs
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Step 2.2: Basic validation
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }

    // Step 2.3: Verify credentials if no basic errors
    if (empty($errors) && $conn) {
        // Use prepared statement to prevent SQL injection
        $sql = "SELECT id, full_name, email, password, phone, role FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Check if user exists
        if (mysqli_num_rows($result) === 1) {
            $user = mysqli_fetch_assoc($result);

            // Verify password (supports hashed and legacy plaintext)
            $stored = $user['password'];
            $is_valid = password_verify($password, $stored) || hash_equals((string)$stored, (string)$password);
            if ($is_valid) {
                if (hash_equals((string)$stored, (string)$password) && !password_get_info($stored)['algo']) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
                    mysqli_stmt_bind_param($upd, 'si', $new_hash, $user['id']);
                    mysqli_stmt_execute($upd);
                    mysqli_stmt_close($upd);
                }
                // Password is correct - create session

                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                // Store user data in session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                // Close database connection
                mysqli_stmt_close($stmt);
                //$db = null;

                // Redirect to dashboard
                header('Location: dashboard.php');
                exit;
            } else {
                // Password is incorrect
                $errors['general'] = 'Invalid email or password';
            }
        } else {
            // User does not exist
            $errors['general'] = 'Invalid email or password';
        }

        mysqli_stmt_close($stmt);
    }

    // Close database connection
    if ($conn) {
        //$db = null;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RideGo</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <!-- Auth Container -->
    <div class="auth-container">
        <div class="auth-card">
            <!-- Auth Header -->
            <div class="auth-header">
                <a href="/" class="auth-logo">
                    <div class="auth-logo-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM5 12h14M5 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </div>
                    RideGo
                </a>
                <h1 class="auth-title">Welcome Back</h1>
                <p class="auth-subtitle">Login to your RideGo account</p>
            </div>

            <!-- Show success message for newly registered users -->
            <?php if ($registration_success): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">&#10003;</span>
                    <span>Registration successful! Please login with your credentials.</span>
                </div>
            <?php endif; ?>

            <!-- Display general error if any -->
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">&#10005;</span>
                    <span><?php echo htmlspecialchars($errors['general']); ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="login.php" id="loginForm" novalidate>
                <!-- Email Field -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                        placeholder="Enter your email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                        autofocus
                    >
                    <?php if (!empty($errors['email'])): ?>
                        <p class="form-error"><?php echo htmlspecialchars($errors['email']); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Password Field -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input <?php echo isset($errors['password']) ? 'error' : ''; ?>"
                        placeholder="Enter your password"
                        required
                    >
                    <?php if (!empty($errors['password'])): ?>
                        <p class="form-error"><?php echo htmlspecialchars($errors['password']); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Login
                </button>
            </form>

            <!-- Auth Footer -->
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Sign up here</a></p>
            </div>
        </div>
    </div>

    <!-- Client-side Validation Script -->
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            let hasError = false;

            // Clear previous errors
            document.querySelectorAll('.form-input').forEach(input => {
                input.classList.remove('error');
            });
            document.querySelectorAll('.form-error').forEach(error => {
                error.remove();
            });

            // Validate Email
            if (!email) {
                showError('email', 'Email is required');
                hasError = true;
            } else {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    showError('email', 'Please enter a valid email address');
                    hasError = true;
                }
            }

            // Validate Password
            if (!password) {
                showError('password', 'Password is required');
                hasError = true;
            }

            if (hasError) {
                e.preventDefault();
            }
        });

        function showError(fieldId, message) {
            const field = document.getElementById(fieldId);
            field.classList.add('error');

            const errorDiv = document.createElement('p');
            errorDiv.className = 'form-error';
            errorDiv.textContent = message;

            field.parentNode.appendChild(errorDiv);
        }
    </script>
</body>
</html>
