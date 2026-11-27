# Train Ticket Management System

## Overview
Train Ticket Management System is a comprehensive web-based application for booking and managing train tickets online. The system includes user registration, train search with voice recognition, ticket booking, payment processing, and admin management features.

## Features

### User Features
- **User Registration & Authentication**: Secure user account creation and login
- **Train Search**: Search trains by source, destination, and date
- **Voice Search**: AI-powered voice recognition to search trains hands-free
- **Ticket Booking**: Easy and intuitive ticket booking interface
- **Payment Processing**: Secure payment gateway integration
- **Booking History**: View all past and current bookings
- **Invoice Download**: Download ticket invoices as PDF

### Admin Features
- **Add Trains**: Add new trains to the system
- **Update Trains**: Manage train details and seat availability
- **View Bookings**: Monitor all user bookings
- **System Overview**: Dashboard with statistics and analytics

## Project Structure

```
trainticket/
├── index.php                          # Home page
├── config/
│   └── db.php                         # Database configuration
├── assets/
│   ├── css/
│   │   └── style.css                  # Main CSS styling
│   ├── js/
│   │   ├── main.js                    # General JavaScript functions
│   │   ├── voice.js                   # Voice recognition API
│   │   └── payment.js                 # Payment processing
│   └── images/
│       └── logo.png                   # Logo
├── auth/
│   ├── register.php                   # User registration
│   ├── register_action.php            # Registration processing
│   ├── login.php                      # User login
│   ├── login_action.php               # Login processing
│   └── logout.php                     # Logout
├── user/
│   ├── dashboard.php                  # User dashboard
│   ├── search_train.php               # Train search page
│   ├── train_list.php                 # Available trains list
│   ├── book_ticket.php                # Ticket booking
│   ├── payment.php                    # Payment page
│   ├── payment_success.php            # Payment confirmation
│   ├── booking_history.php            # Booking history
│   └── download_invoice.php           # Invoice download
├── admin/
│   ├── admin_login.php                # Admin authentication
│   ├── admin_dashboard.php            # Admin dashboard
│   ├── add_train.php                  # Add new train
│   ├── update_train.php               # Update train details
│   └── view_bookings.php              # View all bookings
├── invoice/
│   └── invoice_template.php           # Invoice template
├── database/
│   └── tms.sql                        # Database schema
├── includes/
│   ├── header.php                     # Common header
│   ├── footer.php                     # Common footer
│   └── auth_check.php                 # Session validation
└── README.md                          # This file
```

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite
- XAMPP or similar local server

### Setup Steps

1. **Clone/Copy the project** to your htdocs folder:
   ```
   C:\xampp\htdocs\trainticket\
   ```

2. **Create Database**:
   - Open phpMyAdmin
   - Import the database file: `database/tms.sql`
   - Or manually create the database and tables

3. **Configure Database Connection**:
   - Edit `config/db.php`
   - Update database credentials:
     ```php
     $servername = "localhost";
     $username = "root";
     $password = "";
     $database = "train_ticket_system";
     ```

4. **Start XAMPP**:
   - Start Apache and MySQL services

5. **Access the Application**:
   - Navigate to: `http://localhost/trainticket/`

## Usage

### User Registration
1. Click "Register Now" on the home page
2. Fill in all required fields
3. Submit the form
4. Login with your credentials

### Booking a Ticket
1. Login to your account
2. Go to Dashboard or click "Search Trains"
3. Enter departure city, destination, and travel date
4. Select a train from the list
5. Fill in passenger details
6. Proceed to payment
7. Complete payment
8. Receive booking confirmation

### Admin Panel
1. Access admin login at: `/admin/admin_login.php`
2. Use credentials:
   - Email: `admin@trainticket.com`
   - Password: `admin123`
3. Manage trains and view bookings

## Database Schema

### Users Table
- id, name, email, phone, password, role, created_at, updated_at

### Trains Table
- id, train_name, from_city, to_city, departure_time, arrival_time, total_seats, available_seats, price

### Bookings Table
- id, user_id, train_id, booking_date, seats, passenger_name, passenger_email, passenger_phone, total_price, status

### Payments Table
- id, booking_id, amount, payment_method, transaction_id, status

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Voice API**: Web Speech API (built-in browser API)
- **Security**: Password hashing, prepared statements, session management

## Security Features

- Prepared statements for SQL injection prevention
- Password hashing using bcrypt
- Session-based authentication
- CSRF protection ready
- Input validation and sanitization
- Secure payment processing

## Future Enhancements

- Payment gateway integration (Stripe, PayPal)
- Email notifications
- SMS alerts
- User profile management
- Ticket cancellation and refunds
- Advanced analytics
- Mobile app
- Real-time seat tracking

## Support

For technical support, contact: support@trainticket.com

## License

This project is open source and available under the MIT License.

## Author

Train Ticket Management System - 2026
