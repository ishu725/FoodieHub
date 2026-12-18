CREATE DATABASE IF NOT EXISTS foodiehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE foodiehub;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NOT NULL,
 password VARCHAR(255) NOT NULL,
 address TEXT NULL,
 city VARCHAR(100) NULL,
 pincode VARCHAR(20) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS foods (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 category VARCHAR(80) NOT NULL,
 description TEXT,
 price DECIMAL(10,2) NOT NULL,
 image VARCHAR(500) DEFAULT 'assets/img/food-placeholder.svg',
 is_available TINYINT(1) DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 customer_name VARCHAR(120) NOT NULL,
 phone VARCHAR(30) NOT NULL,
 address TEXT NOT NULL,
 city VARCHAR(100) NOT NULL,
 pincode VARCHAR(20) NOT NULL,
 subtotal DECIMAL(10,2) NOT NULL,
 delivery_charge DECIMAL(10,2) NOT NULL,
 total_amount DECIMAL(10,2) NOT NULL,
 payment_method VARCHAR(50) NOT NULL DEFAULT 'Cash on Delivery',
 notes TEXT NULL,
 status ENUM('Placed','Confirmed','Preparing','Out for Delivery','Delivered','Cancelled') NOT NULL DEFAULT 'Placed',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 food_id INT NULL,
 food_name VARCHAR(150) NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 quantity INT NOT NULL,
 CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_order_items_food FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contacts (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL,
 subject VARCHAR(190) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO foods(name,category,description,price,image,is_available) VALUES
('Classic Margherita Pizza','Pizza','Fresh mozzarella, basil and rich tomato sauce.',249,'assets/img/classic-margherita-pizza.jpg',1),
('Farmhouse Pizza','Pizza','Loaded with fresh vegetables and melted cheese.',329,'assets/img/farmhouse-pizza.jpg',1),
('Crispy Veg Burger','Burgers','Crispy vegetable patty with lettuce and house sauce.',149,'assets/img/crispy-veg-burger.jpg',1),
('Paneer Tikka Burger','Burgers','Spiced paneer, crunchy salad and creamy mint sauce.',189,'assets/img/paneer-tikka-burger.jpg',1),
('Hyderabadi Veg Biryani','Biryani','Aromatic basmati rice cooked with vegetables and spices.',229,'assets/img/hyderabadi-veg-biryani.jpg',1),
('Paneer Butter Masala','North Indian','Soft paneer cubes in a rich buttery tomato gravy.',259,'assets/img/paneer-butter-masala.jpg',1),
('Masala Dosa','South Indian','Golden crisp dosa served with chutneys and sambar.',99,'assets/img/masala-dosa.jpg',1),
('Chocolate Brownie','Desserts','Warm chocolate brownie with a fudgy centre.',119,'assets/img/chocolate-brownie.jpg',1),
('Mango Milkshake','Beverages','Creamy mango milkshake made with ripe mangoes.',129,'assets/img/mango-milkshake.jpg',1);

-- Demo admin account:
-- Email: admin@foodiehub.com
-- Password: Admin@123
-- Create the admin password hash with the one-time setup script below.
