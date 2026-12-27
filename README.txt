# PRACTICAL LAB: LOGIN SYSTEM

## Student Information

**Full Name:** Faiza Abdirizak Farah  
**Student ID:** C1230978  
**Class:** CA237  
**Course:** PHP and MySQL  
**Assignment:** Practical Lab – Login System

---

## 1. Project Description

This project is a simple and secure Login System developed using PHP, MySQL, HTML, CSS, JavaScript and AJAX.

The system allows users to register, log in, log out and access protected pages based on their roles.

## 2. Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- AJAX
- PDO
- XAMPP
- phpMyAdmin

## 3. Project Features

1. User registration.
2. Secure password hashing.
3. User login and authentication.
4. Session management.
5. Secure logout functionality.
6. Protected user dashboard.
7. Admin-only access control.
8. 15-minute session timeout.
9. Username database index.
10. Remember username using a 30-day cookie.
11. AJAX-based registration and login.
12. PDO database connection.
13. Prepared SQL statements.

## 4. Database Information

**Database Name:** `login_system`  
**Table Name:** `users`

Table columns:

- `id`
- `username`
- `password`
- `role`
- `created_at`

## 5. Project Folder Structure

```text
Login_System/
│
├── assets/
│   ├── style.css
│   ├── script.js
│   └── faiza-profile.webp.png
│
├── database/
│   └── db.php
│
├── admin.php
├── auth.php
├── auth_action.php
├── dashboard.php
├── login.html
├── logout.php
├── register.html
├── README.txt
└── test_connection.php
```

## 6. How to Run the Project

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Create or import the `login_system` database.
5. Place the project inside the XAMPP `htdocs` folder.
6. Open a web browser.
7. Visit:

`http://localhost/Login_System/login.html`

## 7. Security Features

- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- Prepared SQL statements to help prevent SQL injection.
- Session ID regeneration after login.
- Role-based authorization.
- Session timeout after 15 minutes of inactivity.
- Username cookie stores the username only, not the password.

## 8. References and Acknowledgements

- PHP Official Documentation: https://www.php.net/
- MySQL Documentation: https://dev.mysql.com/doc/
- Assistance: ChatGPT (OpenAI) was used as an AI learning and coding reference.

## 9. Declaration

I developed this practical project as part of my learning and used the references above for guidance. I reviewed and tested the implementation.