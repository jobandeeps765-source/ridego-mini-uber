# RideGo - Viva Questions & Answers

## Comprehensive Interview Preparation Guide

---

# SECTION 1: CONFIGURATION & DATABASE

## Q1. What is the purpose of config.php?

**A:** The `config.php` file handles all database connection configuration for the RideGo application. It:

- Defines database connection constants (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`)
- Provides the `get_db_connection()` function that establishes MySQL connection using MySQLi
- Includes error handling via `error_log()` when connection fails
- Sets UTF-8 charset (`utf8mb4`) for proper character encoding
- Starts PHP session if not already started using `session_status() === PHP_SESSION_NONE`

```php
function get_db_connection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        return false;
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
```

---

## Q2. Why do we use MySQLi procedural style over PDO?

**A:** For this college project, MySQLi procedural style was chosen because:

1. **Gentler learning curve** - Similar to the deprecated `mysql_*` functions
2. **Easy to understand flow** - connect → prepare → execute → get result
3. **Step-by-step debugging** - Each operation is a separate function call
4. **Good for beginners** - Clear, readable code structure
5. **Sufficient for project scope** - MySQLi meets all requirements

---

## Q3. What is the purpose of `mysqli_set_charset($conn, 'utf8mb4')`?

**A:** This function ensures:
- Proper encoding of special characters (like Hindi, Chinese, etc.)
- Prevention of character corruption during data storage/retrieval
- Support for emoji and extended Unicode characters
- Database stores and returns data exactly as intended

---

## Q4. What is the database schema? Explain the relationship.

**A:** The database has two main tables:

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    role ENUM('user', 'driver') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Rides Table
```sql
CREATE TABLE rides (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    pickup_location VARCHAR(200) NOT NULL,
    dropoff_location VARCHAR(200) NOT NULL,
    ride_type ENUM('economy', 'comfort', 'xl') NOT NULL,
    distance DECIMAL(5,2) NOT NULL,
    fare DECIMAL(8,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled'),
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Relationship:** One-to-Many (One user can have many rides, each ride belongs to one user)

---

## Q5. What is the purpose of FOREIGN KEY with ON DELETE CASCADE?

**A:** The foreign key `user_id` references `users(id)` with `ON DELETE CASCADE` means:
- If a user is deleted from the database, ALL their rides are automatically deleted
- Ensures data integrity - no orphaned ride records
- Simplifies cleanup - database handles deletion automatically

---

## Q6. Why are ENUM types used for `role` and `status`?

**A:** ENUM provides:
- **Data validation at database level** - Only allows specified values
- **Storage efficiency** - Stored as integers internally
- **Clarity** - Makes code more readable
- **Integrity** - Prevents invalid data entry

---

# SECTION 2: AUTHENTICATION & SESSION MANAGEMENT

## Q7. What is `session_start()` and why is it used?

**A:** `session_start()` initializes a new session or resumes an existing one:
- Creates a unique session ID stored in a cookie on the browser
- Allows `$_SESSION` superglobal to store/retrieve data
- Enables tracking user state across multiple pages
- Required at the top of every page that needs user data

```php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
```

---

## Q8. What is the session guard pattern? Show the code.

**A:** A session guard protects pages from unauthorized access:

```php
// dashboard.php, ride_history.php, book_ride.php
session_start();

// Step 1: Check if user is logged in (session guard)
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
```

This ensures only logged-in users can access protected pages.

---

## Q9. What is session_regenerate_id(true) and why is it used?

**A:** In `login.php`:
```php
session_regenerate_id(true);
```

**Purpose:** Prevents **session fixation attacks**
- Creates a new session ID after successful login
- The `true` parameter destroys the old session
- Old session data (if any) is invalidated
- Attacker cannot hijack the session using an old ID

---

## Q10. What is the complete login flow?

**A:**
1. User submits email and password via POST
2. Validate inputs (empty checks)
3. Find user by email using prepared statement
4. If user exists, verify password using `password_verify()`
5. If password matches:
   - Regenerate session ID
   - Store user data in `$_SESSION`
   - Redirect to dashboard
6. If any step fails, show error message

---

## Q11. What is password hashing and why is it important?

**A:** Password hashing in `register.php`:
```php
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
```

**Why important:**
- **One-way encryption** - Cannot be reversed to get original password
- **Salt automatically added** - Each password gets unique salt
- **Adaptive** - Algorithm strength increases with hardware
- **Breach protection** - Even if database is stolen, passwords remain secure

---

## Q12. What happens in logout? Explain the complete process.

**A:** In `logout.php`:
```php
// Step 1: Unset all session variables
$_SESSION = [];

// Step 2: Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"]);
}

// Step 3: Destroy the session
session_destroy();

// Step 4: Redirect to login page
header('Location: login.php');
```

**Process:**
1. Clear all session data from memory
2. Delete the session cookie from browser
3. Completely destroy the session
4. Redirect user to login page

---

## Q13. What is the difference between `require` and `require_once`?

**A:**
| Aspect | `require` | `require_once` |
|--------|-----------|----------------|
| Inclusion | Every time | Only once per page load |
| Error | Fatal error | Fatal error |
| Performance | Slightly faster | Prevents duplicate includes |
| Use case | config.php | Shared resources |

In this project, `require_once 'config.php'` is used to:
- Ensure config loads only once
- Prevent multiple database connections
- Avoid "already defined" errors

---

# SECTION 3: FORM VALIDATION

## Q14. What is server-side validation? Show examples from your code.

**A:** Server-side validation in `register.php`:

```php
// Email validation
if (empty($email)) {
    $errors['email'] = 'Email is required';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address';
}

// Phone validation
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors['phone'] = 'Phone number must be exactly 10 digits';
}
```

**Why server-side validation is critical:**
- Client-side JS can be bypassed (disabled/modified)
- AJAX calls can be intercepted and modified
- Only server-side validation is truly secure
- Never trust data from the client

---

## Q15. What is client-side validation? Show the JavaScript code.

**A:** In `register.php` JavaScript section:

```javascript
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();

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

    if (hasError) {
        e.preventDefault();
    }
});
```

**Purpose:** Provides instant feedback without server round-trip

---

## Q16. Why do we need BOTH client-side and server-side validation?

**A:**

| Client-Side | Server-Side |
|-------------|-------------|
| Fast feedback (no page reload) | Security (cannot be bypassed) |
| Better UX | Data integrity |
| Reduces server load | Handles AJAX/SDK requests |
| Can be disabled/bypassed | Always runs |

**Both are essential** - Client for UX, Server for security

---

# SECTION 4: SQL INJECTION PREVENTION

## Q17. What is SQL Injection and how do you prevent it?

**A:** SQL Injection is an attack where malicious SQL code is inserted into queries.

**Prevention using Prepared Statements in your code:**

```php
// UNSAFE (vulnerable to SQL injection):
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

// SAFE (using prepared statements):
$sql = "SELECT id FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
```

**How prepared statements prevent SQL injection:**
- Placeholders (?) are used instead of direct values
- Parameters are sent separately from query
- Database treats parameters as DATA, not executable code
- Even if someone types `'; DROP TABLE users; --` in email field, it becomes just a string

---

## Q18. Explain the prepared statement flow with code.

**A:**
```php
// 1. PREPARE: Create query with placeholders
$sql = "INSERT INTO users (full_name, email, password, phone, role) VALUES (?, ?, ?, ?, 'user')";
$stmt = mysqli_prepare($conn, $sql);

// 2. BIND: Link parameters to placeholders
// 'ssss' means 4 strings (full_name, email, password, phone)
mysqli_stmt_bind_param($stmt, 'ssss', $full_name, $email, $password, $phone);

// 3. EXECUTE: Run the query
mysqli_stmt_execute($stmt);

// 4. GET RESULT (if SELECT query)
$result = mysqli_stmt_get_result($stmt);

// 5. CLOSE: Free resources
mysqli_stmt_close($stmt);
```

---

## Q19. What is `mysqli_stmt_bind_param`? Explain the type string.

**A:** `mysqli_stmt_bind_param($stmt, 'types', $var1, $var2, ...)`

**Type string characters:**
- `i` = integer
- `d` = double (decimal)
- `s` = string
- `b` = blob (binary data)

**Example from `process_booking.php`:**
```php
// 'isssdd' means: integer, string, string, string, double, double
mysqli_stmt_bind_param($stmt, 'isssdd',
    $user_id,           // i (integer)
    $pickup_location,   // s (string)
    $dropoff_location,  // s (string)
    $ride_type,         // s (string)
    $distance,          // d (double)
    $calculated_fare    // d (double)
);
```

---

# SECTION 5: AJAX & ASYNCHRONOUS PROGRAMMING

## Q20. What is AJAX? How is it used in your project?

**A:** AJAX (Asynchronous JavaScript and XML) allows sending/receiving data without page reload.

**In book_ride.php:**
```javascript
const xhr = new XMLHttpRequest();
xhr.open('POST', 'process_booking.php', true);
xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        if (response.success) {
            // Show success message
            document.getElementById('successCard').classList.add('show');
        }
    }
};

xhr.send(data);
```

**Benefits in RideGo:**
- No page reload when booking
- Instant fare calculation
- Better user experience
- Server handles data processing

---

## Q21. What is `XMLHttpRequest` and its ready states?

**A:** `XMLHttpRequest` (XHR) is used for AJAX communication.

**Ready States (0-4):**
| State | Value | Description |
|-------|-------|-------------|
| UNSENT | 0 | Client created, open() not called |
| OPENED | 1 | open() called |
| HEADERS_RECEIVED | 2 | send() called, headers received |
| LOADING | 3 | Downloading response |
| DONE | 4 | Operation complete |

**In our code:**
```javascript
if (xhr.readyState === 4 && xhr.status === 200) {
    // Response is ready (readyState 4)
    // HTTP 200 OK (status 200)
    const response = JSON.parse(xhr.responseText);
}
```

---

## Q22. What is the difference between POST and GET?

**A:**

| Aspect | GET | POST |
|--------|-----|------|
| Data Location | URL parameters | Request body |
| Visibility | Visible in URL | Hidden |
| Size Limit | ~2KB | No practical limit |
| Caching | Can be cached | Not cached |
| Security | Less secure | More secure |
| Use Case | Retrieve data | Submit data |
| Browser Back | Resubmits | No resubmit |

**In our project:**
- Registration/Login: POST (sensitive data)
- AJAX booking: POST (data in body)
- Links: Could use GET

---

# SECTION 6: FARE CALCULATION

## Q23. How is the fare calculated? Explain the formula.

**A:** In `process_booking.php`:

```php
$fares = [
    'economy' => ['rate_per_km' => 12, 'base_fare' => 30],
    'comfort' => ['rate_per_km' => 18, 'base_fare' => 50],
    'xl' => ['rate_per_km' => 25, 'base_fare' => 80]
];

// Fare = (Distance × Rate per km) + Base Fare
$calculated_fare = ($distance * $rate_per_km) + $base_fare;
$calculated_fare = round($calculated_fare, 2);
```

**Example:** 15 km Economy ride
- Fare = (15 × 12) + 30
- Fare = 180 + 30
- Fare = Rs. 210

---

## Q24. Why do we recalculate fare on the server?

**A:** **NEVER trust client-side data!**

In `book_ride.php` (JavaScript):
```javascript
const fare = (distance * ratePerKm) + baseFare;
```

In `process_booking.php` (PHP - Server):
```php
// Recalculate fare on server to prevent tampering
$calculated_fare = ($distance * $rate_per_km) + $base_fare;
```

**Why server-side recalculation is essential:**
1. User can modify JavaScript in browser
2. User can intercept AJAX request and change fare
3. Attacker can use tools like Postman to send custom requests
4. Only server calculation is trustworthy

---

## Q25. What are the fare rates for each ride type?

**A:**

| Ride Type | Rate per km | Base Fare | 15 km Total |
|-----------|-------------|-----------|-------------|
| Economy | Rs. 12 | Rs. 30 | Rs. 210 |
| Comfort | Rs. 18 | Rs. 50 | Rs. 320 |
| XL | Rs. 25 | Rs. 80 | Rs. 455 |

---

# SECTION 7: DATA DISPLAY & OUTPUT ESCAPING

## Q26. What is XSS? How do you prevent it?

**A:** XSS (Cross-Site Scripting) injects malicious scripts into web pages.

**Prevention using `htmlspecialchars()`:**

```php
// UNSAFE (vulnerable to XSS):
echo $_POST['name'];

// SAFE (XSS prevented):
echo htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8');
```

**How it works:**
- `<script>` becomes `&lt;script&gt;`
- `&` becomes `&amp;`
- `"` becomes `&quot;`

**In our code (dashboard.php):**
```php
<div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
<div class="ride-item-route">
    <?php echo htmlspecialchars($ride['pickup_location']); ?>
</div>
```

---

## Q27. Why is output escaping important even for trusted data?

**A:** Even data from your own database should be escaped:
- Data might contain user input that was stored unsafely
- Database encoding might change
- Application might be repurposed
- Defense in depth principle

**Rule:** Always escape when outputting to HTML

---

## Q28. What is `htmlspecialchars()` and its parameters?

**A:**
```php
htmlspecialchars(string, flags, encoding, double_encode)
```

- **ENT_QUOTES** - Convert both single and double quotes
- **'UTF-8'** - Character encoding
- **true** (default) - Encode existing HTML entities

---

# SECTION 8: BOOKING & CANCELLATION

## Q29. Explain the complete booking flow.

**A:**

**Step 1: User fills form (book_ride.php)**
- Enter pickup/dropoff locations
- Enter distance
- Select ride type
- JavaScript calculates and displays fare

**Step 2: User submits form**
- JavaScript validates inputs
- AJAX POST request to `process_booking.php`

**Step 3: Server processes (process_booking.php)**
- Session check (user must be logged in)
- Input validation
- Server-side fare recalculation
- INSERT into database using prepared statement

**Step 4: Response sent**
```json
{
    "success": true,
    "message": "Ride booked successfully!",
    "booking_id": 123,
    "fare": 210.00
}
```

**Step 5: UI updates**
- Success card shown without page reload

---

## Q30. How does ride cancellation work?

**A:** In `cancel_ride.php`:

```php
// Verify ride belongs to user
$sql_check = "SELECT id, status FROM rides WHERE id = ? AND user_id = ?";
$stmt_check = mysqli_prepare($conn, $sql_check);
mysqli_stmt_bind_param($stmt_check, 'ii', $ride_id, $user_id);
mysqli_stmt_execute($stmt_check);
$result_check = mysqli_stmt_get_result($stmt_check);

// Check if ride can be cancelled
if (!in_array($ride['status'], ['pending', 'confirmed'])) {
    echo json_encode([
        'success' => false,
        'message' => 'This ride cannot be cancelled'
    ]);
    exit;
}

// Update status
$sql_update = "UPDATE rides SET status = 'cancelled' WHERE id = ?";
$stmt_update = mysqli_prepare($conn, $sql_update);
mysqli_stmt_bind_param($stmt_update, 'i', $ride_id);
```

**Business Logic:**
- Only `pending` or `confirmed` rides can be cancelled
- `completed` rides cannot be cancelled
- Already `cancelled` rides don't need action

---

## Q31. How does complete_ride work?

**A:** Similar to cancel, but:
- Updates status to `'completed'`
- Can only complete `pending` or `confirmed` rides
- Already `completed` or `cancelled` rides cannot be completed again

---

# SECTION 9: DASHBOARD & STATISTICS

## Q32. How are dashboard statistics calculated?

**A:** In `dashboard.php`:

```php
// Total rides
$sql_total_rides = "SELECT COUNT(*) as total FROM rides WHERE user_id = ?";

// Total spent (excluding cancelled)
$sql_total_spent = "SELECT COALESCE(SUM(fare), 0) as total_spent
                     FROM rides WHERE user_id = ? AND status != 'cancelled'";

// Completed rides
$sql_completed = "SELECT COUNT(*) as completed
                  FROM rides WHERE user_id = ? AND status = 'completed'";
```

**Key SQL functions used:**
- `COUNT(*)` - Counts rows
- `SUM(fare)` - Adds all fare values
- `COALESCE(value, default)` - Returns default if SUM returns NULL
- `WHERE` clauses filter by user and status

---

## Q33. What is the purpose of COALESCE?

**A:**
```php
SELECT COALESCE(SUM(fare), 0) as total_spent
```

**Problem:** If there are no rides, `SUM(fare)` returns NULL
**Solution:** `COALESCE(SUM(fare), 0)` returns 0 if SUM is NULL

This prevents NULL values in the UI display.

---

## Q34. Explain the helper functions in dashboard.php.

**A:**

```php
// Format date for display
function format_date($date_string) {
    $timestamp = strtotime($date_string);
    return date('M j, Y', $timestamp);
}

// Get CSS class for status badge
function get_status_class($status) {
    return 'badge-' . $status;
}

// Get SVG icon for ride type
function get_ride_icon($type) {
    switch ($type) {
        case 'economy':
            return '<svg>...</svg>';
        // ...
    }
}
```

**Benefits:**
- Code reusability
- Separation of concerns
- Easy to maintain
- Cleaner HTML templates

---

# SECTION 10: JAVASCRIPT & DOM MANIPULATION

## Q35. How does JavaScript handle ride type selection?

**A:** In `book_ride.php`:

```javascript
// Ride type selection
document.querySelectorAll('.ride-type-card').forEach(card => {
    card.addEventListener('click', function() {
        // Remove selected class from all cards
        document.querySelectorAll('.ride-type-card').forEach(c => c.classList.remove('selected'));

        // Add selected class to clicked card
        this.classList.add('selected');

        // Update variables
        selectedType = this.dataset.type;
        ratePerKm = parseFloat(this.dataset.rate);
        baseFare = parseFloat(this.dataset.base);

        // Recalculate fare
        calculateFare();
    });
});
```

**Data attributes used:**
```html
<div class="ride-type-card selected" data-type="economy" data-rate="12" data-base="30">
```

---

## Q36. How does real-time fare calculation work?

**A:**

```javascript
// Calculate fare when distance changes
document.getElementById('distance').addEventListener('input', calculateFare);

function calculateFare() {
    const distance = parseFloat(document.getElementById('distance').value) || 0;
    const fare = (distance * ratePerKm) + baseFare;

    document.getElementById('fareAmount').innerHTML = '₹' + fare.toFixed(2);
    document.getElementById('fareBreakdown').innerHTML =
        'Base fare: ₹' + baseFare + ' + Distance: ' + distance + ' km';
}
```

**Trigger:** Every time user types in distance field
**Result:** Fare updates instantly without server call

---

## Q37. How is the booking success displayed without page reload?

**A:**

```javascript
if (response.success) {
    // Update booking details
    document.getElementById('bookingId').textContent = '#' + response.booking_id;
    document.getElementById('detailPickup').textContent = pickup;
    document.getElementById('detailFare').innerHTML = '₹' + response.fare.toFixed(2);

    // Hide form, show success card
    document.getElementById('bookingForm').style.display = 'none';
    document.getElementById('successCard').classList.add('show');
}
```

**CSS for animation:**
```css
.success-card {
    display: none;
}
.success-card.show {
    display: block;
}
```

---

# SECTION 11: SECURITY BEST PRACTICES

## Q38. What security measures are implemented in your project?

**A:**

| Threat | Prevention | Code Example |
|--------|------------|--------------|
| SQL Injection | Prepared Statements | `mysqli_prepare()` |
| XSS | Output Escaping | `htmlspecialchars()` |
| Session Fixation | ID Regeneration | `session_regenerate_id(true)` |
| Session Hijacking | Secure Cookies | `session_destroy()` |
| Password Theft | bcrypt Hashing | `password_hash()` |
| Unauthorized Access | Session Guards | `if (!isset($_SESSION['user_id']))` |
| Data Tampering | Server Validation | Recalculate fare on server |

---

## Q39. Why should we never trust client data?

**A:** Client-side data can be compromised:

1. **JavaScript can be modified** - User can change validation rules
2. **Browser dev tools** - User can edit form values before submit
3. **AJAX requests can be intercepted** - Tools like Burp Suite
4. **cURL/Postman** - Direct HTTP requests without browser
5. **Browser extensions** - Can modify page behavior

**Rule:** Always validate and sanitize on server**

---

## Q40. What is the principle of Defense in Depth?

**A:** Multiple layers of security:

```
Layer 1: Client-side validation (UX only)
Layer 2: Server-side validation (security)
Layer 3: SQL prepared statements (database)
Layer 4: Output escaping (XSS)
Layer 5: Session management (authentication)
Layer 6: Access control (authorization)
```

Even if one layer fails, others provide protection.

---

# SECTION 12: DATABASE OPERATIONS

## Q41. Explain the INSERT operation with prepared statements.

**A:** In `register.php`:

```php
// 1. Prepare the query with placeholders
$sql_insert = "INSERT INTO users (full_name, email, password, phone, role)
               VALUES (?, ?, ?, ?, 'user')";
$stmt_insert = mysqli_prepare($conn, $sql_insert);

// 2. Bind parameters (s = string, s = string, s = string, s = string)
mysqli_stmt_bind_param($stmt_insert, 'ssss',
    $full_name,
    $email,
    $password,
    $phone
);

// 3. Execute
if (mysqli_stmt_execute($stmt_insert)) {
    // Success - redirect to login
    header('Location: login.php');
} else {
    // Failure - show error
    $errors['general'] = 'Registration failed';
}

// 4. Close statement
mysqli_stmt_close($stmt_insert);
```

---

## Q42. Explain the SELECT operation with prepared statements.

**A:** In `login.php`:

```php
// 1. Prepare
$sql = "SELECT id, full_name, email, password, phone, role
        FROM users WHERE email = ?";
$stmt = mysqli_prepare($conn, $sql);

// 2. Bind
mysqli_stmt_bind_param($stmt, 's', $email);

// 3. Execute
mysqli_stmt_execute($stmt);

// 4. Get result
$result = mysqli_stmt_get_result($stmt);

// 5. Check if user exists
if (mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    // User found
}

// 6. Close
mysqli_stmt_close($stmt);
```

---

## Q43. What is the difference between mysqli_fetch_assoc and mysqli_fetch_array?

**A:**

| Function | Returns | Access |
|----------|---------|--------|
| `mysqli_fetch_assoc` | Associative array | `$row['column_name']` |
| `mysqli_fetch_array` | Both arrays | `$row[0]` or `$row['column_name']` |
| `mysqli_fetch_row` | Numeric array | `$row[0]` |

**Recommendation:** Use `mysqli_fetch_assoc()` for clarity and security (no numeric indices to worry about)

---

## Q44. Why should we close database connections and statements?

**A:**
- **Memory management** - Frees up server resources
- **Connection limits** - MySQL has max_connections limit
- **Best practice** - Clean up resources when done
- **Performance** - Prevents resource exhaustion

```php
mysqli_stmt_close($stmt);  // Close prepared statement
mysqli_close($conn);       // Close database connection
```

---

# SECTION 13: PROJECT-SPECIFIC QUESTIONS

## Q45. What is RideGo and what problem does it solve?

**A:** RideGo is a mini Uber booking system - a web application that allows users to:
- Register and login securely
- Book rides by selecting pickup/dropoff locations
- Choose from Economy, Comfort, or XL ride types
- See fare estimates before booking
- View ride history and statistics
- Cancel pending/confirmed rides

**Problem solved:** Provides a digital alternative to traditional taxi booking with transparent pricing and real-time status tracking.

---

## Q46. What technologies are used and why?

**A:**

| Technology | Use Case | Reason |
|-----------|----------|--------|
| PHP 8+ | Backend | Server-side processing, session management |
| MySQLi | Database | Structured data, relationships, security |
| HTML5 | Structure | Semantic markup |
| CSS3 | Styling | Responsive, modern design |
| JavaScript | Interactivity | AJAX, real-time updates |
| XAMPP | Environment | Apache + PHP + MySQL bundle |

---

## Q47. What is the project structure?

**A:**
```
ridego/
├── backend/
│   ├── config.php          # Database configuration
│   ├── register.php        # User registration
│   ├── login.php          # User authentication
│   ├── logout.php         # Session destruction
│   ├── dashboard.php      # User dashboard
│   ├── book_ride.php      # Booking interface
│   ├── process_booking.php # AJAX booking handler
│   ├── ride_history.php   # Ride history
│   ├── cancel_ride.php    # AJAX cancellation
│   └── complete_ride.php  # Mark complete
├── frontend/
│   └── index.php          # Landing page
├── database/
│   └── database.sql       # Schema + sample data
├── css/
│   └── style.css          # Stylesheet
└── README.md              # Documentation
```

---

## Q48. What are the ride statuses and their meanings?

**A:**

| Status | Meaning | Can Cancel? |
|--------|---------|-------------|
| pending | Ride booked, awaiting driver | Yes |
| confirmed | Driver assigned/ride confirmed | Yes |
| completed | Ride finished successfully | No |
| cancelled | Ride cancelled by user | No |

---

## Q49. How does the user avatar work?

**A:** In `dashboard.php`:
```php
// Get first letter of user name for avatar
$avatar_letter = strtoupper(substr($user_name, 0, 1));

// Display in HTML
<div class="user-avatar"><?php echo htmlspecialchars($avatar_letter); ?></div>
```

**Example:** "John Doe" → Shows "J"

---

## Q50. What happens if database connection fails?

**A:** In `config.php`:
```php
function get_db_connection() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        return false;
    }
    return $conn;
}
```

**In process_booking.php:**
```php
if (!$conn) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit;
}
```

---

# SECTION 14: ADVANCED QUESTIONS

## Q51. What is the difference between include, require, include_once, and require_once?

**A:**

| Function | Include Multiple | Error Type | Best Use |
|----------|-----------------|------------|----------|
| `include` | Yes | Warning | Optional files |
| `require` | Yes | Fatal | Required files |
| `include_once` | No | Warning | Optional files |
| `require_once` | No | Fatal | Required files |

**In our project:** `require_once 'config.php'` is used because:
- config.php must be loaded for the app to work
- Should not be included multiple times
- Fatal error if missing

---

## Q52. What is the difference between `header()` and `echo` for output?

**A:**

| header() | echo |
|----------|------|
| Sends HTTP headers | Sends body content |
| Must be before any output | Part of body content |
| `header('Location: url')` redirects | `echo 'Hello'` shows text |
| Used for: redirects, JSON headers | Used for: HTML, text display |

**In our AJAX handlers:**
```php
header('Content-Type: application/json');  // HTTP header
echo json_encode([...]);                   // Response body
```

---

## Q53. What is JSON and why is it used for AJAX responses?

**A:** JSON (JavaScript Object Notation) is a lightweight data format.

**Why JSON:**
- Easy for JavaScript to parse
- Structured data (key-value pairs)
- Language-independent
- Readable format

**Our JSON response:**
```json
{
    "success": true,
    "message": "Ride booked successfully!",
    "booking_id": 123,
    "fare": 210.00
}
```

**JavaScript parsing:**
```javascript
const response = JSON.parse(xhr.responseText);
console.log(response.success);
console.log(response.message);
```

---

## Q54. What is the difference between `$_POST` and `$_SESSION`?

**A:**

| `$_POST` | `$_SESSION` |
|----------|-------------|
| Form data sent to server | Data stored across pages |
| Lost after request | Persists until destroyed |
| User-provided | Server-generated |
| Temporary | Persistent |

**In login.php:**
```php
// From form (temporary, per request)
$email = $_POST['email'];

// In session (persists across pages)
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['full_name'];
```

---

## Q55. What is the difference between `POST` and `GET` methods in AJAX?

**A:**

```javascript
// GET (data in URL)
xhr.open('GET', 'api.php?email=test@test.com', true);
xhr.send();

// POST (data in body)
xhr.open('POST', 'process_booking.php', true);
xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
xhr.send('pickup=' + pickup + '&dropoff=' + dropoff);
```

**In our project:** All AJAX uses POST for:
- Security (data not in URL)
- More data capacity
- Consistent with form handling

---

## Q56. What is the purpose of `intval()` function?

**A:** Converts value to integer safely.

```php
$ride_id = intval($_POST['ride_id'] ?? 0);

// If ride_id is:
// "123" → 123
// "abc" → 0
// "-5" → -5
// "10.5" → 10
```

**In cancel_ride.php:**
```php
$ride_id = intval($_POST['ride_id'] ?? 0);

if ($ride_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ride ID']);
    exit;
}
```

**Benefits:**
- Prevents SQL injection via IDs
- Ensures valid integer values
- Default value if null

---

## Q57. What is the `??` (Null Coalescing) operator?

**A:** Returns left operand if it exists and is not NULL, otherwise returns right operand.

```php
// Without ?? (causes warning if not set)
$email = $_POST['email'];

// With ?? (safe)
$email = $_POST['email'] ?? '';

// More examples
$_POST['name'] ?? 'Guest'     // Returns 'Guest' if name not set
$_SESSION['user'] ?? null     // Returns null if user not set
$array['key'] ?? $default     // Returns $default if key missing
```

**In our code:**
```php
$pickup_location = trim($_POST['pickup_location'] ?? '');
$distance = floatval($_POST['distance'] ?? 0);
```

---

## Q58. What is `trim()` function and why is it used?

**A:** Removes whitespace from beginning and end of string.

```php
$email = "  john@example.com  ";
$clean = trim($email);  // "john@example.com"
```

**Why important:**
- Prevents " john@example.com" being different from "john@example.com"
- Handles accidental spaces in forms
- Cleaner data in database

---

## Q59. What is the difference between `empty()` and `isset()`?

**A:**

| empty() | isset() |
|---------|---------|
| Checks if value is falsy | Checks if variable exists |
| `empty(0)` returns true | `isset(0)` returns true |
| `empty("")` returns true | `isset("")` returns true |
| `empty(null)` returns true | `isset(null)` returns false |

**Usage:**
```php
// isset checks existence
if (isset($_SESSION['user_id'])) { ... }

// empty checks if value is meaningful
if (!empty($email)) { ... }  // Email must have content
```

---

## Q60. What happens when you call `header()` after output?

**A:** PHP will show error: **"Cannot modify header information - headers already sent"

**Common causes:**
```php
// BEFORE header() - causes error
echo "Hello";
header('Location: page.php');

// AFTER header() - correct
header('Location: page.php');
echo "This is wrong";
```

**In our code:**
```php
<?php
// PHP code only - no HTML output
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
// Then HTML starts
?>
<!DOCTYPE html>
```

**Solution:** Ensure `header()` is called before any `echo`, `print`, or HTML output.

---

# FINAL PRACTICAL QUESTIONS

## Q61. Walk me through the complete flow when a user registers.

**A:**

1. **User opens register.php**
   - Session starts
   - Form displayed with empty fields

2. **User fills form and submits**
   - JavaScript validates (client-side)
   - Form POSTs to register.php

3. **Server processes POST**
   - Gets form data with `$_POST`
   - Validates all fields server-side
   - Connects to database

4. **Checks for duplicate email**
   - Prepared SELECT query
   - If exists, show error

5. **Inserts new user**
   - Hashes password
   - Prepared INSERT query
   - Redirects to login on success

6. **User redirected to login**
   - Success message shown
   - User enters credentials

---

## Q62. Walk me through the complete flow when a user books a ride.

**A:**

1. **User logged in, opens book_ride.php**
   - Session guard passes
   - User data from session
   - Form displayed

2. **User enters details**
   - Picks pickup/dropoff
   - Enters distance
   - Selects ride type
   - JavaScript calculates fare preview

3. **User clicks "Confirm Booking"**
   - JavaScript validates
   - AJAX POST to process_booking.php

4. **Server processes (process_booking.php)**
   - Session check
   - POST method check
   - Input validation
   - Fare recalculated (server-side)
   - INSERT into database

5. **Response sent**
   - JSON with success/error
   - AJAX receives response

6. **UI updates**
   - Success card shown
   - No page reload

---

## Q63. What would you improve if you had more time?

**A:**

1. **Driver Module** - Separate interface for drivers
2. **Real-time Tracking** - Google Maps API integration
3. **Payment Gateway** - UPI/Paytm integration
4. **Admin Panel** - Manage users and rides
5. **SMS Notifications** - Twilio integration
6. **Reviews & Ratings** - Driver rating system
7. **Promo Codes** - Discount system
8. **Email Verification** - Account security
9. **Password Reset** - Forgot password feature
10. **Multi-language Support** - Hindi/English toggle

---

## Q64. What did you learn from this project?

**A:**

1. **Full-stack development** - End-to-end web application
2. **Database design** - Tables, relationships, queries
3. **Security** - SQL injection, XSS, session security
4. **AJAX** - Asynchronous data handling
5. **User experience** - Responsive design, instant feedback
6. **Problem-solving** - Debugging, error handling
7. **Best practices** - Code organization, comments
8. **Documentation** - README, Viva preparation

---

## Q65. Any questions for us?

**A (Suggested responses):**

1. "What technologies does your company use for web development?"
2. "What would be my role if I join this team?"
3. "What are the growth opportunities in your organization?"
4. "What projects would I be working on?"
5. "What is the team structure and culture?"

---

# END OF VIVA QUESTIONS
