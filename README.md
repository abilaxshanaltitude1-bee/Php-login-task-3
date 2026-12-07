# PHP Login System (Training Task 03)

A procedural PHP and MySQLi user registration and login system built with XAMPP, prepared statements, `password_hash()` / `password_verify()`, and `$_SESSION` access control.

## Features
- User registration with input validation, duplicate username/email checks, and `password_hash()`
- User login with `password_verify()` and `$_SESSION` initialization
- Protected `welcome.php` page that redirects unauthenticated users to `login.php`
- Logout flow (`logout.php`) that unsets and destroys the session and redirects

## How to Set Up and Run Locally (XAMPP)
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin`, create the database (e.g., `phpproject01`), and create the `users` table.
3. Place the project folder inside `C:\xampp\htdocs\php-login-task03\`.
4. Check database credentials in `config.php`.
5. Visit `http://localhost/php-login-task03/register.php` in your browser.

## Screenshots
- Database & `users` table: *(add image path or link)*
- Register page: *(add image path or link)*
- Login page: *(add image path or link)*
- Successful login (`welcome.php`): *(add image path or link)*
- Logout process: *(add image path or link)*

## Screencast Demo
- Video link: *(paste Google Drive or Loom link)*

## Reference Tutorial
- [How To Create A Login System In PHP For Beginners](https://www.youtube.com/watch?v=gCo6JqGMi30)