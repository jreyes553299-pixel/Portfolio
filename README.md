# Web-Based Portfolio Management System

A dynamic, database-driven portfolio website built with PHP and MySQL.

## Features

- **Public Portfolio**: Display projects and skills dynamically from the database.
- **Admin Dashboard**: Manage (Create, Read, Update, Delete) projects and skills.
- **Authentication**: Secure login system for the administrator.
- **Contact System**: Visitors can send messages, which are stored in the database and viewable by the admin.
- **File Upload**: Upload project images directly from the admin panel.

## Requirements

- Web Server (Apache/Nginx)
- PHP 7.4 or higher
- MySQL Database

## Installation

1.  **Database Setup**
    - Create a new MySQL database (e.g., `portfolio_db`).
    - Import the `database.sql` file into your database (using phpMyAdmin or command line).

2.  **Configuration**
    - Open `config/db.php`.
    - Update the database credentials:
      ```php
      $host = 'localhost';
      $dbname = 'portfolio_db';
      $username = 'root'; // Your DB username
      $password = '';     // Your DB password
      ```

3.  **Admin User Setup**
    - Run the setup script by visiting `http://localhost/Portfolio/setup_admin.php` in your browser.
    - This will create the default admin user:
      - **Username**: `admin`
      - **Password**: `admin123`
    - _Note: Delete `setup_admin.php` after use for security._

4.  **Running the Project**
    - Place the project folder in your local server directory (e.g., `htdocs` for XAMPP).
    - Access the public site: `http://localhost/Portfolio/`
    - Access the admin panel: `http://localhost/Portfolio/login.php`

## Project Structure

- `admin/` - Backend CMS files
- `config/` - Database connection
- `includes/` - Shared header/footer/functions
- `public/` - CSS, JS, and user uploads
- `index.php` - Main frontend page
- `login.php` - Admin login

## License

Open Source.
