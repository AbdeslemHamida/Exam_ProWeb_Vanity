-- Database Schema for VanityDZ E-commerce Website

CREATE DATABASE IF NOT EXISTS vanitydz;
USE vanitydz;

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    quantity INT NOT NULL DEFAULT 0,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table (using sessions)
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert some sample products
INSERT INTO products (name, category, price, description, quantity, image_path) VALUES
('Elegant Evening Dress', 'Dresses', 89.99, 'A stunning evening dress perfect for special occasions.', 10, 'dress1.jpg'),
('Casual Blouse', 'Tops', 29.99, 'Comfortable and stylish blouse for everyday wear.', 20, 'blouse1.jpg'),
('Designer Jeans', 'Bottoms', 79.99, 'High-quality jeans with a modern fit.', 15, 'jeans1.jpg'),
('Summer Skirt', 'Skirts', 39.99, 'Light and airy skirt for warm weather.', 12, 'skirt1.jpg'),
('Professional Blazer', 'Jackets', 119.99, 'Sophisticated blazer for office wear.', 8, 'blazer1.jpg');