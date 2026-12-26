# RideGo - Mini Uber Booking System
## Project Report

---

# 1. TITLE PAGE

## RIDEGO: MINI UBER BOOKING SYSTEM

### A Web-Based Ride Booking Application

**Submitted in partial fulfillment of the requirements for the award of degree of**

**[BACHELOR OF COMPUTER APPLICATIONS / B.Sc. Computer Science / BCA]**

---

**Group Members:**

| S.No. | Name | Roll Number | Class-Semester |
|-------|------|-------------|----------------|
| 1. | _________________ | _________________ | _________________ |
| 2. | _________________ | _________________ | _________________ |
| 3. | _________________ | _________________ | _________________ |

---

**College Name:** ________________________________________________

**Supervisor:** ________________________________________________

**Submission Date:** ________________________________________________

---

# 2. DECLARATION

We hereby declare that the project work entitled **"RideGo: Mini Uber Booking System"** submitted by us is a record of genuine work carried out by us under the supervision and guidance of **[Supervisor Name]**, Department of Computer Science, [College Name].

We further declare that this project work is submitted in partial fulfillment of the requirements for the award of degree of [Degree Name] and has not been previously submitted by us for any other examination.

**Date:** _________________

**Place:** _________________

---

**Signature of Students:**

| S.No. | Name | Signature |
|-------|------|-----------|
| 1. | _________________ | _________________ |
| 2. | _________________ | _________________ |
| 3. | _________________ | _________________ |

**Signature of Supervisor:** _____________________________

**[Supervisor Name]**

---

# 3. ACKNOWLEDGEMENT

We would like to express our sincere gratitude and heartfelt thanks to everyone who has contributed to the successful completion of this project.

First and foremost, we are deeply grateful to our supervisor, **[Supervisor Name]**, for their invaluable guidance, constant encouragement, and support throughout the development of this project. Their insights and suggestions have been instrumental in shaping this work.

We are thankful to the Department of Computer Science, [College Name], for providing us with the necessary resources and facilities to complete this project.

We also extend our thanks to our friends and classmates who provided suggestions and feedback during the development phase.

Finally, we acknowledge all the developers whose open-source tools and documentation helped us build this project.

---

# 4. ABSTRACT

RideGo is a web-based mini Uber booking system designed to demonstrate fundamental concepts of full-stack web development. The project allows users to register, login, and book rides by selecting pickup and dropoff locations along with ride type preferences. The system calculates fares dynamically based on distance and selected vehicle category, provides real-time booking status tracking, and maintains complete ride history.

The application uses **PHP (Hypertext Preprocessor)** as the server-side scripting language and **MySQL** as the database management system. The frontend is built using **HTML5, CSS3, and Vanilla JavaScript**, providing a responsive and user-friendly interface. Security features include bcrypt password hashing, prepared statements for SQL injection prevention, session management, and XSS protection using output escaping.

The system demonstrates key web development concepts including user authentication, database operations, AJAX for asynchronous data handling, server-side validation, and responsive design principles.

**Keywords:** Ride Booking, PHP, MySQL, AJAX, Web Development, User Authentication, Database Management

---

# 5. INTRODUCTION

## 5.1 Background

In today's fast-paced world, ride-sharing applications have become an essential part of urban transportation. Companies like Uber and Lyft have revolutionized how people commute by providing convenient, affordable, and reliable transportation services at the tap of a finger.

Understanding the underlying technology and business logic behind such applications is crucial for computer science students. This project, RideGo, serves as a simplified implementation of a ride booking system that demonstrates core web development concepts.

## 5.2 Problem Statement

Traditional taxi booking required manual phone calls, fixed pricing, and limited transparency. Modern ride-sharing applications solve these problems by providing:

- **Real-time booking:** Users can book rides instantly through a web interface
- **Transparent pricing:** Fares are calculated based on distance and displayed upfront
- **Digital records:** All ride history is stored and accessible
- **Status tracking:** Users can track their booking status in real-time

## 5.3 Importance of Database Systems

In web applications, data persistence is crucial. While file handling (as used in traditional C++ applications) can store data locally, database management systems like MySQL provide significant advantages:

- **Structured Data Storage:** Data is organized in tables with defined relationships
- **Concurrent Access:** Multiple users can access data simultaneously
- **Data Integrity:** Foreign key constraints ensure referential integrity
- **Efficient Querying:** SQL allows complex data retrieval with simple syntax
- **Security:** User permissions and encrypted password storage
- **Scalability:** Can handle large volumes of data efficiently

## 5.4 Technology Overview

| Component | Technology | Purpose |
|-----------|------------|---------|
| Frontend | HTML5, CSS3, JavaScript | User interface and interactivity |
| Backend | PHP 8+ | Server-side processing |
| Database | MySQL | Data storage and retrieval |
| Server | Apache (XAMPP) | Web server environment |

---

# 6. OBJECTIVES

The primary objectives of the RideGo project are:

## 6.1 Primary Objectives

1. **User Authentication System**
   - Implement secure user registration with email and password
   - Create login functionality with session management
   - Ensure password security using bcrypt hashing

2. **Ride Booking Functionality**
   - Allow users to select pickup and dropoff locations
   - Provide multiple ride type options (Economy, Comfort, XL)
   - Calculate and display fare based on distance and ride type

3. **Data Management**
   - Store all ride bookings in MySQL database
   - Maintain user profiles with personal information
   - Track ride status (pending, confirmed, completed, cancelled)

4. **User Dashboard**
   - Display ride statistics and summaries
   - Show recent ride history
   - Provide easy navigation to all features

## 6.2 Secondary Objectives

5. **AJAX Integration**
   - Implement asynchronous booking without page reload
   - Provide instant feedback to user actions
   - Enhance user experience with smooth transitions

6. **Security Implementation**
   - Prevent SQL injection using prepared statements
   - Protect against XSS attacks through output escaping
   - Secure sessions with proper initialization and destruction

7. **Responsive Design**
   - Create mobile-friendly interface
   - Ensure compatibility across different browsers
   - Provide consistent user experience

---

# 7. SCOPE OF THE PROJECT

## 7.1 Target Users

The RideGo application is designed for:

- **End Users:** Passengers who want to book rides for transportation
- **College Students:** Learning web development concepts
- **Developers:** Understanding full-stack application architecture

## 7.2 Functional Scope

**Currently Implemented:**
- User registration and login
- Ride booking with fare calculation
- Ride history viewing
- Ride cancellation
- Dashboard with statistics

**Out of Scope:**
- Real-time GPS tracking
- Payment gateway integration
- Driver management system
- Multi-city support

## 7.3 Future Enhancements

The project can be extended with the following features:

1. **Payment Integration:** Add online payment options like Paytm, UPI
2. **Driver Module:** Separate interface for drivers to accept/reject rides
3. **Real-time Tracking:** Integrate Google Maps API for live location tracking
4. **Review System:** Allow users to rate drivers after completion
5. **Admin Panel:** Dashboard for administrators to manage users and rides
6. **Push Notifications:** SMS/Email notifications for booking updates
7. **Promo Codes:** Discount system for new and returning users

---

# 8. SYSTEM REQUIREMENTS

## 8.1 Hardware Requirements

| Component | Minimum | Recommended |
|-----------|---------|-------------|
| Processor | Intel Core i3 / AMD A6 | Intel Core i5 or higher |
| RAM | 2 GB | 4 GB or more |
| Storage | 500 MB free space | 1 GB free space |
| Display | 1024x768 resolution | 1920x1080 resolution |

## 8.2 Software Requirements

### Operating System
- Windows 7/8/10/11
- Linux (Ubuntu, CentOS)
- macOS

### Development Environment
- **Web Server:** Apache (via XAMPP/WAMP/MAMP)
- **PHP Version:** PHP 8.0 or higher
- **Database:** MySQL 5.7+ or MariaDB 10.3+

### Required Software

| Software | Version | Purpose |
|----------|---------|---------|
| XAMPP | Latest | Apache + PHP + MySQL bundle |
| Web Browser | Chrome/Firefox/Edge | Application access |
| Code Editor | VS Code / Sublime | Development |

### Browser Requirements
- Chrome 80+
- Firefox 75+
- Edge 80+
- Safari 13+

## 8.3 Network Requirements

- Localhost access for development
- Internet connection for Google Fonts
- Port 80 for Apache (or 8080 if port 80 is occupied)

---

# 9. PROPOSED SYSTEM / METHODOLOGY

## 9.1 System Overview

RideGo follows a traditional client-server architecture:

```
┌─────────────┐         HTTP Request         ┌─────────────┐
│             │  ──────────────────────────►  │             │
│   Client    │                               │   Apache    │
│  (Browser)  │                               │   Server    │
│             │  ◄──────────────────────────  │             │
└─────────────┘         HTTP Response        └─────────────┘
                                                        │
                                                        ▼
                                                ┌─────────────┐
                                                │    PHP      │
                                                │  Processing │
                                                └─────────────┘
                                                        │
                                                        ▼
                                                ┌─────────────┐
                                                │   MySQL     │
                                                │  Database   │
                                                └─────────────┘
```

## 9.2 Data Flow Diagram

```
User Actions                    PHP Processing                 Database
─────────────                   ───────────────                 ────────

Registration ──► Validate ──► Hash Password ──► INSERT ──► users table
      │              │              │              │
      └──────────────┴──────────────┴──────────────┘

Login ──► Verify Session ──► Check Password ──► SELECT ──► Match User
         │                     │               │
         └─────────────────────┴───────────────┘

Book Ride ──► Calculate Fare ──► INSERT ──► rides table
    │              │
    └──────────────┘ (Server-side recalculation)

View History ──► SELECT ──► Filter by user_id ──► Display rides
```

## 9.3 Flowchart: Booking Process

```
                    ┌──────────────┐
                    │     START     │
                    └──────┬───────┘
                           ▼
                    ┌──────────────┐
                    │  User Login  │
                    │   Check      │
                    └──────┬───────┘
                           │
                    ┌──────▼───────┐
                    │   Valid?     │
                    └──┬───────┬───┘
                       │       │
                  YES  │       │  NO
                       ▼       ▼
               ┌───────────┐  ┌──────────────┐
               │  Open     │  │   Show       │
               │  Dashboard│  │   Login      │
               └─────┬─────┘  │   Error      │
                     │         └──────────────┘
                     ▼
             ┌──────────────┐
             │   Click      │
             │  "Book Ride" │
             └──────┬───────┘
                    ▼
             ┌──────────────┐
             │  Enter Pickup│
             │  & Dropoff   │
             └──────┬───────┘
                    ▼
             ┌──────────────┐
             │  Select Ride │
             │     Type     │
             └──────┬───────┘
                    ▼
             ┌──────────────┐
             │  Enter       │
             │  Distance    │
             └──────┬───────┘
                    ▼
             ┌──────────────┐
             │ Calculate    │
             │    Fare      │
             └──────┬───────┘
                    ▼
             ┌──────────────┐
             │   Confirm    │
             │   Booking    │
             └──────┬───────┘
                    ▼
             ┌──────────────┐
             │  Store in    │
             │   Database   │
             └──────┬───────┘
                    ▼
             ┌──────────────┐
             │    Show      │
             │   Success    │
             └──────┬───────┘
                    ▼
               ┌────────┐
               │  END   │
               └────────┘
```

## 9.4 Database Handling Approach

Unlike file handling where data is stored in text/binary files, MySQL provides:

| File Handling (C++) | MySQL (PHP) |
|---------------------|-------------|
| Sequential file I/O | Structured queries |
| Manual data parsing | Automatic type handling |
| Limited searching | SQL WHERE clauses |
| No relationships | Foreign key constraints |
| Single-user access | Concurrent connections |

### MySQL Operations Used:

```sql
-- INSERT (Create)
INSERT INTO users (name, email, password) VALUES (?, ?, ?);

-- SELECT (Read)
SELECT * FROM rides WHERE user_id = ?;

-- UPDATE (Update)
UPDATE rides SET status = 'cancelled' WHERE id = ?;

-- DELETE (Delete)
DELETE FROM rides WHERE user_id = ?;
```

## 9.5 Use Case Diagram

```
                    ┌─────────────────────────────┐
                    │         RIDEGO              │
                    │    Mini Uber Booking        │
                    └─────────────────────────────┘

    ┌─────────────┐                          ┌─────────────┐
    │   VISITOR   │                          │   SYSTEM    │
    └──────┬──────┘                          └──────┬──────┘
           │                                        │
           │ 1. View Homepage                       │
           │────────────────────────────────────────►│ Homepage
           │                                        │
           │ 2. Register                            │
           │────────────────────────────────────────►│ Create Account
           │                                        │
           │ 3. Login                               │
           │────────────────────────────────────────►│ Authenticate
           │                                        │
           ▼                                        ▼
    ┌──────────────────────────────────────────────────────┐
    │                    REGISTERED USER                   │
    └──────────────────────────────────────────────────────┘
                    │                                    │
                    │ 4. View Dashboard                 │
                    │───────────────────────────────────►│ Statistics
                    │                                    │
                    │ 5. Book Ride                       │
                    │───────────────────────────────────►│ Calculate Fare
                    │                                    │
                    │ 6. View History                    │
                    │───────────────────────────────────►│ List Rides
                    │                                    │
                    │ 7. Cancel Ride                    │
                    │───────────────────────────────────►│ Update Status
                    │                                    │
                    │ 8. Logout                          │
                    │───────────────────────────────────►│ End Session
                    │
                    ▼
```

---

# 10. MODULE DESCRIPTION

The RideGo project is divided into logical modules, each handling specific functionality:

## 10.1 Authentication Module

**File:** `register.php`, `login.php`, `logout.php`

**Description:** Handles user registration, login, and logout operations.

**Features:**
- User registration with validation
- Email format and uniqueness verification
- Password hashing with bcrypt
- Secure login with session creation
- Logout with session destruction

**Functions:**
```php
- validate_email($email)
- password_hash($password, PASSWORD_DEFAULT)
- password_verify($password, $hash)
- session_start()
- session_destroy()
```

## 10.2 Database Module

**File:** `config.php`

**Description:** Manages database connection and configuration.

**Features:**
- Centralized database configuration
- Connection establishment using MySQLi
- Error handling for connection failures
- UTF-8 charset configuration

**Functions:**
```php
- get_db_connection()
- close_db_connection($conn)
```

## 10.3 Dashboard Module

**File:** `dashboard.php`

**Description:** Displays user statistics and quick access to features.

**Features:**
- Welcome message with user name
- Total rides count
- Completed rides statistics
- Recent rides preview
- Quick action buttons

## 10.4 Booking Module

**Files:** `book_ride.php`, `process_booking.php`

**Description:** Handles ride booking functionality.

**Features:**
- Pickup and dropoff location input
- Ride type selection (Economy/Comfort/XL)
- Distance-based fare calculation
- Server-side fare validation
- AJAX submission without page reload

**Fare Calculation:**
```
Fare = (Distance × Rate per km) + Base Fare

Economy: Rs. 12/km + Rs. 30
Comfort: Rs. 18/km + Rs. 50
XL: Rs. 25/km + Rs. 80
```

## 10.5 History Module

**File:** `ride_history.php`

**Description:** Displays all past rides for the user.

**Features:**
- Complete ride history table
- Status indicators (color-coded)
- Sort by date, status, or fare
- Pagination for large lists
- Cancel action for eligible rides

## 10.6 Cancel Module

**File:** `cancel_ride.php`

**Description:** Handles ride cancellation.

**Features:**
- Verify ride ownership
- Check current status (only pending/confirmed can cancel)
- Update status to 'cancelled'
- Confirmation dialog before action

## 10.7 Frontend Module

**Files:** `index.php`, `css/style.css`

**Description:** Public landing page and styling.

**Features:**
- Landing page with features overview
- Responsive navigation
- Hero section with call-to-action
- How-it-works section
- Feature highlights

---

# 11. ALGORITHM / PSEUDOCODE

## 11.1 User Registration Algorithm

```
ALGORITHM: User Registration
INPUT: full_name, email, phone, password
OUTPUT: Success/Error message

BEGIN
    // Get form data
    full_name = POST['full_name']
    email = POST['email']
    phone = POST['phone']
    password = POST['password']

    // Validate inputs
    IF full_name IS EMPTY THEN
        RETURN error: "Name is required"
    END IF

    IF email IS INVALID THEN
        RETURN error: "Invalid email format"
    END IF

    IF phone IS INVALID THEN
        RETURN error: "Invalid phone number"
    END IF

    IF password LENGTH < 6 THEN
        RETURN error: "Password must be at least 6 characters"
    END IF

    // Connect to database
    conn = get_db_connection()

    // Check if email already exists
    query = "SELECT id FROM users WHERE email = ?"
    stmt = mysqli_prepare(conn, query)
    mysqli_stmt_bind_param(stmt, "s", email)
    mysqli_stmt_execute(stmt)
    result = mysqli_stmt_get_result(stmt)

    IF mysqli_num_rows(result) > 0 THEN
        close_db_connection(conn)
        RETURN error: "Email already registered"
    END IF

    // Hash password
    hashed_password = password_hash(password, PASSWORD_DEFAULT)

    // Insert new user
    insert_query = "INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)"
    insert_stmt = mysqli_prepare(conn, insert_query)
    mysqli_stmt_bind_param(insert_stmt, "ssss", full_name, email, phone, hashed_password)

    IF mysqli_stmt_execute(insert_stmt) THEN
        close_db_connection(conn)
        RETURN success: "Registration successful! Please login."
    ELSE
        close_db_connection(conn)
        RETURN error: "Registration failed. Please try again."
    END IF
END
```

## 11.2 User Login Algorithm

```
ALGORITHM: User Login
INPUT: email, password
OUTPUT: Session creation or Error message

BEGIN
    email = POST['email']
    password = POST['password']

    // Validate inputs
    IF email IS EMPTY OR password IS EMPTY THEN
        RETURN error: "Please fill all fields"
    END IF

    // Connect to database
    conn = get_db_connection()

    // Find user by email
    query = "SELECT id, password FROM users WHERE email = ?"
    stmt = mysqli_prepare(conn, query)
    mysqli_stmt_bind_param(stmt, "s", email)
    mysqli_stmt_execute(stmt)
    result = mysqli_stmt_get_result(stmt)

    IF mysqli_num_rows(result) == 0 THEN
        close_db_connection(conn)
        RETURN error: "Invalid email or password"
    END IF

    user = mysqli_fetch_assoc(result)

    // Verify password
    IF password_verify(password, user['password']) THEN
        // Create session
        session_regenerate_id(true)
        $_SESSION['user_id'] = user['id']
        $_SESSION['email'] = email
        close_db_connection(conn)
        RETURN success: redirect to dashboard
    ELSE
        close_db_connection(conn)
        RETURN error: "Invalid email or password"
    END IF
END
```

## 11.3 Fare Calculation Algorithm

```
ALGORITHM: Calculate Fare
INPUT: ride_type, distance
OUTPUT: Calculated fare amount

BEGIN
    // Define rates
    rates = {
        'economy': {base: 30, per_km: 12},
        'comfort': {base: 50, per_km: 18},
        'xl': {base: 80, per_km: 25}
    }

    // Get rate for selected ride type
    rate_info = rates[ride_type]

    // Calculate fare
    fare = (distance * rate_info.per_km) + rate_info.base

    // Round to 2 decimal places
    fare = ROUND(fare, 2)

    RETURN fare
END

// Example:
// Input: ride_type = 'economy', distance = 15
// Output: fare = (15 * 12) + 30 = 210.00
```

## 11.4 Ride Booking Algorithm

```
ALGORITHM: Book Ride
INPUT: user_id, pickup, dropoff, ride_type, distance
OUTPUT: Booking confirmation or Error message

BEGIN
    // Session check
    IF $_SESSION['user_id'] IS NOT SET THEN
        RETURN error: "Please login first"
    END IF

    // Get and validate inputs
    pickup = POST['pickup_location']
    dropoff = POST['dropoff_location']
    ride_type = POST['ride_type']
    distance = POST['distance']
    client_fare = POST['fare']

    IF any field IS EMPTY THEN
        RETURN error: "All fields are required"
    END IF

    // Validate ride type
    valid_types = ['economy', 'comfort', 'xl']
    IF ride_type NOT IN valid_types THEN
        RETURN error: "Invalid ride type"
    END IF

    // Recalculate fare on server (NEVER trust client)
    server_fare = calculate_fare(ride_type, distance)

    // Connect to database
    conn = get_db_connection()

    // Insert ride booking
    query = "INSERT INTO rides (user_id, pickup_location, dropoff_location,
             ride_type, distance, fare, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')"

    stmt = mysqli_prepare(conn, query)
    mysqli_stmt_bind_param(stmt, "isssdd", user_id, pickup, dropoff,
                          ride_type, distance, server_fare)

    IF mysqli_stmt_execute(stmt) THEN
        booking_id = mysqli_insert_id(conn)
        close_db_connection(conn)

        // Return JSON response
        RETURN {
            success: true,
            message: "Ride booked successfully!",
            booking_id: booking_id,
            fare: server_fare
        }
    ELSE
        close_db_connection(conn)
        RETURN {
            success: false,
            message: "Booking failed. Please try again."
        }
    END IF
END
```

## 11.5 Session Guard Algorithm

```
ALGORITHM: Session Guard (for protected pages)
INPUT: None
OUTPUT: Redirect to login if not authenticated

BEGIN
    // Start session
    IF session_status == PHP_SESSION_NONE THEN
        session_start()
    END IF

    // Check if user is logged in
    IF $_SESSION['user_id'] IS NOT SET THEN
        // User not authenticated
        header('Location: login.php')
        exit
    END IF

    // User is authenticated, continue with page
END
```

## 11.6 Ride Cancellation Algorithm

```
ALGORITHM: Cancel Ride
INPUT: ride_id, user_id
OUTPUT: Success/Error message

BEGIN
    // Session check
    IF $_SESSION['user_id'] IS NOT SET THEN
        RETURN error: "Please login first"
    END IF

    ride_id = POST['ride_id']
    user_id = $_SESSION['user_id']

    // Connect to database
    conn = get_db_connection()

    // Verify ride belongs to user
    query = "SELECT status FROM rides WHERE id = ? AND user_id = ?"
    stmt = mysqli_prepare(conn, query)
    mysqli_stmt_bind_param(stmt, "ii", ride_id, user_id)
    mysqli_stmt_execute(stmt)
    result = mysqli_stmt_get_result(stmt)

    IF mysqli_num_rows(result) == 0 THEN
        close_db_connection(conn)
        RETURN error: "Ride not found"
    END IF

    ride = mysqli_fetch_assoc(result)

    // Check if ride can be cancelled
    IF ride['status'] == 'completed' THEN
        close_db_connection(conn)
        RETURN error: "Cannot cancel completed ride"
    END IF

    IF ride['status'] == 'cancelled' THEN
        close_db_connection(conn)
        RETURN error: "Ride is already cancelled"
    END IF

    // Update ride status
    update_query = "UPDATE rides SET status = 'cancelled' WHERE id = ?"
    update_stmt = mysqli_prepare(conn, update_query)
    mysqli_stmt_bind_param(update_stmt, "i", ride_id)

    IF mysqli_stmt_execute(update_stmt) THEN
        close_db_connection(conn)
        RETURN success: "Ride cancelled successfully"
    ELSE
        close_db_connection(conn)
        RETURN error: "Cancellation failed"
    END IF
END
```

---

# REFERENCES

1. **PHP Documentation** - https://www.php.net/docs.php
2. **MySQL Documentation** - https://dev.mysql.com/doc/
3. **XAMPP Installation Guide** - https://www.apachefriends.org/
4. **W3Schools PHP Tutorial** - https://www.w3schools.com/php/
5. **MDN Web Docs (JavaScript)** - https://developer.mozilla.org/en-US/docs/Web/JavaScript

---

# APPENDIX

## A. Database Schema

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
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    booked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## B. Fare Rates

| Ride Type | Rate per km | Base Fare | Example (15 km) |
|-----------|-------------|-----------|-----------------|
| Economy   | Rs. 12      | Rs. 30    | Rs. 210         |
| Comfort   | Rs. 18      | Rs. 50    | Rs. 320         |
| XL        | Rs. 25      | Rs. 80    | Rs. 455         |

## C. Project File Structure

```
ridego/
├── database.sql          # Database schema and sample data
├── config.php            # Database connection configuration
├── index.php             # Landing page (public)
├── register.php          # User registration page
├── login.php             # User login page
├── logout.php            # Logout handler
├── dashboard.php         # User dashboard (protected)
├── book_ride.php         # Book ride form with AJAX (protected)
├── process_booking.php   # AJAX booking processor (protected)
├── ride_history.php      # Ride history table (protected)
├── cancel_ride.php       # AJAX ride canceller (protected)
├── complete_ride.php      # Mark ride as completed (protected)
├── clear_history.php     # Clear ride history (protected)
└── css/
    └── style.css         # Main stylesheet
```

---

**END OF REPORT**
