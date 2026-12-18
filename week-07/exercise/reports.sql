CREATE DATABASE IF NOT EXISTS ins07_sales CHARACTER SET utf8mb4;
USE ins07_sales;
CREATE TABLE customers (id INT PRIMARY KEY,name VARCHAR(80) NOT NULL);
CREATE TABLE categories (id INT PRIMARY KEY,name VARCHAR(80) NOT NULL);
CREATE TABLE products (id INT PRIMARY KEY,name VARCHAR(100),category_id INT,FOREIGN KEY(category_id) REFERENCES categories(id));
CREATE TABLE orders (id INT PRIMARY KEY,customer_id INT,order_date DATE,FOREIGN KEY(customer_id) REFERENCES customers(id));
CREATE TABLE order_items (
    order_id INT,product_id INT,quantity INT NOT NULL,unit_price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY(order_id,product_id),
    FOREIGN KEY(order_id) REFERENCES orders(id),FOREIGN KEY(product_id) REFERENCES products(id)
);
INSERT INTO customers VALUES (1,'Alex'),(2,'Kim'),(3,'Sam'),(4,'Lee'),(5,'Tina'),(6,'Robin');
INSERT INTO categories VALUES (1,'Paper'),(2,'Writing'),(3,'Desk');
INSERT INTO products VALUES (1,'Planner',1),(2,'Pen',2),(3,'Cards',1),(4,'Pencil',2),(5,'Marker',2),(6,'Notebook',1);
INSERT INTO orders VALUES (1,1,'2026-01-05'),(2,2,'2026-01-06'),(3,1,'2026-02-09'),(4,3,'2026-02-11'),(5,4,'2026-02-12'),(6,5,'2026-02-14');
INSERT INTO order_items VALUES (1,1,2,10),(1,2,3,2),(2,2,1,2),(3,3,4,3),(4,4,7,1),(5,5,2,4),(6,2,5,2);
-- 1. Joins
SELECT o.id,o.order_date,c.name FROM orders o JOIN customers c ON c.id=o.customer_id;
SELECT p.name,c.name AS category FROM products p JOIN categories c ON c.id=p.category_id;
SELECT c.name FROM categories c LEFT JOIN products p ON p.category_id=c.id WHERE p.id IS NULL;
-- 2. Reports use historical unit prices.
SELECT c.name,COALESCE(SUM(i.quantity*i.unit_price),0) AS revenue
FROM categories c LEFT JOIN products p ON p.category_id=c.id LEFT JOIN order_items i ON i.product_id=p.id
GROUP BY c.id,c.name;
SELECT c.name,SUM(i.quantity*i.unit_price) AS spent FROM customers c
JOIN orders o ON o.customer_id=c.id JOIN order_items i ON i.order_id=o.id
GROUP BY c.id,c.name ORDER BY spent DESC,c.id LIMIT 5;
SELECT name FROM products p WHERE NOT EXISTS (SELECT 1 FROM order_items i WHERE i.product_id=p.id);
