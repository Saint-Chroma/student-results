# Student Result Management System

## Description
A web-based Student Result Management System built with XHTML, CSS, JavaScript, and PHP. The system allows an administrator to securely log in and manage student results including adding and viewing results with automatic grade calculation.

## Technologies Used
- XHTML 1.0 Strict
- CSS3
- JavaScript (Client-side form validation)
- PHP (Server-side logic and security)
- JSON (Flat-file data storage)

## Note on Database
This system was designed with MySQL in mind following the course requirements. However, due to a port conflict issue with the local XAMPP MySQL installation, JSON flat-file storage was used as an alternative. All security principles taught in class are fully implemented.

## Security Features Implemented
- Password Hashing using PHP `password_hash()` and `password_verify()` (Bcrypt)
- Session Management with `session_regenerate_id()` to prevent Session Fixation
- CSRF Token Protection on all forms
- XSS Prevention using `htmlspecialchars()` on all output
- Server-side and client-side form validation

## System Features
- Secure Admin Login and Logout
- Add Student Results (Name, Course, Marks)
- Automatic Grade Calculation (A, B, C, D, F)
- View all Student Results in a table
- Protected pages — only logged in admin can access dashboard

## Default Login Credentials
- **Username:** admin
- **Password:** password

## How to Run
1. Install XAMPP
2. Copy the `student-results` folder to `C:\xampp\htdocs\`
3. Start Apache in XAMPP Control Panel
4. Open browser and go to `http://localhost/student-results/`
5. Login with the credentials above

## Author
- **Name:** Francis Richard Francis
- **Registration Number:** 14323005/T.24
- **Course:** CSS 221 - Introduction to Web Programming
- **Institution:** Mzumbe University