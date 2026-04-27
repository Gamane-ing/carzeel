-- Base de données CARZEEL
CREATE DATABASE IF NOT EXISTS carzeel DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE carzeel;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  role ENUM('client','admin') NOT NULL DEFAULT 'client',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT 'https://via.placeholder.com/320x240',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('En attente','Validée','Expédiée','Livrée') NOT NULL DEFAULT 'En attente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO users (email, password, name, role) VALUES
('admin@carzeel.test', '$2y$10$7sVgJn7OTJwa29PGeQVrXOXEtrUU2U1.Utp3WnGubSNFlAdiyQdZm', 'Admin CARZEEL', 'admin'),
('user@carzeel.test', '$2y$10$UBA65joIG05Zjr1bEUNQ0eRMz6Wt03t0E4rimYUW1XTsLrh0VvXyO', 'Client CARZEEL', 'client');

INSERT IGNORE INTO products (name, description, price, stock, image) VALUES
('Ordinateur portable CARZEEL', 'Portable haute performance pour professionnels.', 679.99, 12, 'https://via.placeholder.com/320x240?text=PC'),
('Souris gamer RGB', 'Souris ergonomique avec rétroéclairage RGB.', 29.90, 50, 'https://via.placeholder.com/320x240?text=Souris'),
('Ecran 24" Full HD', 'Écran 24 pouces Full HD pour bureautique et gaming.', 149.90, 20, 'https://via.placeholder.com/320x240?text=Écran');
