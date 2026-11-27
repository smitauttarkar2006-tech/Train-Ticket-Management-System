-- Train Ticket Management System Database

-- Create database
CREATE DATABASE IF NOT EXISTS train_ticket_system;
USE train_ticket_system;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Trains table
CREATE TABLE IF NOT EXISTS trains (
    id INT PRIMARY KEY AUTO_INCREMENT,
    train_name VARCHAR(100) NOT NULL,
    from_city VARCHAR(50) NOT NULL,
    to_city VARCHAR(50) NOT NULL,
    departure_time TIME NOT NULL,
    arrival_time TIME NOT NULL,
    total_seats INT NOT NULL,
    available_seats INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    train_id INT NOT NULL,
    booking_date DATE NOT NULL,
    seats VARCHAR(255) NOT NULL,
    passenger_name VARCHAR(100) NOT NULL,
    passenger_email VARCHAR(100) NOT NULL,
    passenger_phone VARCHAR(15),
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (train_id) REFERENCES trains(id)
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100),
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id)
);

-- Insert sample admin user
INSERT INTO users (name, email, phone, password, role) VALUES 
('Admin User', 'admin@trainticket.com', '1234567890', '$2y$10$8.1QlXlXXVLPEVQ5m/fCvO1aXGBqWi3eVJv7P1L7v6i4pKGcJmkJO', 'admin');
-- Password: admin123

-- Insert sample trains
INSERT INTO trains (train_name, from_city, to_city, departure_time, arrival_time, total_seats, available_seats, price) VALUES
('Express 101', 'New York', 'Boston', '08:00:00', '14:00:00', 150, 150, 75.00),
('Rapid 202', 'Boston', 'Philadelphia', '10:30:00', '16:30:00', 120, 120, 65.00),
('Premium 303', 'Philadelphia', 'Washington DC', '14:00:00', '20:00:00', 100, 100, 120.00),
('Standard 404', 'New York', 'Philadelphia', '07:30:00', '12:00:00', 200, 200, 55.00),
('Comfort 505', 'Boston', 'Washington DC', '09:00:00', '18:00:00', 180, 180, 95.00);

-- Create indexes for faster queries
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_train_cities ON trains(from_city, to_city);
CREATE INDEX idx_booking_user ON bookings(user_id);
CREATE INDEX idx_booking_train ON bookings(train_id);
CREATE INDEX idx_payment_booking ON payments(booking_id);
