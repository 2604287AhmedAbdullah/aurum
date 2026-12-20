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

INSERT INTO products (name, description, price, stock, image, categoryID, featured) VALUES
('Celeste Diamond Solitaire Ring', '18k yellow gold band crowned with a 1.2ct ethically sourced round-cut diamond.', 1850.00, 8, 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=700&q=80', 1, 1),
('Aurelia Gold Pendant Necklace', 'Hand-forged 22k gold medallion suspended on a delicate diamond-cut cable chain.', 640.00, 15, 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=700&q=80', 2, 1),
('Lumina Freshwater Pearl Drops', 'Lustrous AAA freshwater pearls set beneath solid 14k gold lever-back hooks.', 320.00, 20, 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=700&q=80', 3, 1),
('Seraphina Tennis Bracelet', 'Continuous line of brilliant-cut cubic zirconia stones in sterling silver with rhodium finish.', 490.00, 12, 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=700&q=80', 4, 1),
('Emerald Halo Vintage Ring', 'Deep green Colombian emerald framed by a delicate pave diamond halo in 18k gold.', 1420.00, 6, 'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?auto=format&fit=crop&w=700&q=80', 1, 0),
('Sovereign Signet Ring', 'Polished flat-top 18k solid gold signet ring ready for custom monogram engraving.', 580.00, 14, 'https://images.unsplash.com/photo-1617038220319-276d3cfab638?auto=format&fit=crop&w=700&q=80', 1, 0),
('Venetian Herringbone Chain', 'Fluid 18-inch flat herringbone chain crafted in 14k Italian yellow gold.', 790.00, 10, 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=700&q=80', 2, 0),
('Starlight Sapphire Choker', 'Midnight blue sapphires spaced evenly along a fine white gold chain.', 920.00, 9, 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?auto=format&fit=crop&w=700&q=80', 2, 0),
('Sculpted Gold Hoop Earrings', 'Lightweight hollow-core 18k gold hoops with secure hinged snap closures.', 260.00, 25, 'https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=700&q=80', 3, 0),
('Solstice Diamond Studs', 'Classic four-prong basket studs featuring matched 0.5ct total weight diamonds.', 880.00, 11, 'https://images.unsplash.com/photo-1589128777073-263566ae5e4d?auto=format&fit=crop&w=700&q=80', 3, 0),
('Hammered Heritage Cuff', 'Artisan hand-hammered 18k gold vermeil open cuff with satin interior finish.', 340.00, 18, 'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?auto=format&fit=crop&w=700&q=80', 4, 0),
('Opal & Gold Charm Bangle', 'Stackable hinged gold bangle accented with three iridescent Ethiopian opals.', 415.00, 16, 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=700&q=80', 4, 0);

INSERT INTO posts (title, description, image, postDate) VALUES
('Autumn Gold Atelier Showcase', 'An intimate evening previewing our hand-forged 22k gold capsule inspired by architectural geometry and ancient coin artistry.', 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=900&q=80', '2026-02-14'),
('The Art of Ethically Sourced Diamonds', 'Go behind the bench with our master gemologists to see how every stone is graded, traced from mine to studio, and hand-set under magnification.', 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=80', '2026-03-08'),
('Bridal Lookbook: Timeless Solitaires', 'Explore delicate platinum bands, cathedral settings, and bespoke engraving options crafted for modern ceremonies.', 'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?auto=format&fit=crop&w=900&q=80', '2026-04-19'),
('Pearl Harvesting & Care Guide', 'How to clean, store, and preserve the natural nacre luster of freshwater and Akoya pearl pieces for generations.', 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=900&q=80', '2026-05-22'),
('Layering Chains Like a Stylist', 'Our guide to mixing textures, pendant weights, and 16-to-22-inch lengths without tangling.', 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=900&q=80', '2026-07-11'),
('Winter Gala High-Jewelry Exhibition', 'Highlights from our annual showroom exhibition featuring emerald suites, cuff bracelets, and bespoke sapphire chokers.', 'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?auto=format&fit=crop&w=900&q=80', '2026-10-05');

INSERT INTO messages (name, email, phone, subject, message) VALUES
('Nadia Khan', 'nadia@example.com', '+1-555-0144', 'Custom Ring Sizing', 'Hello, can the Celeste Diamond Solitaire Ring be resized to a 5.5 before shipping?');
