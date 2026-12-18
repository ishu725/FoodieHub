# FoodieHub – Online Food Ordering & Restaurant Management System

A PHP + MySQL student portfolio project for local development using XAMPP.

## Included features
- Customer registration, login and profile editing
- Browse menu, search and category filtering
- Food details and session-based shopping cart
- Checkout with Cash on Delivery (demo)
- Order confirmation, order history and status tracking
- Admin dashboard, food management, order status management and customer list
- Contact form stored in MySQL
- Responsive layout for desktop and mobile

## Requirements
- XAMPP (Apache + MySQL)
- PHP 7.4+ (PHP 8+ recommended)
- MySQL / phpMyAdmin
- Web browser

## Installation (Windows / XAMPP)
1. Extract the `FoodieHub` folder.
2. Copy it into `C:\xampp\htdocs\`.
3. Open XAMPP Control Panel and start **Apache** and **MySQL**.
4. Open `http://localhost/phpmyadmin`.
5. Choose **Import**, select `C:\xampp\htdocs\FoodieHub\database.sql`, then click **Import** / **Go**.
   - The SQL file creates the `foodiehub` database and inserts sample menu items.
6. If your MySQL root account has a password, update `$dbpass` in `includes/config.php`.
7. Open `http://localhost/FoodieHub/setup_admin.php` once to create the demo admin account.
8. IMPORTANT: Delete `setup_admin.php` from the project folder after it reports success.
9. Open `http://localhost/FoodieHub/`.

## Demo admin login
- Email: `admin@foodiehub.com`
- Password: `Admin@123`

Change this password / seed a different admin before using the project outside a local demo.

## Customer test
1. Register a new customer account.
2. Open Menu and add one or more items to the cart.
3. Proceed to checkout and place a Cash on Delivery demo order.
4. Open My Orders to track it.
5. Log in as admin in another browser/incognito session and update its status in Admin → Manage Orders.

## Project notes
- Cart is stored in the PHP session; order records and order items are stored in MySQL.
- Delivery fee is ₹40; orders of ₹499 or more have free delivery.
- Online payment gateway, live GPS delivery tracking, email/SMS notifications and production deployment are not included.
- Food image field accepts a local relative path or image URL. The included placeholder image is used by default.
- This is an educational starter project. Before public deployment, add CSRF protection, stricter validation, secure admin password setup, rate limiting, image upload validation, HTTPS and production configuration.

## Main structure
```text
FoodieHub/
  admin/          Admin pages
  assets/css/     Stylesheet
  assets/js/      JavaScript
  assets/img/     Placeholder image
  includes/       Database connection and shared layout
  database.sql    Database schema and sample menu data
  *.php           Customer-facing pages
```


## Food photos (added)
Nine separate food photographs are included in `assets/img/` and are referenced by the seed data in `database.sql`.

### If you already imported the database
1. Open phpMyAdmin and select the `foodiehub` database.
2. Open the **Import** tab.
3. Choose `update_food_images.sql` from this project folder and click **Import**.
4. Refresh the FoodieHub homepage and Menu page.

The SQL update changes only the image paths for the nine sample food rows. It does not delete users or orders.
