CREATE DATABASE IF NOT EXISTS student_management CHARACTER SET utf8mb4;
USE student_management;
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL
);
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    class INT NOT NULL,
    gpa DECIMAL(3,2) CHECK (gpa BETWEEN 0 AND 4),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class) REFERENCES classes(id)
);
INSERT INTO classes(name,department) VALUES ('INS306402','Information Systems');
INSERT INTO students(student_id,name,email,class,gpa)
VALUES ('S001','Alex Nguyen','alex@example.org',1,3.50);
SELECT s.name,c.name AS class_name,s.gpa FROM students s JOIN classes c ON c.id=s.class;
