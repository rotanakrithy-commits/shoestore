-- ShoeStore Secure Portal Database Setup
CREATE DATABASE IF NOT EXISTS secure_portal;
USE secure_portal;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample shoe products
INSERT INTO products (name, brand, price, image, description) VALUES
('Air Max 270', 'Nike', 150.00, 'assets/nike_air_max.jpg', 'The Nike Air Max 270 delivers visible cushioning under every step.'),
('Classic Leather', 'Reebok', 75.00, 'assets/reebok_classic.jpg', 'Timeless style and comfort in a classic leather silhouette.'),
('Ultraboost 22', 'Adidas', 190.00, 'assets/adidas_ultraboost.jpg', 'Responsive cushioning for an energized run.'),
('Chuck Taylor All Star', 'Converse', 60.00, 'assets/converse_all_star.jpg', 'The iconic high-top sneaker that started it all.'),
('Old Skool', 'Vans', 65.00, 'assets/vans_old_skool.jpg', 'The classic skate shoe and the first to bare the iconic sidestripe.'),
('Gel-Kayano 28', 'Asics', 160.00, 'assets/asics_gel_kayano.jpg', 'Stable support and energized cushioning for long-distance running.');

-- Create a default admin user (password: admin1234)
-- Note: In a real app, users would register, but for demonstration:
INSERT INTO users (username, email, password) VALUES
('admin', 'admin@shoestore.com', '$2y$10$7NwiWKV1AI0ZxIehqf/NRuK9745gQC6IMI/u2diip2pYSy67awdOe');
