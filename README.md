
# To-Do List Web App (Secure) - PHP + MySQL + Bootstrap

This package is an improved, more secure version of the To-Do app:
- CSRF protection
- Actions use POST (no state changes via GET)
- Session hardening and secure cookie settings
- Security headers (CSP, X-Frame-Options, etc.)
- Prepared statements (PDO) used everywhere
- Minimal brute-force protection on login
- No detailed DB errors shown to end users (errors are logged)

Quick start (XAMPP on Windows)
1. Start Apache and MySQL in XAMPP.
2. Copy the folder to `C:\xampp\htdocs\todo-php-mysql-secure`.
3. Import `init.sql` into phpMyAdmin for database `todo_app`.
4. Copy `config.sample.php` to `config.php` and update DB creds.
5. Visit: http://localhost/todo-php-mysql-secure/login.php
   Demo user: demo@example.com / demopass

Notes:
- For production, serve over HTTPS and set $secure = true in config.php (it auto-detects HTTPS).
- Add additional rate-limiting (IP-based) and email verification for production.
