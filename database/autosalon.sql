CREATE DATABASE IF NOT EXISTS autosalon
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE autosalon;

CREATE TABLE customers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE cars (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(14,2) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  total_price DECIMAL(14,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  CONSTRAINT orders_customer_fk FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE car_order (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  car_id BIGINT UNSIGNED NOT NULL,
  price DECIMAL(14,2) NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  UNIQUE KEY car_order_unique (order_id, car_id),
  CONSTRAINT car_order_order_fk FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT car_order_car_fk FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Демонстрационные данные
INSERT INTO customers (name,email,created_at,updated_at) VALUES
('Александр Иванов','alex@example.com',NOW(),NOW()),
('Мария Смирнова','maria@example.com',NOW(),NOW()),
('Дмитрий Петров','dmitry@example.com',NOW(),NOW()),
('Екатерина Волкова','kate@example.com',NOW(),NOW());

INSERT INTO cars (name,price,created_at,updated_at) VALUES
('BMW 5 Series',7200000,NOW(),NOW()),
('Mercedes-Benz E-Class',8500000,NOW(),NOW()),
('Toyota Camry',3900000,NOW(),NOW()),
('Porsche 911',18500000,NOW(),NOW()),
('Audi A6',6800000,NOW(),NOW()),
('Lexus RX',9400000,NOW(),NOW());

INSERT INTO orders (customer_id,total_price,created_at,updated_at) VALUES
(1,15700000,NOW(),NOW()),
(1,18500000,NOW(),NOW()),
(2,3900000,NOW(),NOW()),
(3,14000000,NOW(),NOW());

INSERT INTO car_order (order_id,car_id,price,created_at,updated_at) VALUES
(1,1,7200000,NOW(),NOW()),(1,2,8500000,NOW(),NOW()),
(2,4,18500000,NOW(),NOW()),
(3,3,3900000,NOW(),NOW()),
(4,5,6800000,NOW(),NOW()),(4,1,7200000,NOW(),NOW());

-- 1. Количество заказов каждого покупателя
SELECT c.id, c.name, c.email, COUNT(o.id) AS orders_count
FROM customers c LEFT JOIN orders o ON o.customer_id = c.id
GROUP BY c.id, c.name, c.email ORDER BY orders_count DESC;

-- 2. Сумма каждого заказа уже хранится в orders.total_price
SELECT id, customer_id, total_price, created_at FROM orders ORDER BY id DESC;

-- 3. Три клиента, потратившие больше всех
SELECT c.id, c.name, c.email, COALESCE(SUM(o.total_price),0) AS spent
FROM customers c LEFT JOIN orders o ON o.customer_id = c.id
GROUP BY c.id, c.name, c.email ORDER BY spent DESC LIMIT 3;

-- 4. Средняя сумма заказа
SELECT COALESCE(AVG(total_price),0) AS average_order FROM orders;

-- 5. Самый дорогой автомобиль
SELECT id, name, price FROM cars ORDER BY price DESC LIMIT 1;
