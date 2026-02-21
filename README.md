# Event Management System

A complete web application for managing events, vendors, and user orders, built with procedural PHP, MySQL, and Vanilla JS/CSS.

## Project Structure
- `index.php`: Landing page.
- `auth_helper.php`: Shared authentication and template logic.
- `db_connect.php`: Database connection.
- `admin_*.php`: Admin module pages.
- `vendor_*.php`: Vendor module pages.
- `user_*.php`: User module pages.
- `style.css`: Global styles.
- `script.js`: Global JS (validations).
- `database.sql`: SQL schema.
- `uploads/`: Directory for product images.

## Setup Instructions

### 1. Database Setup
1. Open your MySQL tool (e.g., phpMyAdmin or MySQL Workbench).
2. Create a database named `event_management`.
3. Import the contents of `database.sql` into this database.
   - Alternatively, the `db_connect.php` file is designed to attempt auto-creating the database if it doesn't exist upon the first visit.

### 2. Configuration
1. Open `db_connect.php`.
2. Update the `$host`, `$username`, and `$password` fields to match your local environment (defaults are localhost/root/'').

### 3. Running the App
1. Place the `event_system` folder in your server's root directory (e.g., `C:/xampp/htdocs/`).
2. Start Apache and MySQL (e.g., from XAMPP Control Panel).
3. Open your browser and navigate to `http://localhost/event_system/index.php`.

## Credentials
- **Admin**: Sign up via `admin_signup.php` on the landing page.
- **User**: Sign up via `user_signup.php` on the landing page.
- **Vendor**: Created by Admin via **Maintain Vendor** in the Admin Dashboard.
  - Default password for new vendors: `123456`

## Features
- **Admin**: User/Vendor CRUD, Membership tracking (Add/Extend/Cancel), Transaction reports.
- **Vendor**: Product CRUD, Order Status updates (Received -> Ready -> Out for Delivery).
- **User**: Category-based vendor filtering, Add to Cart, Checkout, Order Status tracking.
- **Security**: Password hashing (`password_hash`), CSRF-aware (via session), Prepared Statements (via mysqli_real_escape_string and type casting).
- **Validations**: Client-side (JS) and Server-side (PHP) empty field and email format checks.
