<?php

session_start();

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Initialize variables for form values and errors
$full_name = $email = $phone = '';
$errors = [];

// Step 2: Process form submission when POST request is made
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Include database configuration
    require_once 'config.php';

    // Get database connection
    $db = get_db_connection();
$conn = $db;

    // Step 2.1: Get and sanitize form inputs
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Step 2.2: Server-side validation

    // Check if all fields are filled
    if (empty($full_name)) {
        $errors['full_name'] = 'Full name is required';
    } elseif (strlen($full_name) < 2) {
        $errors['full_name'] = 'Full name must be at least 2 characters';
    }

    // Email validation
    if (empty($email)) {
        $errors['email'] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address';
    }

    // Phone validation (10 digits)
    if (empty($phone)) {
        $errors['phone'] = 'Phone number is required';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors['phone'] = 'Phone number must be exactly 10 digits';
    }

    // Password validation
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters';
    }

    // Confirm password validation
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match';
    }

    // Step 2.3: Check for duplicate email in database
    if (empty($errors) && $conn) {
        $sql_check = "SELECT id FROM users WHERE email = ?";
        $stmt_check = mysqli_prepare($conn, $sql_check);
        mysqli_stmt_bind_param($stmt_check, 's', $email);
        mysqli_stmt_execute($stmt_check);
        $result_check = mysqli_stmt_get_result($stmt_check);

        if (mysqli_num_rows($result_check) > 0) {
            $errors['email'] = 'This email is already registered';
        }

        mysqli_stmt_close($stmt_check);
    }

    // Step 2.4: Insert new user if no errors
    if (empty($errors) && $conn) {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $sql_insert = "INSERT INTO users (full_name, email, password, phone, role) VALUES (?, ?, ?, ?, 'user')";
        $stmt_insert = mysqli_prepare($conn, $sql_insert);
        mysqli_stmt_bind_param($stmt_insert, 'ssss', $full_name, $email, $password_hash, $phone);

        if (mysqli_stmt_execute($stmt_insert)) {
            // Registration successful - redirect to login with success message
            mysqli_stmt_close($stmt_insert);
            //$db = null;
            $_SESSION['registration_success'] = true;
            header('Location: login.php');
            exit;
        } else {
            $errors['general'] = 'Registration failed. Please try again.';
        }

        mysqli_stmt_close($stmt_insert);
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
    <title>Sign Up - RideGo</title>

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
                <h1 class="auth-title">Create Account</h1>
                <p class="auth-subtitle">Join RideGo and start your journey</p>
            </div>

            <!-- Display general error if any -->
            <?php if (!empty($errors['general'])): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">&#10005;</span>
                    <span><?php echo htmlspecialchars($errors['general']); ?></span>
                </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" action="register.php" id="registerForm" novalidate>
                <!-- Full Name Field -->
                <div class="form-group">
                    <label for="full_name" class="form-label">Full Name</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        class="form-input <?php echo isset($errors['full_name']) ? 'error' : ''; ?>"
                        placeholder="Enter your full name"
                        value="<?php echo htmlspecialchars($full_name); ?>"
                        required
                        minlength="2"
                    >
                    <?php if (!empty($errors['full_name'])): ?>
                        <p class="form-error"><?php echo htmlspecialchars($errors['full_name']); ?></p>
                    <?php endif; ?>
                </div>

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
                    >
                    <?php if (!empty($errors['email'])): ?>
                        <p class="form-error"><?php echo htmlspecialchars($errors['email']); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Phone Field -->
                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class="form-input <?php echo isset($errors['phone']) ? 'error' : ''; ?>"
                        placeholder="Enter 10-digit phone number"
                        value="<?php echo htmlspecialchars($phone); ?>"
                        required
                        pattern="[0-9]{10}"
                        maxlength="10"
                    >
                    <?php if (!empty($errors['phone'])): ?>
                        <p class="form-error"><?php echo htmlspecialchars($errors['phone']); ?></p>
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
                        placeholder="Create a password (min 6 characters)"
                        required
                        minlength="6"
                    >
                    <?php if (!empty($errors['password'])): ?>
                        <p class="form-error"><?php echo htmlspecialchars($errors['password']); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Confirm Password Field -->
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Confirm Password</label>
                    <input
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        class="form-input <?php echo isset($errors['confirm_password']) ? 'error' : ''; ?>"
                        placeholder="Re-enter your password"
                        required
                    >
                    <?php if (!empty($errors['confirm_password'])): ?>
                        <p class="form-error"><?php echo htmlspecialchars($errors['confirm_password']); ?></p>
                    <?php endif; ?>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Create Account
                </button>
            </form>

            <!-- Auth Footer -->
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>

    <!-- Client-side Validation Script -->
    <script>
        // Form validation before submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            // Get form fields
            const fullName = document.getElementById('full_name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            // Clear previous error states
            document.querySelectorAll('.form-input').forEach(input => {
                input.classList.remove('error');
            });
            document.querySelectorAll('.form-error').forEach(error => {
                error.remove();
            });

            let hasError = false;

            // Validate Full Name
            if (fullName.length < 2) {
                showError('full_name', 'Full name must be at least 2 characters');
                hasError = true;
            }

            // Validate Email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showError('email', 'Please enter a valid email address');
                hasError = true;
            }

            // Validate Phone (10 digits only)
            const phoneRegex = /^[0-9]{10}$/;
            if (!phoneRegex.test(phone)) {
                showError('phone', 'Phone number must be exactly 10 digits');
                hasError = true;
            }

            // Validate Password length
            if (password.length < 6) {
                showError('password', 'Password must be at least 6 characters');
                hasError = true;
            }

            // Validate Password match
            if (password !== confirmPassword) {
                showError('confirm_password', 'Passwords do not match');
                hasError = true;
            }

            // Prevent form submission if there are errors
            if (hasError) {
                e.preventDefault();
            }
        });

        // Helper function to show validation errors
        function showError(fieldId, message) {
            const field = document.getElementById(fieldId);
            field.classList.add('error');

            const errorDiv = document.createElement('p');
            errorDiv.className = 'form-error';
            errorDiv.textContent = message;

            field.parentNode.appendChild(errorDiv);
        }

        // Real-time phone number formatting (only digits)
        document.getElementById('phone').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
    </script>
</body>
</html>
