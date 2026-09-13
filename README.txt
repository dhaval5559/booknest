BOOKNEST / BOOK STORE - UPDATED

IMPORTANT DATABASE FIX
-----------------------
This version is safe to import into an EXISTING bookstore database.
It uses CREATE TABLE IF NOT EXISTS and does not DROP/delete existing users, books or orders.
It also adds the image and stock columns to an older books table when needed.

XAMPP STEPS
-----------
1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/phpmyadmin
3. Select your existing `bookstore` database.
4. Click Import.
5. Select database.sql from this project.
6. Click Go.
7. You should NOT delete the old database.

ADMIN
-----
Register/login with your existing account. To make it admin, run:
UPDATE users SET role='admin' WHERE email='your@email.com';

BOOK COVER
----------
Admin Panel -> Add Book -> Book Cover -> choose JPG/PNG/WEBP -> Save Book.
The upload folder `uploads/books` is included in this ZIP.


UPDATED FEATURES
- Light modern CSS theme
- Cart no longer has Update Cart button; quantity increases by adding the same book again
- Original demo cover images are included in uploads/books/
- Admin order status update is fixed and preserves the current status
- Demo book records in database.sql include cover image paths
