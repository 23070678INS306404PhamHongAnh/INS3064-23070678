CREATE DATABASE IF NOT EXISTS ins08_sales CHARACTER SET utf8mb4;
USE ins08_sales;
CREATE TABLE users (id INT PRIMARY KEY,name VARCHAR(80) NOT NULL);
CREATE TABLE categories (id INT PRIMARY KEY,name VARCHAR(80) NOT NULL);
CREATE TABLE products (id INT PRIMARY KEY,name VARCHAR(100),category_id INT,FOREIGN KEY(category_id) REFERENCES categories(id));
CREATE TABLE orders (id INT PRIMARY KEY,user_id INT,order_date DATE,FOREIGN KEY(user_id) REFERENCES users(id));
CREATE TABLE order_items (
    order_id INT,product_id INT,quantity INT NOT NULL,unit_price DECIMAL(10,2) NOT NULL,
    PRIMARY KEY(order_id,product_id),
    FOREIGN KEY(order_id) REFERENCES orders(id),FOREIGN KEY(product_id) REFERENCES products(id)
);
INSERT INTO users VALUES (1,'Alex'),(2,'Kim'),(3,'Sam'),(4,'Lee'),(5,'Tina'),(6,'Robin');
INSERT INTO categories VALUES (1,'Paper'),(2,'Writing'),(3,'Desk');
INSERT INTO products VALUES (1,'Planner',1),(2,'Pen',2),(3,'Cards',1),(4,'Pencil',2),(5,'Marker',2),(6,'Notebook',1);
INSERT INTO orders VALUES (1,1,'2026-01-05'),(2,2,'2026-01-06'),(3,1,'2026-02-09'),(4,3,'2026-02-11'),(5,4,'2026-02-12'),(6,5,'2026-02-14');
INSERT INTO order_items VALUES (1,1,2,10),(1,2,3,2),(2,2,1,2),(3,3,4,3),(4,4,7,1),(5,5,2,4),(6,2,5,2);
SELECT u.* FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id=u.id);
SELECT DATE_FORMAT(o.order_date,'%Y-%m') AS period,SUM(i.quantity*i.unit_price) AS revenue
FROM orders o JOIN order_items i ON i.order_id=o.id GROUP BY DATE_FORMAT(o.order_date,'%Y-%m') ORDER BY period;
SELECT p.name,SUM(i.quantity) AS units FROM products p JOIN order_items i ON p.id=i.product_id
GROUP BY p.id,p.name ORDER BY units DESC,p.id LIMIT 5;
