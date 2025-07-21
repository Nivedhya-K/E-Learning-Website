# E-Learning Platform

A modern e-learning platform built with PHP and MySQL, featuring user authentication, course management, and premium content access.

## Features
- User Registration and Authentication
- Course Exploration and Management
- Premium Content Access
- Payment Integration
- Responsive Design

## Tech Stack
- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP
- Database: MySQL
- Additional: Bootstrap for UI components

## Project Structure
```
E-learning/
├── assets/          # Static files (CSS, JS, images)
├── config/          # Configuration files
├── database/        # Database connection and models
├── includes/        # Reusable PHP components
├── composer.json    # Dependency management
├── index.php        # Entry point
├── login.php        # User authentication
├── register.php     # User registration
├── dashboard.php    # User dashboard
├── courses.php      # Course listing
├── course.php       # Individual course view
└── payment.php      # Payment processing
```

## Setup Instructions
1. Install PHP and MySQL on your system
2. Configure MySQL:
   - Create a new database named 'elearning'
   - Import the database schema from database/schema.sql
   - Update database credentials in config/database.php
3. Start MySQL service
4. Configure PHP:
   - Ensure php_mysql extension is enabled
   - Set upload_max_filesize and post_max_size in php.ini for course uploads
5. Start your PHP server
6. Access the website through your browser

## Database Schema
### Users Table
- id (INT, Primary Key)
- name (VARCHAR)
- email (VARCHAR)
- password (VARCHAR)
- role (VARCHAR)
- created_at (TIMESTAMP)

### Courses Table
- course_id (INT, Primary Key)
- name (VARCHAR)
- description (TEXT)
- price (DECIMAL)
- image (VARCHAR)
- rating (DECIMAL)
- created_at (TIMESTAMP)

### Purchases Table
- id (INT, Primary Key)
- user_id (INT, Foreign Key)
- course_id (INT, Foreign Key)
- purchase_date (TIMESTAMP)
- payment_status (VARCHAR)
