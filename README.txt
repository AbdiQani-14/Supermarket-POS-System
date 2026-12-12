MARKETPRO SUPERMARKET POS — WAMP INSTALLATION

Requirements:
- WAMP Server with Apache, PHP 8+ and MySQL/MariaDB
- A modern browser

INSTALL:
1. Copy the supermarket_pos_system folder to C:\wamp64\www\
2. Start WAMP. Apache and MySQL should be running (green icon).
3. Open http://localhost/phpmyadmin/
4. Create/import database by choosing Import and selecting database.sql.
   The SQL file creates the database named supermarket_pos.
5. Open config.php and set MySQL username/password if yours differ.
   Default WAMP is often user=root and an empty password.
6. Visit http://localhost/supermarket_pos_system/register.php
7. Register the FIRST account. The first registered user becomes Admin.
8. Register later accounts; they become Cashiers.
9. Login at http://localhost/supermarket_pos_system/login.php

IMPORTANT:
- This is a learning/starter project. Review and security-test it before using it in a real shop.
- Forgot password currently generates a local development reset link on screen. For production, connect an SMTP mail provider and email the link.
- Registration is open by design for the starter. For a real deployment, restrict registration to Admin invitations.
- Barcode scanner: most USB scanners act like a keyboard and type the barcode into the POS search field. This starter filters the product list by barcode.
- Set a strong MySQL password and protect config.php before public hosting.
- Use HTTPS on any public deployment.
- Product editing and stock receiving workflows can be extended as needed.
