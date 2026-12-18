CREATE DATABASE IF NOT EXISTS ins04_library CHARACTER SET utf8mb4;
USE ins04_library;
CREATE TABLE books (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL);
CREATE TABLE readers (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL);
-- Each row represents one loan. NULL means the book is still on loan.
CREATE TABLE borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    reader_id INT NOT NULL,
    borrowed DATE NOT NULL,
    returned DATE,
    CHECK(returned IS NULL OR returned >= borrowed),
    FOREIGN KEY(book_id) REFERENCES books(id),
    FOREIGN KEY(reader_id) REFERENCES readers(id)
);
