CREATE DATABASE IF NOT EXISTS jewelry_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jewelry_store;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    userID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) DEFAULT '',
    address TEXT,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    categoryID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE products (
    productID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) NOT NULL,
    categoryID INT NOT NULL,
    featured TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT fk_products_category FOREIGN KEY (categoryID) REFERENCES categories(categoryID) ON DELETE CASCADE
);

CREATE TABLE orders (
    orderID INT AUTO_INCREMENT PRIMARY KEY,
    userID INT NOT NULL,
    orderDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    totalAmount DECIMAL(10, 2) NOT NULL,
    address TEXT NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Pending',
    CONSTRAINT fk_orders_user FOREIGN KEY (userID) REFERENCES users(userID) ON DELETE CASCADE
);

CREATE TABLE order_items (
    itemID INT AUTO_INCREMENT PRIMARY KEY,
    orderID INT NOT NULL,
    productID INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (orderID) REFERENCES orders(orderID) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (productID) REFERENCES products(productID) ON DELETE CASCADE
);

CREATE TABLE posts (
    postID INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    postDate DATE NOT NULL
);

CREATE TABLE messages (
    messageID INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) DEFAULT '',
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    sentAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password, phone, address, role) VALUES
('Store Admin', 'admin@aurum.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0100', '100 Gold Avenue, Suite 1', 'admin'),
('Sara Ahmed', 'customer@aurum.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+1-555-0199', '42 Pearl Street, Apt 4B', 'customer');

INSERT INTO categories (name) VALUES
('Rings'),
('Necklaces'),
('Earrings'),
('Bracelets');
