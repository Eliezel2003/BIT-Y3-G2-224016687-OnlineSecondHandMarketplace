# ONLINE SECOND-HAND MARKETPLACE

## 1. Project Information

**Project Title:** Online Second-Hand Marketplace

**Student:** Nzigiyimana Eliezel

**Registration Number:** 224016687

**Institution:** University of Rwanda

**Campus:** Huye Campus

**Programme:** Business Information Technology

## 2. Project Description

The Online Second-Hand Marketplace is a web-based application that allows users to buy and sell second-hand products online.

Users can register, log in, publish products, communicate with sellers, and report suspicious products.

Administrators can review reports and manage their status.

## 3. Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- PDO
- JavaScript Fetch API
- JSON
- XAMPP

## 4. Main Features

1. User registration and login.
2. Secure password hashing.
3. User dashboard.
4. Product creation.
5. Product viewing.
6. Product editing.
7. Product deletion.
8. Buyer and seller messaging.
9. Product reporting.
10. Administrator report moderation.
11. Live product search using Fetch API.
12. Database integration using PDO.

## 5. Database Design

Database name: `secondhand_marketplace`

The application contains four main tables:

### Users
Stores user account information.

### Listings
Stores products published by users.

### Messages
Stores communication between buyers and sellers.

### Reports
Stores reports submitted about products.

## 6. Installation Instructions

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into `C:\xampp\htdocs\`.
4. Open phpMyAdmin.
5. Create a database named `secondhand_marketplace`.
6. Import `database/schema.sql`.
7. Import `database/seed.sql` if sample data is required.
8. Configure the database connection in `config/database.php`.

## 7. Database Configuration

Host: `127.0.0.1`

Port: `3307`

Database: `secondhand_marketplace`

Username: `root`

Password: Empty by default, unless configured otherwise.

## 8. How to Run the Project

Open your browser and visit:

`http://localhost/online-secondhand-marketplace/public/`

## 9. Security Features

- Password hashing using `password_hash()`.
- Password verification using `password_verify()`.
- PDO prepared statements.
- HTML output escaping.
- CSRF token verification.
- Session-based authentication.
- Server-side validation.
- Administrator access control.

## 10. Project Folder Structure

```text
online-secondhand-marketplace/
│
├── config/
│   └── database.php
│
├── controllers/
├── models/
├── views/
│
├── includes/
│   └── functions.php
│
├── public/
│   ├── api/
│   │   └── search.php
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── app.js
│   ├── index.php
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── create-listing.php
│   ├── listings.php
│   ├── edit-listing.php
│   ├── delete-listing.php
│   ├── messages.php
│   ├── reports.php
│   └── admin-reports.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── tests/
│
└── README.md
## Project Demonstration Video

**Student:** NZIGIYIMANA ELIEZEL

**Registration Number:** 224016687

**Project:** Online Second-Hand Marketplace

**Demonstration Video:https://drive.google.com/file/d/1gh8kBfJZnhi1CDhV1b_kGoJ55i8U9rAU/view?usp=sharing

```

## 11. Conclusion

The Online Second-Hand Marketplace provides a platform for users to publish second-hand products, communicate with other users, and report suspicious products.

The application demonstrates the use of frontend development, backend programming, database management, asynchronous communication, and web security.

LINK FOR VIDEO: https://drive.google.com/file/d/1gh8kBfJZnhi1CDhV1b_kGoJ55i8U9rAU/view?usp=sharing
