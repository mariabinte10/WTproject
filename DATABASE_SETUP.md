# Delivery Man database setup

This module uses PHP and MySQLi object-oriented style, following the Week 11 lecture and DBBasic example.

1. Copy the WTproject folder into XAMPP's `htdocs` folder.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `database.sql` once.
4. Open `http://localhost/WTproject/index.php` to view the delivery queue.

The included `db.php` uses the local XAMPP defaults: MySQL user `root` with an empty password. Change these values only to match a local setup. Do not publish real database credentials.

The SQL file contains generic demo customer details. The OTP remains the original browser-side demonstration; after the page accepts it, PHP saves the delivery status with a normal POST form.
