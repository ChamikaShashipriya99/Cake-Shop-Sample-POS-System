# Cake Shop POS (CodeIgniter 3)

## Requirements
- PHP 7.4+
- MySQL/MariaDB
- Apache (XAMPP)

## Setup
1. Set base URL in `application/config/config.php`.
2. Configure DB in `application/config/database.php` (use database `cake_pos`).
3. In phpMyAdmin:
   - Import `database/schema.sql`.
   - Import `database/seed.sql`.
4. Visit `http://localhost/CodeIgniter3/`.
   - Login: `admin@cake.local` / `admin123`.

## Features
- Auth (login/logout)
- Products, Categories, Customers CRUD
- POS: cart, discounts, cash/card/mobile payments
- Inventory deduction with stock checks
- Printable receipt after checkout
- Daily sales report

## Notes
- Change `encryption_key` in `application/config/config.php`.
- Tweak tax rates per product as needed.
