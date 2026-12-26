# RideGo - Mini Uber Booking System

A simple ride booking system similar to Uber, built for learning purposes using PHP, MySQL, HTML, CSS, and JavaScript.

## Project Overview

RideGo is a college/academic project designed to demonstrate fundamental web development concepts including:
- User authentication and session management
- Database operations with MySQL
- AJAX for asynchronous data handling
- Server-side validation and security
- Responsive web design

## Tech Stack

| Component | Technology |
|-----------|------------|
| Frontend | HTML5, CSS3, JavaScript (Vanilla) |
| Backend | PHP 8+ |
| Database | MySQL |
| Styling | Custom CSS with Google Fonts |

## Features

- **User Registration & Login** - Secure authentication with bcrypt password hashing
- **Dashboard** - View statistics and recent rides
- **Book Rides** - Select ride type, enter locations and distance, see fare preview
- **Ride History** - View all past rides with status tracking
- **Cancel Rides** - Cancel pending or confirmed rides
- **Responsive Design** - Works on desktop and mobile devices

## Database Schema

### Users Table
```
users
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── full_name (VARCHAR(100), NOT NULL)
├── email (VARCHAR(100), NOT NULL, UNIQUE)
├── password (VARCHAR(255), NOT NULL) - bcrypt hashed
├── phone (VARCHAR(15), NOT NULL)
├── role (ENUM: 'user', 'driver'), DEFAULT: 'user'
└── created_at (TIMESTAMP, DEFAULT: CURRENT_TIMESTAMP)
```

### Rides Table
```
rides
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── user_id (INT, FOREIGN KEY → users.id, ON DELETE CASCADE)
├── pickup_location (VARCHAR(200), NOT NULL)
├── dropoff_location (VARCHAR(200), NOT NULL)
├── ride_type (ENUM: 'economy', 'comfort', 'xl')
├── distance (DECIMAL(5,2), NOT NULL)
├── fare (DECIMAL(8,2), NOT NULL)
├── status (ENUM: 'pending', 'confirmed', 'completed', 'cancelled')
└── booked_at (TIMESTAMP, DEFAULT: CURRENT_TIMESTAMP)

Relationship: users (1) → rides (Many)
```

## Fare Calculation

The fare is calculated using the following formula:

```
Fare = (distance × rate_per_km) + base_fare
```

### Ride Type Rates

| Ride Type | Rate per km | Base Fare | Example (15 km) |
|-----------|-------------|-----------|-----------------|
| Economy   | Rs. 12      | Rs. 30    | Rs. 210         |
| Comfort   | Rs. 18      | Rs. 50    | Rs. 320         |
| XL        | Rs. 25      | Rs. 80    | Rs. 455         |

## AJAX Flow Diagram

```
┌─────────────────────────────────────────────────────────────────────┐
│                        BOOKING FLOW                                  │
└─────────────────────────────────────────────────────────────────────┘

Step 1: User fills the booking form
         │
         ▼
Step 2: JavaScript validates inputs on client side
         │
         ▼
Step 3: User clicks "Confirm Booking"
         │
         ▼
Step 4: XMLHttpRequest opens POST to process_booking.php
         │
         ▼
Step 5: PHP performs server-side validation:
         - Session check (user must be logged in)
         - POST method check
         - Input validation
         - Server-side fare recalculation (NEVER trust client fare)
         │
         ▼
Step 6: PHP inserts booking into database using prepared statement
         │
         ▼
Step 7: PHP returns JSON response:
         {
           "success": true/false,
           "message": "status message",
           "booking_id": 123,
           "fare": 210.00
         }
         │
         ▼
Step 8: JavaScript receives JSON and displays success card
         (No page reload - AJAX behavior)
```

## Security Features

1. **Password Security**
   - Uses `password_hash()` with bcrypt (PASSWORD_DEFAULT)
   - Verification via `password_verify()`

2. **SQL Injection Prevention**
   - All queries use prepared statements (`mysqli_prepare`)
   - `mysqli_stmt_bind_param` for parameter binding

3. **Cross-Site Scripting (XSS) Prevention**
   - All user-generated output sanitized with `htmlspecialchars()`

4. **Session Security**
   - Session guard on all protected pages
   - `session_destroy()` on logout
   - Session ID regeneration on login

5. **Server-Side Validation**
   - All inputs re-validated in PHP (never trust client data)
   - Fare recalculated on server to prevent tampering

## Setup Instructions (XAMPP)

### Step 1: Install XAMPP
1. Download XAMPP from [apachefriends.org](https://www.apachefriends.org/)
2. Install XAMPP with Apache and MySQL modules
3. Start Apache and MySQL from XAMPP Control Panel

### Step 2: Setup Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "Import" tab
3. Select the `database.sql` file from this project
4. Click "Go" to execute

### Step 3: Configure Project
1. Copy the project folder to `C:\xampp\htdocs\ridego\`
2. Open `config.php` and verify database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');        // Your MySQL password if any
   define('DB_NAME', 'mini_uber');
   ```

### Step 4: Access the Application
1. Open browser and go to: `http://localhost/ridego/`
2. Register a new account
3. Login and start booking rides

### Test Credentials (Sample Data)
After importing `database.sql`, you can login with:
- **Email:** john@example.com
- **Password:** password123

## Project Structure

```
ridego/
├── database.sql          # Database schema and sample data
├── config.php            # Database connection configuration
├── index.php             # Landing page (public)
├── register.php         # User registration page
├── login.php            # User login page
├── logout.php           # Logout handler
├── dashboard.php        # User dashboard (protected)
├── book_ride.php        # Book ride form with AJAX (protected)
├── process_booking.php  # AJAX booking processor (protected)
├── ride_history.php     # Ride history table (protected)
├── cancel_ride.php      # AJAX ride canceller (protected)
├── css/
│   └── style.css        # Main stylesheet
└── README.md            # This file
```

## Viva Q&A - Sample Questions & Answers

### Q1. What is RideGo?
**A:** RideGo is a mini Uber booking system - a college project designed to demonstrate full-stack web development using PHP, MySQL, HTML, CSS, and JavaScript. It allows users to register, login, book rides, and view their ride history.

### Q2. How is user data secured?
**A:** User passwords are hashed using bcrypt (`password_hash()`) which is a one-way encryption. When logging in, we use `password_verify()` to compare the entered password with the stored hash. Even if the database is compromised, the actual passwords remain secure.

### Q3. How do you prevent SQL injection?
**A:** We use prepared statements (`mysqli_prepare()`) for all database queries. Instead of concatenating user input directly into SQL queries, we use placeholders (?) and bind parameters (`mysqli_stmt_bind_param()`). This ensures that user input is always treated as data, not executable SQL code.

### Q4. What is the difference between GET and POST methods?
**A:** GET method sends data as URL parameters (visible in address bar), has size limits (~2KB), and is suitable for retrieving data. POST method sends data in the request body (hidden), has no practical size limits, and is suitable for sensitive data like passwords and form submissions. In our project, the booking form uses POST for security.

### Q5. How is the fare calculated?
**A:** The fare formula is: `Fare = (distance × rate_per_km) + base_fare`. The rates depend on ride type:
- Economy: Rs. 12/km + Rs. 30 base
- Comfort: Rs. 18/km + Rs. 50 base
- XL: Rs. 25/km + Rs. 80 base

### Q6. Why do you recalculate the fare on the server?
**A:** We never trust the client-side fare that is sent to the server. A malicious user could modify the JavaScript or intercept the request to change the fare amount. By recalculating on the server using only the distance and ride type sent by the client, we ensure the fare is always calculated correctly.

### Q7. What is AJAX and why is it used in this project?
**A:** AJAX (Asynchronous JavaScript and XML) allows web pages to send and receive data from a server without reloading the page. In our project, when a user books a ride, the form data is sent to `process_booking.php` via XMLHttpRequest, and the server returns a JSON response. The page then updates to show success/failure without a full page reload, providing a better user experience.

### Q8. How do you handle session security?
**A:** Sessions are secured in multiple ways:
1. Every protected page checks if `$_SESSION['user_id']` exists
2. If not logged in, the user is redirected to login.php
3. On logout, `session_destroy()` is called
4. On login, `session_regenerate_id(true)` prevents session fixation attacks

### Q9. What is XSS and how do you prevent it?
**A:** XSS (Cross-Site Scripting) is an attack where malicious scripts are injected into web pages viewed by other users. We prevent this by using `htmlspecialchars()` on all user-generated output before displaying it. This converts characters like `<`, `>`, `&` to their HTML entity equivalents (`&lt;`, `&gt;`, `&amp;`), preventing script execution.

### Q10. What is the relationship between users and rides tables?
**A:** It's a One-to-Many relationship:
- One user can have many rides
- Each ride belongs to one user
- This is implemented using `user_id` as a foreign key in the rides table
- `ON DELETE CASCADE` ensures that when a user is deleted, all their rides are also deleted

### Q11. Why did you choose mysqli procedural style over PDO?
**A:** For a college project focused on learning, mysqli procedural style was chosen because:
1. It has a gentler learning curve for beginners
2. The procedural style is similar to the older mysql_* functions
3. It's easier to understand the flow: connect → prepare → execute → get result
4. The step-by-step nature makes debugging easier for students

### Q12. What is the purpose of the session_start() function?
**A:** `session_start()` initializes a new session or resumes an existing one. It creates a unique session ID stored in a cookie on the user's browser. All subsequent pages that call `session_start()` can access the same session data stored in `$_SESSION`. This allows us to track user login state across multiple pages.

### Q13. How does the cancel ride feature work?
**A:** When a user clicks "Cancel" on a pending or confirmed ride:
1. JavaScript shows a confirmation dialog
2. If confirmed, AJAX request is sent to `cancel_ride.php`
3. Server verifies the ride belongs to the user
4. Server checks the ride status (only pending/confirmed can be cancelled)
5. Server updates status to 'cancelled'
6. Page reloads to show updated status

### Q14. What is the difference between include and require?
**A:** Both include files, but with different error handling:
- `include`: Shows a warning and continues execution if file is not found
- `require`: Shows a fatal error and stops execution if file is not found
- `include_once` / `require_once`: Same as above, but checks if file was already included

In our project, we use `require_once` for config.php because the application cannot function without it.

### Q15. Why is escaping output important?
**A:** Any data that comes from the user (form inputs, URL parameters, database content that may contain user data) must be escaped before being output to HTML. Without escaping, attackers could inject malicious scripts (XSS attacks) or break the HTML structure. `htmlspecialchars()` converts special characters to their HTML entity equivalents, making the output safe.

## Development Roadmap (6 Weeks)

### Week 1: Project Setup & Database
- Setup XAMPP environment
- Create database schema
- Define tables and relationships
- Insert sample data

### Week 2: Authentication System
- Create registration page with validation
- Create login page with session handling
- Implement password hashing
- Create logout functionality

### Week 3: Dashboard & Styling
- Create CSS design system
- Build sidebar navigation
- Create dashboard with statistics
- Add responsive design

### Week 4: Booking Feature
- Create booking form
- Implement ride type selection
- Add fare calculation logic
- Build AJAX booking submission

### Week 5: History & Features
- Create ride history page
- Build sortable table
- Implement cancel functionality
- Add empty states

### Week 6: Testing & Documentation
- Test all pages and features
- Fix bugs and issues
- Create README documentation
- Prepare viva presentation

## License

This project is created for educational purposes. Feel free to use it as a learning resource.

---

**Built with ❤️ for learning purposes**
