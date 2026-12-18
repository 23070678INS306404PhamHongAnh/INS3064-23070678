CREATE DATABASE IF NOT EXISTS ins05_shop CHARACTER SET utf8mb4;
USE ins05_shop;
-- 1. Basic CRUD
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK(price>=0),
    stock INT UNSIGNED NOT NULL,
    category VARCHAR(60) NOT NULL
);
INSERT INTO products(name,price,stock,category) VALUES
('Desk lamp',120,8,'Desk'),('Desk mat',20,19,'Desk'),('Tray',10,0,'Desk'),
('Chair',150,5,'Desk'),('Pen',2,25,'Writing'),('Pencil',1,20,'Writing'),
('Brush pen',6,9,'Writing'),('Marker',5,15,'Writing'),('Desk fan',105,12,'Desk'),('Notebook',6,30,'Paper');
SELECT * FROM products WHERE price > 100;
UPDATE products SET price=125 WHERE id=1;
DELETE FROM products WHERE stock=0;

-- 2. Add two rows so page two has a visible result.
INSERT INTO products(name,price,stock,category) VALUES ('Planner',12,7,'Paper'),('Cards',4,15,'Paper');
SELECT * FROM products ORDER BY price DESC,id LIMIT 5;
SELECT * FROM products WHERE name LIKE '%pen%';
SELECT category,COUNT(*) AS product_count FROM products GROUP BY category;
SELECT * FROM products ORDER BY id LIMIT 10 OFFSET 0;
SELECT * FROM products ORDER BY id LIMIT 10 OFFSET 10;

-- 3. Inventory report
SELECT COUNT(*) AS product_count,SUM(price*stock) AS inventory_value FROM products;
SELECT * FROM products WHERE stock<10 ORDER BY stock;
SELECT name,price,RANK() OVER (ORDER BY price DESC) AS price_rank FROM products ORDER BY price DESC,id;
