# TECHNEWS – PHP/MySQL News Portal

A student web development project created as part of the Web Technologies coursework at Chanakya University.

## Project Overview

TechNews is a simple news portal where users can browse and search for articles. Registered users can log in, while administrators can manage news articles through an admin dashboard.

## Technologies Used

- HTML5
- CSS3
- Bootstrap
- PHP
- MySQL
- XAMPP
- Visual Studio Code

## Main Features

### User Section
- News homepage
- Article reading page
- News search
- User registration
- User login and logout
- User profile

### Admin Section
- Admin dashboard
- Add news articles
- View articles
- Edit articles
- Delete articles

## Installation (XAMPP / Windows)

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Place the project folder inside:

   `C:\xampp\htdocs\mysite\Technews_php`

4. Open phpMyAdmin:

   `http://localhost/phpmyadmin/`

5. Select the `news_interface` database and import `database.sql`.
6. Check the database settings in `app/config/database.php`.
7. Open the project in your browser:

   `http://localhost/mysite/Technews_php/public/`

## Admin Setup

1. Register an account through the website.
2. Open phpMyAdmin and select `news_interface`.
3. Open the SQL tab and run the following query, replacing the email with your registered email:

   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`

4. Log in again and visit:

   `http://localhost/mysite/Technews_php/public/admin/`

## Project Structure

```text
Technews_php/
├── app/
│   ├── config/
│   └── views/
├── public/
│   ├── admin/
│   ├── assets/
│   ├── uploads/
│   └── PHP pages
├── database.sql
├── README.md
└── .gitignore
```

## Security Notes

- User passwords are stored using password hashing.
- Admin article actions require administrator access.
- CSRF tokens are used for protected actions.
- Database credentials should not be published in a public repository.

## Author

**Navadeep**  
Chanakya University  
Web Technologies Coursework Project

## Project Status

The main website, user registration, login and article management operations have been tested locally. Other coursework requirements should be checked separately before final submission.