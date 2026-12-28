-- MiniShop database (Sanabel Bakery)
-- Import this file in phpMyAdmin.

CREATE DATABASE minishop CHARACTER SET utf8mb4;
USE minishop;


-- ===== 1. Tables =====

-- Customers and the shop owner
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer'
);

-- Bread, Cakes, Pastries & Cookies
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
);

-- Every product belongs to one category
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(8,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Every order belongs to one user
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address VARCHAR(255) NOT NULL,
  notes TEXT,
  total DECIMAL(8,2) NOT NULL,
  status ENUM('Pending', 'Confirmed', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- The products inside every order
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(8,2) NOT NULL, -- price of one piece on the order day
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Messages from the Contact Us page
CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  message TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- ===== 2. Sample data =====

-- Passwords are made with password_hash() in PHP.
-- Admin password: admin123      Customers password: customer123
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin', 'admin@sanabel.example', '0700000000', '$2y$10$k5MvMFey1rvd0GGixdmj8OeJ6sw0CpflIwRBG4Qwj.2klZ5xoOCsi', 'admin'),
('Sara Ali', 'sara@example.com', '0790000001', '$2y$10$nJ9YOM2L2OsI1yazWQAo9.16wM5MqxXrbxAw6Qm29iORoEXTzmWb2', 'customer'),
('Omar Hasan', 'omar@example.com', '0790000002', '$2y$10$nJ9YOM2L2OsI1yazWQAo9.16wM5MqxXrbxAw6Qm29iORoEXTzmWb2', 'customer'),
('Lina Saleh', 'lina@example.com', '0790000003', '$2y$10$nJ9YOM2L2OsI1yazWQAo9.16wM5MqxXrbxAw6Qm29iORoEXTzmWb2', 'customer');

INSERT INTO categories (name) VALUES
('Bread'),
('Cakes'),
('Pastries & Cookies');

-- The first number is the category: 1 = Bread, 2 = Cakes, 3 = Pastries & Cookies
INSERT INTO products (category_id, name, description, price, stock, image) VALUES
(1, 'Braided Bread', 'Soft white bread, braided by hand and baked until golden.', 1.75, 12, 'braided-bread.jpg'),
(1, 'Seeded Rolls', 'A tray of soft rolls topped with sesame and sunflower seeds.', 1.50, 20, 'seeded-rolls.jpg'),
(1, 'Sesame Bagel', 'A chewy bagel with a crisp crust and plenty of sesame.', 0.60, 30, 'sesame-bagel.jpg'),
(1, 'Soft Pretzel', 'A twisted pretzel, crisp outside and soft inside.', 0.75, 18, 'soft-pretzel.jpg'),
(2, 'Strawberry Cream Cake', 'Light sponge cake with whipped cream and fresh strawberries.', 12.00, 5, 'strawberry-cake.jpg'),
(2, 'Red Velvet Cupcake', 'Red velvet cupcake with a smooth cream cheese topping.', 1.25, 24, 'red-velvet-cupcake.jpg'),
(2, 'Blueberry Muffin', 'A soft muffin full of blueberries with a sugar crust.', 1.00, 16, 'blueberry-muffin.jpg'),
(2, 'Pecan Pie', 'A crisp pie filled with caramel and toasted pecans.', 8.50, 0, 'pecan-pie.jpg'),
(3, 'Butter Croissant', 'Flaky layers made with real butter, baked every morning.', 0.90, 25, 'butter-croissant.jpg'),
(3, 'Raspberry Tart', 'A small tart with vanilla cream and fresh raspberries.', 2.25, 10, 'raspberry-tart.jpg'),
(3, 'Chocolate Crinkle Cookie', 'A soft chocolate cookie rolled in powdered sugar.', 0.50, 40, 'crinkle-cookie.jpg'),
(3, 'Chocolate Chip Cookie', 'A classic cookie with big chocolate chips.', 0.50, 40, 'chocolate-chip-cookie.jpg');

INSERT INTO orders (id, user_id, name, phone, address, notes, total, status, created_at) VALUES
(1001, 4, 'Lina Saleh', '0790000003', 'Garden Street, Amman', '', 5.25, 'Delivered', '2026-12-02 10:30:00'),
(1002, 3, 'Omar Hasan', '0790000002', 'School Street, Amman', '', 8.50, 'Confirmed', '2026-12-15 14:00:00'),
(1003, 2, 'Sara Ali', '0790000001', 'Main Street, Amman', 'Please call before delivery', 19.10, 'Pending', '2026-12-28 09:15:00');

INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1001, 1, 3, 1.75),
(1002, 8, 1, 8.50),
(1003, 5, 1, 12.00),
(1003, 9, 4, 0.90),
(1003, 1, 2, 1.75);

INSERT INTO messages (name, email, message, created_at) VALUES
('Omar Hasan', 'omar@example.com', 'Do you make bread without sugar?', '2026-12-20 12:00:00'),
('Sara Ali', 'sara@example.com', 'Can I order a birthday cake for Friday?', '2026-12-27 18:45:00');
