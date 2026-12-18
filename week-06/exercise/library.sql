CREATE DATABASE IF NOT EXISTS ins06_library CHARACTER SET utf8mb4;
USE ins06_library;
CREATE TABLE books (id INT AUTO_INCREMENT PRIMARY KEY, isbn VARCHAR(17) UNIQUE, title VARCHAR(200) NOT NULL);
CREATE TABLE authors (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL);
CREATE TABLE members (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) UNIQUE);
CREATE TABLE book_authors (
    book_id INT, author_id INT, PRIMARY KEY(book_id,author_id),
    FOREIGN KEY(book_id) REFERENCES books(id),
    FOREIGN KEY(author_id) REFERENCES authors(id)
);
CREATE TABLE borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL, member_id INT NOT NULL,
    borrowed DATE NOT NULL, due DATE NOT NULL, returned DATE,
    CHECK(due>=borrowed), CHECK(returned IS NULL OR returned>=borrowed),
    FOREIGN KEY(book_id) REFERENCES books(id),
    FOREIGN KEY(member_id) REFERENCES members(id)
);
