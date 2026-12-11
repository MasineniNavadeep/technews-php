TECHNEWS - PHP/MySQL coursework project
========================================

INSTALLATION (XAMPP / Windows)
1. Extract this entire folder to:
   C:\xampp\htdocs\mysite\News_Interface
   The final path must contain:
   C:\xampp\htdocs\mysite\News_Interface\public\index.php
   C:\xampp\htdocs\mysite\News_Interface\public\admin\index.php

2. Start Apache and MySQL in XAMPP.

3. Open http://localhost/phpmyadmin/
   Create/select database: news_interface
   Click SQL, paste all contents of database.sql, then click Go.
   NOTE: This script creates missing tables but does not delete existing data.

4. Open app/config/database.php.
   Default XAMPP settings are:
   host=127.0.0.1, database=news_interface, username=root, password empty.
   Change only if your MySQL credentials differ.

5. Open:
   http://localhost/mysite/News_Interface/public/

6. Register an account, then promote it to admin:
   In phpMyAdmin > news_interface > SQL, run (replace the email):
   UPDATE users SET role='admin' WHERE email='your-email@example.com';

7. Log in, then open:
   http://localhost/mysite/News_Interface/public/admin/

IMPORTANT
- Keep the folder names exactly as shown.
- Do not upload app/config/database.php with real passwords to a public GitHub repository.
- This is a student coursework starter. Test all features locally before submission.
- Passwords are stored using password_hash().
- Admin article actions require an admin account and CSRF tokens.
- Forgot-password email delivery is not configured; the page explains this.
