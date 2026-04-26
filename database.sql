-- Online Mobile Store Database Schema
-- Run this file in phpMyAdmin to initialize the database

CREATE DATABASE IF NOT EXISTS mobile_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mobile_store;

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    ram VARCHAR(50),
    storage VARCHAR(50),
    camera VARCHAR(100),
    battery VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users table (customers who place orders)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Admins table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contacts table
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample mobile products
INSERT INTO products (name, description, price, image, ram, storage, camera, battery) VALUES
('iPhone 15 Pro Max', 'Apple\'s flagship smartphone with A17 Pro chip, titanium design, and advanced camera system.', 1199.00, 'https://images.unsplash.com/photo-1696446701796-da61225697cc?w=400', '8GB', '256GB', '48MP Main + 12MP Ultra Wide + 12MP Telephoto', '4422 mAh'),
('Samsung Galaxy S24 Ultra', 'Premium Android phone with S Pen, 200MP camera, and Galaxy AI features.', 1299.99, 'https://images.unsplash.com/photo-1610945265078-3858a0828671?w=400', '12GB', '256GB', '200MP Main + 50MP Periscope + 10MP Telephoto + 12MP Ultra Wide', '5000 mAh'),
('Google Pixel 8 Pro', 'Google\'s best phone with AI-powered features, amazing camera, and clean Android experience.', 999.00, 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=400', '12GB', '128GB', '50MP Main + 48MP Ultra Wide + 48MP Telephoto', '5050 mAh'),
('OnePlus 12', 'Flagship killer with Snapdragon 8 Gen 3, Hasselblad cameras, and super fast charging.', 799.99, 'https://images.unsplash.com/photo-1678911820864-e2c567c655d7?w=400', '16GB', '256GB', '50MP Main + 48MP Ultra Wide + 64MP Periscope', '5400 mAh'),
('Xiaomi 14 Ultra', 'Photography powerhouse with Leica optics and premium ceramic design.', 1099.00, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400', '16GB', '512GB', '50MP Main + 50MP Ultra Wide + 50MP Telephoto + 50MP Periscope', '5300 mAh'),
('Nothing Phone 2', 'Unique transparent design with Glyph Interface and clean Nothing OS experience.', 699.00, 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=400', '12GB', '256GB', '50MP Main + 50MP Ultra Wide', '4700 mAh'),
('Samsung Galaxy Z Fold 5', 'Cutting-edge foldable phone with large inner screen and multitasking capabilities.', 1799.99, 'https://images.unsplash.com/photo-1667372393119-c8f473882e8e?w=400', '12GB', '256GB', '50MP Main + 12MP Ultra Wide + 10MP Telephoto', '4400 mAh'),
('iPhone 15', 'Great balance of features with Dynamic Island, A16 Bionic, and excellent cameras.', 799.00, 'https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=400', '6GB', '128GB', '48MP Main + 12MP Ultra Wide', '3349 mAh'),
('Google Pixel 8a', 'Affordable Pixel with great camera, AI features, and long software support.', 499.00, 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?w=400', '8GB', '128GB', '64MP Main + 13MP Ultra Wide', '4492 mAh'),
('Samsung Galaxy A55 5G', 'Mid-range champion with great display, performance, and camera for the price.', 449.99, 'https://images.unsplash.com/photo-1610945265078-3858a0828671?w=400', '8GB', '128GB', '50MP Main + 12MP Ultra Wide + 5MP Macro', '5000 mAh');

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

