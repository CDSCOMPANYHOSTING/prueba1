
-- Database and tables for Hosting Sales MVP
CREATE DATABASE IF NOT EXISTS hosting_mvp;
USE hosting_mvp;

-- Admins
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(150) UNIQUE,
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users (customers)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  email VARCHAR(150) UNIQUE,
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Plans / Products
CREATE TABLE IF NOT EXISTS plans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150),
  description TEXT,
  price DECIMAL(10,2),
  slots INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  total DECIMAL(10,2),
  status VARCHAR(50) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order items
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  plan_id INT,
  price DECIMAL(10,2),
  qty INT DEFAULT 1,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE SET NULL
);

-- Tickets / Support
CREATE TABLE IF NOT EXISTS tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  subject VARCHAR(200),
  message TEXT,
  status VARCHAR(50) DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default admin (password: admin123)
INSERT INTO admins (name, email, password) VALUES ('Admin','admin@admin.com', '$2y$10$KbQiQ1gNKa1QWqk2ZTiW.uq0b0kG3YbPqv1QnZ6y5x3K1Q6x8l5mG');
-- password_hash('admin123', PASSWORD_BCRYPT) produced above (for demo)
-- Insert sample plans
INSERT INTO plans (title, description, price, slots) VALUES
('SA-MP #1','Ram ilimitada, SSD ilimitado, 50 Slots',1.00,50),
('SA-MP #2','Ram ilimitada, SSD ilimitado, 100 Slots',2.80,100),
('SA-MP #3','Ram ilimitada, SSD ilimitado, 100 Slots',3.40,100),
('SA-MP #4','Ram ilimitada, SSD ilimitado, 150 Slots',3.30,150),
('SA-MP #5','Ram ilimitada, SSD ilimitado, 200 Slots',4.20,200),
('SA-MP #7','Ram ilimitada, SSD ilimitado, 200 Slots',6.50,200);
