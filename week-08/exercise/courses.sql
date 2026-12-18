CREATE DATABASE IF NOT EXISTS ins08_courses CHARACTER SET utf8mb4;
USE ins08_courses;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(150) UNIQUE,role ENUM('student','instructor') NOT NULL);
CREATE TABLE courses (id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NOT NULL,instructor_id INT NOT NULL,FOREIGN KEY(instructor_id) REFERENCES users(id));
CREATE TABLE enrollments (
    student_id INT,course_id INT,enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(student_id,course_id),
    FOREIGN KEY(student_id) REFERENCES users(id),FOREIGN KEY(course_id) REFERENCES courses(id)
);
CREATE TABLE lessons (id INT AUTO_INCREMENT PRIMARY KEY,course_id INT NOT NULL,title VARCHAR(150),content TEXT,FOREIGN KEY(course_id) REFERENCES courses(id));
CREATE TABLE reviews (
    student_id INT,course_id INT,rating INT NOT NULL CHECK(rating BETWEEN 1 AND 5),comment TEXT,
    PRIMARY KEY(student_id,course_id),
    FOREIGN KEY(student_id,course_id) REFERENCES enrollments(student_id,course_id)
);
