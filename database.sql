CREATE DATABASE IF NOT EXISTS db_katering
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_katering;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE menus (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category ENUM('nasi_kotak', 'prasmanan', 'kue') NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  allergens JSON NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT chk_menu_price CHECK (price >= 0)
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  event_date DATE NOT NULL,
  delivery_address TEXT NOT NULL,
  status ENUM('baru', 'dimasak', 'dikirim', 'batal') NOT NULL DEFAULT 'baru',
  created_by INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (created_by) REFERENCES users(id),
  INDEX idx_orders_phone (phone),
  INDEX idx_orders_event_date (event_date),
  INDEX idx_orders_status (status)
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  menu_id INT UNSIGNED NOT NULL,
  menu_name_snapshot VARCHAR(150) NOT NULL,
  unit_price_snapshot DECIMAL(12,2) NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_items_menu FOREIGN KEY (menu_id) REFERENCES menus(id),
  CONSTRAINT chk_quantity CHECK (quantity > 0)
) ENGINE=InnoDB;

INSERT INTO users (username, password_hash, full_name) VALUES
  ('admin', '$2y$10$Tw7zTVqdkzIJps9I8685BeTkltE9HKyzas40R5/LoscSxdWx1XGwC', 'Administrator'),
  ('petugas1', '$2y$10$Tw7zTVqdkzIJps9I8685BeTkltE9HKyzas40R5/LoscSxdWx1XGwC', 'Petugas Satu'),
  ('petugas2', '$2y$10$Tw7zTVqdkzIJps9I8685BeTkltE9HKyzas40R5/LoscSxdWx1XGwC', 'Petugas Dua'),
  ('petugas3', '$2y$10$Tw7zTVqdkzIJps9I8685BeTkltE9HKyzas40R5/LoscSxdWx1XGwC', 'Petugas Tiga');

INSERT INTO menus (name, category, price, allergens, is_active) VALUES
  ('Nasi Kotak Ayam Bakar', 'nasi_kotak', 25000, JSON_ARRAY('kacang'), 1),
  ('Prasmanan Rendang', 'prasmanan', 45000, JSON_ARRAY('susu'), 1),
  ('Kue Lapis Legit', 'kue', 18000, JSON_ARRAY('telur', 'susu'), 1);
