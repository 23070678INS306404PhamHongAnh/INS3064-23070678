CREATE DATABASE IF NOT EXISTS ins3064_e13 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ins3064_e13;
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);
INSERT INTO categories (name,description) VALUES
('Paper','Notebooks and planners'),('Writing','Pens and pencils'),('Desk','Desk accessories');
INSERT INTO products(name,price,category_id) VALUES
('Weekly planner',12,1),('Grid notebook',6,1),('Pocket notebook',4,1),('Sketch pad',7,1),
('Fountain pen',20,2),('Gel pen',2,2),('Graphite pencil',1,2),('Brush pen',4,2),
('Desk lamp',32,3),('Pen tray',8,3),('Book stand',14,3),('Letter opener',6,3);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token CHAR(64) UNIQUE,
    remember_until DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
