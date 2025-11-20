-- sql/shop.sql
DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shop_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(1000) NOT NULL,
  email VARCHAR(1000) NOT NULL,
  password VARCHAR(1000) NOT NULL,
  is_admin TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(1000) NOT NULL,
  short_desc VARCHAR(1000),
  description TEXT,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  image VARCHAR(1000) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  customer_name VARCHAR(1000),
  phone VARCHAR(1000),
  address TEXT,
  total DECIMAL(10,2),
  status VARCHAR(1000) DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  title VARCHAR(1000),
  price DECIMAL(10,2),
  qty INT,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (name, email, password, is_admin) VALUES
('Админ','adminka@local.test','password',1);

INSERT INTO `products` (`id`, `title`, `short_desc`, `description`, `price`, `image`, `created_at`) VALUES
(1, 'СУМЕРКИ', 'Авторская композиция в сиреневых тонах', 'Авторская композиция в сиреневых тонах', '2500.00', 'товар (1).jpg', '2025-11-15 21:17:31'),
(2, 'НЕЖНОЕ УТРО', 'Воздушные кустовые розы', 'Воздушные кустовые розы', '2600.00', 'товар (2).jpg', '2025-11-15 21:17:31'),
(3, 'ЛЕТО КРАСНОЕ', 'Авторская композиция в ярких солнечных тонах', 'Авторская композиция в ярких солнечных тонах', '3000.00', 'товар (3).jpg', '2025-11-15 21:17:31'),
(4, 'ЗАКАТ', 'Авторская композиция в ярко-красных тонах', 'Авторская композиция в ярко-красных тонах', '2700.00', 'товар (4).jpg', '2025-11-15 22:07:03'),
(5, 'РОЗОВОЕ ЧУДО', 'Нежное совершенство', 'Нежное совершенство', '3000.00', 'товар (5).jpg', '2025-11-15 22:08:18'),
(6, 'НЕЖНОСТЬ', 'Авторский букет для осеннего настроения', 'Авторский букет для осеннего настроения', '6000.00', 'товар (6).jpg', '2025-11-15 22:09:27');

