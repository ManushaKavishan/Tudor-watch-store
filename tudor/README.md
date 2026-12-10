# TUDOR Watch Store (CS3052 Practical 02)

## Run (XAMPP)
1. Copy this `tudor` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in the XAMPP control panel.
3. Open http://localhost/phpmyadmin -> Import -> choose `database.sql` -> Go.
4. If your MySQL password isn't empty, edit `includes/config.php`.
5. Visit http://localhost/tudor/

## Files
- index.php / new.php / products.php / login.php: pages
- includes/: shared header, footer, DB connection, product query
- css/style.css: external stylesheet (responsive)
- js/main.js: cart alert, form validation, mobile menu
- auth.php: register / login / logout (hashed passwords, prepared statements)
- subscribe.php: newsletter form
- database.sql: tudor_db schema + sample products
