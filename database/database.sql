-- =====================================================
-- Mini Uber Booking System (RideGo) - Database Schema
-- =====================================================

-- Create database
CREATE DATABASE IF NOT EXISTS mini_uber;
USE mini_uber;

-- =====================================================
-- USERS TABLE
-- Stores registered users (passengers and drivers)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    role ENUM('user', 'driver') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- RIDES TABLE
-- Stores all ride bookings made by users
-- =====================================================
CREATE TABLE IF NOT EXISTS rides (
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

-- =====================================================
-- SAMPLE DATA (for testing purposes)
-- =====================================================

-- Insert test users (password: password123)
INSERT INTO users (full_name, email, password, phone, role) VALUES 
('John Doe', 'john@example.com', 'password123', '9876543210', 'user'),
('Jane Smith', 'jane@example.com', 'password123', '9876543211', 'user'),
('Mike Driver', 'mike@example.com', 'password123', '9876543212', 'driver');

-- Insert sample rides for John Doe (user_id = 1)
INSERT INTO rides (user_id, pickup_location, dropoff_location, ride_type, distance, fare, status, booked_at) VALUES 
(1, 'Central Station', 'Airport Terminal 1', 'economy', 15.50, 216.00, 'completed', '2024-01-15 10:30:00'),
(1, 'Downtown Mall', 'Tech Park', 'comfort', 8.20, 197.60, 'completed', '2024-01-20 14:15:00'),
(1, 'City Hospital', 'Residential Complex', 'xl', 12.00, 380.00, 'cancelled', '2024-01-22 09:00:00'),
(2, 'Train Station', 'Convention Center', 'economy', 5.50, 96.00, 'pending', '2024-01-25 11:00:00'),
(2, 'Hotel Grand', 'Stadium', 'comfort', 10.00, 230.00, 'confirmed', '2024-01-26 18:30:00');

-- =====================================================
-- INDEXES FOR PERFORMANCE
-- =====================================================
CREATE INDEX idx_rides_user_id ON rides(user_id);
CREATE INDEX idx_rides_status ON rides(status);
CREATE INDEX idx_users_email ON users(email);
