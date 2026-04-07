# CollegeCast Voting System

CollegeCast is a PHP + MySQL web application for managing campus elections with separate admin and voter flows.

## Features

- Voter registration and login.
- Admin-only election and candidate management.
- Automatic election status transitions based on start/end dates.
- Result viewing page for election outcomes.

## Tech Stack

- PHP (mysqli)
- MySQL / MariaDB
- Bootstrap + jQuery

## Local Setup

1. Place this project in your web server root (for example, `htdocs` for XAMPP).
2. Create a MySQL database named `voting`.
3. Import `database/college_cast.sql` into that database.
4. Confirm database credentials in `admin/inc/config.php`.
5. Open the app through your local server (for example, `http://localhost/CollegeCast`).

## Security Notes

- New user passwords are stored using PHP `password_hash`.
- Legacy SHA-1 password records are still accepted once, then automatically upgraded on successful login.
- Login and registration queries use prepared statements to reduce SQL injection risk.

## Project Structure

- `index.php` – public login/signup and election status checks.
- `admin/` – admin dashboard and management pages.
- `voters/` – voter dashboard and voting flow.
- `database/college_cast.sql` – database schema/data dump.

## Disclaimer

This is an educational project and should be reviewed further before production deployment (audit logging, CSRF protection, stricter validation, and session hardening are still recommended).
