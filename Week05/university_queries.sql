/*
 * ============================================================
 * Name       : [Your Full Name]
 * Student ID : [Your Student ID]
 * Assignment : Homework 05 - SQL Queries (INS3064)
 * Database   : University Course Registration (Homework 4)
 * Date       : 11/10/2026
 * ============================================================
 */

USE university_db;

/*
 * Query 1: Basic SELECT - All Semesters
 * Description: Retrieves every column and every row from the semesters table.
 *              Used to see all academic terms stored in the database.
 * Expected Output: All 5 semesters with id, name, academic year, term and dates.
 */
SELECT * FROM semesters;

/*
 * +----+-------------+---------------+--------+------------+------------+
 * | id | name        | academic_year | term   | start_date | end_date   |
 * +----+-------------+---------------+--------+------------+------------+
 * |  1 | Fall 2023   | 2023-2024     | Fall   | 2023-09-05 | 2024-01-12 |
 * |  2 | Spring 2024 | 2023-2024     | Spring | 2024-02-05 | 2024-06-14 |
 * |  3 | Summer 2024 | 2023-2024     | Summer | 2024-06-24 | 2024-08-16 |
 * |  4 | Fall 2024   | 2024-2025     | Fall   | 2024-09-04 | 2025-01-10 |
 * |  5 | Spring 2025 | 2024-2025     | Spring | 2025-02-03 | 2025-06-13 |
 * +----+-------------+---------------+--------+------------+------------+
 * (5 rows)
 */

/*
 * Query 2: WHERE with Comparison - Students with GPA Above 3.0
 * Description: Filters students whose GPA is strictly greater than 3.0,
 *              using the > comparison operator.
 * Expected Output: Only students with a GPA above 3.0.
 */
SELECT id, student_code, full_name, gpa
FROM students
WHERE gpa > 3.0;

/*
 * +----+--------------+-------------------+------+
 * | id | student_code | full_name         | gpa  |
 * +----+--------------+-------------------+------+
 * |  1 | SV2021001    | Nguyễn Minh Anh   | 3.64 |
 * |  3 | SV2021003    | Lê Thị Thu Trang  | 3.75 |
 * |  5 | SV2022005    | Hoàng Thị Lan Anh | 3.25 |
 * |  7 | SV2022007    | Đặng Thu Phương   | 3.79 |
 * |  9 | SV2023009    | Ngô Thị Bích Ngọc | 3.50 |
 * +----+--------------+-------------------+------+
 * (5 rows)
 */

/*
 * Query 3: WHERE with AND/OR - Courses by Department and Credits
 * Description: Lists courses offered by Computer Science (1) OR Information
 *              Systems (2) that also have at least 3 credits. Parentheses group the OR.
 * Expected Output: Courses from departments 1 and 2 with credits >= 3.
 */
SELECT course_code, title, credits, department_id
FROM courses
WHERE (department_id = 1 OR department_id = 2)
  AND credits >= 3;

/*
 * +-------------+--------------------------------+---------+---------------+
 * | course_code | title                          | credits | department_id |
 * +-------------+--------------------------------+---------+---------------+
 * | CS101       | Introduction to Programming    |       3 |             1 |
 * | CS201       | Data Structures and Algorithms |       4 |             1 |
 * | CS350       | Web Development                |       3 |             1 |
 * | IS301       | Database Systems               |       3 |             2 |
 * | IS210       | Systems Analysis and Design    |       3 |             2 |
 * +-------------+--------------------------------+---------+---------------+
 * (5 rows)
 */

/*
 * Query 4: ORDER BY - Students Ranked by GPA
 * Description: Sorts students by GPA from highest to lowest, and by student
 *              code when two students have the same GPA.
 * Expected Output: All students ordered from the highest GPA to the lowest.
 */
SELECT student_code, full_name, gpa
FROM students
ORDER BY gpa DESC, student_code ASC;

/*
 * +--------------+-------------------+------+
 * | student_code | full_name         | gpa  |
 * +--------------+-------------------+------+
 * | SV2022007    | Đặng Thu Phương   | 3.79 |
 * | SV2021003    | Lê Thị Thu Trang  | 3.75 |
 * | SV2021001    | Nguyễn Minh Anh   | 3.64 |
 * | SV2023009    | Ngô Thị Bích Ngọc | 3.50 |
 * | SV2022005    | Hoàng Thị Lan Anh | 3.25 |
 * | SV2021002    | Trần Quang Huy    | 2.82 |
 * | SV2022006    | Vũ Hải Nam        | 2.71 |
 * | SV2023010    | Đỗ Tiến Dũng      | 2.50 |
 * | SV2022004    | Phạm Đức Anh      | 2.00 |
 * | SV2023008    | Bùi Văn Khánh     | 1.55 |
 * +--------------+-------------------+------+
 * (10 rows)
 */

/*
 * Query 5: LIMIT - Top 3 Highest-Graded Enrollments
 * Description: Sorts enrollments by grade from highest to lowest and keeps
 *              only the first 3 rows with LIMIT. Ungraded rows (NULL) come last.
 * Expected Output: 3 enrollments with the highest grades.
 */
SELECT id, student_id, course_id, grade, grade_letter
FROM enrollments
ORDER BY grade DESC, id ASC
LIMIT 3;

/*
 * +----+------------+-----------+-------+--------------+
 * | id | student_id | course_id | grade | grade_letter |
 * +----+------------+-----------+-------+--------------+
 * |  1 |          1 |         1 |  4.00 | A            |
 * | 10 |          3 |         4 |  4.00 | A            |
 * | 18 |          7 |         7 |  4.00 | A            |
 * +----+------------+-----------+-------+--------------+
 * (3 rows)
 */

/*
 * Query 6: LIKE - Courses Whose Title Contains 'Systems'
 * Description: Searches course titles for the word 'Systems' anywhere in the
 *              text; % matches any sequence of characters.
 * Expected Output: Courses whose title contains 'Systems'.
 */
SELECT course_code, title, credits
FROM courses
WHERE title LIKE '%Systems%';

/*
 * +-------------+-----------------------------+---------+
 * | course_code | title                       | credits |
 * +-------------+-----------------------------+---------+
 * | IS301       | Database Systems            |       3 |
 * | IS210       | Systems Analysis and Design |       3 |
 * +-------------+-----------------------------+---------+
 * (2 rows)
 */

/*
 * Query 7: Aggregate COUNT - Students per Department
 * Description: Counts the students in each department and calculates their
 *              average GPA. Aliases make the output columns readable.
 * Expected Output: One row per department with its student count and average GPA.
 */
SELECT d.name AS department_name,
       COUNT(s.id) AS total_students,
       ROUND(AVG(s.gpa), 2) AS average_gpa
FROM departments d
JOIN students s ON s.department_id = d.id
GROUP BY d.id, d.name
ORDER BY d.name;

/*
 * +------------------------------------+----------------+-------------+
 * | department_name                    | total_students | average_gpa |
 * +------------------------------------+----------------+-------------+
 * | Business Administration            |              2 |        2.53 |
 * | Computer Science                   |              4 |        2.74 |
 * | Electronics and Telecommunications |              1 |        2.71 |
 * | Information Systems                |              2 |        3.50 |
 * | Mathematics                        |              1 |        3.79 |
 * +------------------------------------+----------------+-------------+
 * (5 rows)
 */

/*
 * Query 8: GROUP BY + HAVING - Students with More Than 2 Enrollments
 * Description: Groups enrollments by student and keeps only the students who
 *              have more than 2 enrollment records.
 * Expected Output: Students with 3 or more enrollments and their enrollment count.
 */
SELECT s.student_code,
       s.full_name AS student_name,
       COUNT(e.id) AS total_enrollments
FROM students s
JOIN enrollments e ON e.student_id = s.id
GROUP BY s.id, s.student_code, s.full_name
HAVING COUNT(e.id) > 2
ORDER BY total_enrollments DESC, s.student_code ASC;

/*
 * +--------------+------------------+-------------------+
 * | student_code | student_name     | total_enrollments |
 * +--------------+------------------+-------------------+
 * | SV2021001    | Nguyễn Minh Anh  |                 4 |
 * | SV2021002    | Trần Quang Huy   |                 4 |
 * | SV2021003    | Lê Thị Thu Trang |                 3 |
 * | SV2023008    | Bùi Văn Khánh    |                 3 |
 * | SV2023010    | Đỗ Tiến Dũng     |                 3 |
 * +--------------+------------------+-------------------+
 * (5 rows)
 */

/*
 * Query 9: JOIN (2 tables) - Courses with Instructor Names
 * Description: Joins courses and instructors through the foreign key
 *              courses.instructor_id to show who teaches each course.
 * Expected Output: Every course code and title with the instructor's full name.
 */
SELECT c.course_code,
       c.title AS course_title,
       i.full_name AS instructor_name
FROM courses c
JOIN instructors i ON c.instructor_id = i.id
ORDER BY c.course_code;

/*
 * +-------------+--------------------------------+-----------------+
 * | course_code | course_title                   | instructor_name |
 * +-------------+--------------------------------+-----------------+
 * | BA101       | Principles of Management       | Đặng Quốc Bảo   |
 * | CS101       | Introduction to Programming    | Nguyễn Văn Hùng |
 * | CS201       | Data Structures and Algorithms | Trần Thị Lan    |
 * | CS350       | Web Development                | Nguyễn Văn Hùng |
 * | ECE150      | Digital Logic Design           | Hoàng Đức Thắng |
 * | IS210       | Systems Analysis and Design    | Phạm Thu Hà     |
 * | IS301       | Database Systems               | Lê Minh Tuấn    |
 * | MATH101     | Calculus I                     | Vũ Thị Mai      |
 * +-------------+--------------------------------+-----------------+
 * (8 rows)
 */

/*
 * Query 10: JOIN (4 tables) - Full Enrollment Report
 * Description: Joins enrollments, students, courses and semesters to show
 *              who took which course, in which semester, with what grade.
 * Expected Output: 27 enrollment rows with student, course, semester and grade.
 */
SELECT s.student_code,
       s.full_name AS student_name,
       c.title AS course_title,
       sm.name AS semester_name,
       e.grade,
       e.grade_letter
FROM enrollments e
JOIN students s   ON e.student_id  = s.id
JOIN courses c    ON e.course_id   = c.id
JOIN semesters sm ON e.semester_id = sm.id
ORDER BY s.student_code, sm.start_date, c.course_code;

/*
 * +--------------+-------------------+--------------------------------+---------------+-------+--------------+
 * | student_code | student_name      | course_title                   | semester_name | grade | grade_letter |
 * +--------------+-------------------+--------------------------------+---------------+-------+--------------+
 * | SV2021001    | Nguyễn Minh Anh   | Introduction to Programming    | Fall 2023     |  4.00 | A            |
 * | SV2021001    | Nguyễn Minh Anh   | Calculus I                     | Fall 2023     |  3.50 | B+           |
 * | SV2021001    | Nguyễn Minh Anh   | Data Structures and Algorithms | Spring 2024   |  3.50 | B+           |
 * | SV2021001    | Nguyễn Minh Anh   | Database Systems               | Fall 2024     | NULL  | NULL         |
 * | SV2021002    | Trần Quang Huy    | Introduction to Programming    | Fall 2023     |  3.00 | B            |
 * | SV2021002    | Trần Quang Huy    | Calculus I                     | Fall 2023     |  2.50 | C+           |
 * | SV2021002    | Trần Quang Huy    | Data Structures and Algorithms | Spring 2024   |  3.00 | B            |
 * | SV2021002    | Trần Quang Huy    | Web Development                | Fall 2024     | NULL  | NULL         |
 * | SV2021003    | Lê Thị Thu Trang  | Introduction to Programming    | Fall 2023     |  3.50 | B+           |
 * | SV2021003    | Lê Thị Thu Trang  | Database Systems               | Spring 2024   |  4.00 | A            |
 * | SV2021003    | Lê Thị Thu Trang  | Systems Analysis and Design    | Fall 2024     | NULL  | NULL         |
 * | SV2022004    | Phạm Đức Anh      | Introduction to Programming    | Spring 2024   |  2.00 | C            |
 * | SV2022004    | Phạm Đức Anh      | Data Structures and Algorithms | Fall 2024     | NULL  | NULL         |
 * | SV2022005    | Hoàng Thị Lan Anh | Systems Analysis and Design    | Spring 2024   |  3.50 | B+           |
 * | SV2022005    | Hoàng Thị Lan Anh | Database Systems               | Spring 2024   |  3.00 | B            |
 * | SV2022006    | Vũ Hải Nam        | Digital Logic Design           | Fall 2023     |  3.00 | B            |
 * | SV2022006    | Vũ Hải Nam        | Calculus I                     | Spring 2024   |  2.50 | C+           |
 * | SV2022007    | Đặng Thu Phương   | Calculus I                     | Fall 2023     |  4.00 | A            |
 * | SV2022007    | Đặng Thu Phương   | Introduction to Programming    | Summer 2024   |  3.50 | B+           |
 * | SV2023008    | Bùi Văn Khánh     | Calculus I                     | Fall 2023     |  0.00 | F            |
 * | SV2023008    | Bùi Văn Khánh     | Principles of Management       | Spring 2024   |  3.00 | B            |
 * | SV2023008    | Bùi Văn Khánh     | Calculus I                     | Spring 2024   |  2.00 | C            |
 * | SV2023009    | Ngô Thị Bích Ngọc | Principles of Management       | Spring 2024   |  3.50 | B+           |
 * | SV2023009    | Ngô Thị Bích Ngọc | Introduction to Programming    | Fall 2024     | NULL  | NULL         |
 * | SV2023010    | Đỗ Tiến Dũng      | Introduction to Programming    | Fall 2023     |  2.50 | C+           |
 * | SV2023010    | Đỗ Tiến Dũng      | Data Structures and Algorithms | Spring 2024   | NULL  | NULL         |
 * | SV2023010    | Đỗ Tiến Dũng      | Web Development                | Spring 2025   | NULL  | NULL         |
 * +--------------+-------------------+--------------------------------+---------------+-------+--------------+
 * (27 rows)
 */
