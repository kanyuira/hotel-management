Simple Hotel Web App (PHP + MySQL)
==================================

Overview
--------
This is a minimal yet polished hotel booking demo built with PHP, MySQL, HTML, CSS, and JavaScript. It supports:
- Listing rooms from the database
- Viewing room details
- Checking date availability (AJAX)
- Creating bookings and a confirmation page

Project Structure
-----------------
public/
- index.php              Home, lists rooms
- room.php               Room details + booking form
- booking.php            Booking submission handler
- success.php            Booking confirmation page
- api/check-availability.php  JSON API for date availability
- assets/css/styles.css  Styles
- assets/js/app.js       Frontend JS

src/inc/
- config.sample.php      Sample configuration (copy to config.php)
- db.php                 PDO connection + helpers
- layout.php             Shared header/footer

database/
- schema.sql             Tables and sample data

Prerequisites
-------------
- PHP 8.0+ (works with 7.4+, recommended 8.x)
- MySQL 5.7+ or MariaDB 10+
- Web server (XAMPP/WAMP/Laragon/IIS with PHP)

Setup (Windows with XAMPP)
--------------------------
1) Create database
- Start Apache and MySQL from XAMPP Control Panel.
- Open phpMyAdmin: http://localhost/phpmyadmin/
- Create a database named `hotel_management` (utf8mb4 collation).
- Import `database/schema.sql`.

2) Configure app
- Copy `src/inc/config.sample.php` to `src/inc/config.php`.
- Edit DB credentials if needed (for XAMPP usually user: root, empty password).
- If this project is not at web root, set `app.base_url` (e.g., '/hotel/').

3) Place files
- Put the project folder into your web root, e.g.:
  C:\xampp\htdocs\hotel management\
- Access in browser:
  http://localhost/hotel management/

Notes
-----
- Date overlap logic: a booking overlaps if NOT (existing.check_out <= new.check_in OR existing.check_in >= new.check_out).
- All SQL uses prepared statements.
- Images use Unsplash URLs as placeholders.

Troubleshooting
---------------
- 404 on assets: Ensure `app.base_url` is correct in `src/inc/config.php`.
- DB errors: Verify credentials and that `schema.sql` was imported.
- PHP errors: Enable error display in php.ini for development (`display_errors=On`).



