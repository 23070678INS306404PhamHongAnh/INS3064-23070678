/*
 * ============================================================
 * Name        : Pham Hong Anh
 * Student ID  : 23070678
 * Assignment  : Homework 7 - Advanced SQL Queries
 * ============================================================
 */

USE bookstore_db;

-- ============================================================
-- PART 1: JOIN QUERIES
-- ============================================================

-- Query 1: Books with Authors
-- Lists every book with its ISBN and author name. A book with several
-- authors appears once per author (one row per author).
SELECT
    b.title                                  AS book_title,
    b.isbn                                   AS isbn,
    CONCAT(a.first_name, ' ', a.last_name)   AS author_name
FROM books b
INNER JOIN book_authors ba ON ba.book_id  = b.book_id
INNER JOIN authors a       ON a.author_id = ba.author_id
ORDER BY b.title, author_name;
/*
+--------------------------------------+---------------+-------------------+
| book_title                           | isbn          | author_name       |
+--------------------------------------+---------------+-------------------+
| 1984                                 | 9780451524935 | George Orwell     |
| Animal Farm                          | 9780451526342 | George Orwell     |
| Clean Code                           | 9780132350884 | Robert C. Martin  |
| Designing Data-Intensive Applications| 9781449373320 | Martin Kleppmann  |
| Dune                                 | 9780441013593 | Frank Herbert     |
| Sapiens: A Brief History of Humankind| 9780062316097 | Yuval Noah Harari |
| The Hobbit                           | 9780261102217 | J.R.R. Tolkien    |
| The Pragmatic Programmer             | 9780135957059 | Andrew Hunt       |
| The Pragmatic Programmer             | 9780135957059 | David Thomas      |
+--------------------------------------+---------------+-------------------+
9 rows
*/

-- Query 2: Order Details
-- Lists every order line with customer name, order date, book title,
-- quantity and line total (quantity x unit price), newest orders first.
SELECT
    o.order_id                                AS order_id,
    CONCAT(c.first_name, ' ', c.last_name)    AS customer_name,
    o.order_date                              AS order_date,
    b.title                                   AS book_title,
    oi.quantity                               AS quantity,
    (oi.quantity * oi.unit_price)             AS line_total
FROM orders o
INNER JOIN customers c    ON c.customer_id = o.customer_id
INNER JOIN order_items oi ON oi.order_id   = o.order_id
INNER JOIN books b        ON b.book_id     = oi.book_id
ORDER BY o.order_date DESC, o.order_id DESC, b.title;
/*
+----------+------------------+---------------------+---------------------------------------+----------+------------+
| order_id | customer_name    | order_date          | book_title                            | quantity | line_total |
+----------+------------------+---------------------+---------------------------------------+----------+------------+
|        6 | Ha Hoang Thu     | 2025-03-25 19:40:00 | Designing Data-Intensive Applications |        1 |      45.00 |
|        6 | Ha Hoang Thu     | 2025-03-25 19:40:00 | The Pragmatic Programmer              |        1 |      42.50 |
|        5 | An Nguyen Van    | 2025-03-18 08:05:00 | Dune                                  |        2 |      29.98 |
|        5 | An Nguyen Van    | 2025-03-18 08:05:00 | Sapiens: A Brief History of Humankind |        1 |      18.50 |
|        5 | An Nguyen Van    | 2025-03-18 08:05:00 | The Hobbit                            |        1 |      12.99 |
|        4 | Dung Pham Quoc   | 2025-03-05 16:20:00 | 1984                                  |        1 |       9.99 |
|        4 | Dung Pham Quoc   | 2025-03-05 16:20:00 | Animal Farm                           |        3 |      25.47 |
|        3 | Chau Le Minh     | 2025-02-20 11:45:00 | Clean Code                            |        1 |      39.99 |
|        3 | Chau Le Minh     | 2025-02-20 11:45:00 | The Pragmatic Programmer              |        1 |      42.50 |
|        2 | Binh Tran Thi    | 2025-02-03 14:10:00 | Sapiens: A Brief History of Humankind |        2 |      37.00 |
|        2 | Binh Tran Thi    | 2025-02-03 14:10:00 | The Hobbit                            |        1 |      12.99 |
|        1 | An Nguyen Van    | 2025-01-15 09:30:00 | 1984                                  |        1 |       9.99 |
|        1 | An Nguyen Van    | 2025-01-15 09:30:00 | Designing Data-Intensive Applications |        1 |      45.00 |
|        1 | An Nguyen Van    | 2025-01-15 09:30:00 | Dune                                  |        1 |      14.99 |
+----------+------------------+---------------------+---------------------------------------+----------+------------+
14 rows
*/

-- Query 3: Books with Publisher and Categories
-- For each book shows the publisher and ALL its categories in one row.
-- Joins 4 tables: books, publishers, book_categories, categories.
SELECT
    b.title                                              AS book_title,
    p.name                                               AS publisher_name,
    GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR ', ')  AS categories
FROM books b
INNER JOIN publishers p       ON p.publisher_id = b.publisher_id
INNER JOIN book_categories bc ON bc.book_id     = b.book_id
INNER JOIN categories c       ON c.category_id  = bc.category_id
GROUP BY b.book_id, b.title, p.name
ORDER BY b.title;
/*
+---------------------------------------+----------------------+-------------------------+
| book_title                            | publisher_name       | categories              |
+---------------------------------------+----------------------+-------------------------+
| 1984                                  | Penguin Random House | Fiction, Science Fiction|
| Animal Farm                           | Penguin Random House | Fiction                 |
| Clean Code                            | Pearson Education    | Non-Fiction, Technology |
| Designing Data-Intensive Applications | O'Reilly Media       | Non-Fiction, Technology |
| Dune                                  | Penguin Random House | Fiction, Science Fiction|
| Sapiens: A Brief History of Humankind | HarperCollins        | Non-Fiction             |
| The Hobbit                            | HarperCollins        | Fantasy, Fiction        |
| The Pragmatic Programmer              | Pearson Education    | Non-Fiction, Technology |
+---------------------------------------+----------------------+-------------------------+
8 rows
*/

-- ============================================================
-- PART 2: AGGREGATE QUERIES WITH GROUP BY
-- ============================================================

-- Query 4: Sales by Book
-- For each book, total quantity sold and total revenue, highest revenue
-- first. LEFT JOIN keeps books that were never sold (shown as 0).
SELECT
    b.book_id                                          AS book_id,
    b.title                                            AS book_title,
    COALESCE(SUM(oi.quantity), 0)                      AS total_quantity_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00)   AS total_revenue
FROM books b
LEFT JOIN order_items oi ON oi.book_id = b.book_id
GROUP BY b.book_id, b.title
ORDER BY total_revenue DESC;
/*
+---------+---------------------------------------+---------------------+---------------+
| book_id | book_title                            | total_quantity_sold | total_revenue |
+---------+---------------------------------------+---------------------+---------------+
|       6 | Designing Data-Intensive Applications |                   2 |         90.00 |
|       8 | The Pragmatic Programmer              |                   2 |         85.00 |
|       5 | Sapiens: A Brief History of Humankind |                   3 |         55.50 |
|       4 | Dune                                  |                   3 |         44.97 |
|       7 | Clean Code                            |                   1 |         39.99 |
|       3 | The Hobbit                            |                   2 |         25.98 |
|       2 | Animal Farm                           |                   3 |         25.47 |
|       1 | 1984                                  |                   2 |         19.98 |
+---------+---------------------------------------+---------------------+---------------+
8 rows
*/

-- Query 5: Customer Order Summary
-- For each customer, number of orders and total amount spent.
-- LEFT JOINs keep customers with zero orders (they show 0 / 0.00).
SELECT
    c.customer_id                                        AS customer_id,
    CONCAT(c.first_name, ' ', c.last_name)               AS customer_name,
    COUNT(DISTINCT o.order_id)                           AS number_of_orders,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00)     AS total_spent
FROM customers c
LEFT JOIN orders o       ON o.customer_id = c.customer_id
LEFT JOIN order_items oi ON oi.order_id   = o.order_id
GROUP BY c.customer_id, c.first_name, c.last_name
ORDER BY total_spent DESC;
/*
+-------------+----------------+------------------+-------------+
| customer_id | customer_name  | number_of_orders | total_spent |
+-------------+----------------+------------------+-------------+
|           1 | An Nguyen Van  |                2 |      131.45 |
|           5 | Ha Hoang Thu   |                1 |       87.50 |
|           3 | Chau Le Minh   |                1 |       82.49 |
|           2 | Binh Tran Thi  |                1 |       49.99 |
|           4 | Dung Pham Quoc |                1 |       35.46 |
+-------------+----------------+------------------+-------------+
5 rows (every sample customer has at least one order; a customer with
no orders would appear with 0 orders and 0.00 spent)
*/

-- ============================================================
-- PART 3: SUBQUERIES
-- ============================================================

-- Query 6: Books Above Average Price
-- Lists books priced above the average price of all books
-- (scalar subquery in WHERE).
SELECT
    b.title   AS book_title,
    b.price   AS price
FROM books b
WHERE b.price > (SELECT AVG(price) FROM books)
ORDER BY b.price DESC;
/*
+---------------------------------------+-------+
| book_title                            | price |
+---------------------------------------+-------+
| Designing Data-Intensive Applications | 45.00 |
| The Pragmatic Programmer              | 42.50 |
| Clean Code                            | 39.99 |
+---------------------------------------+-------+
3 rows (average price of all 8 books = 24.05625)
*/

-- Query 7: Best-Selling Author
-- Finds the author(s) whose books sold the highest total quantity.
-- A subquery on MAX(...) is used instead of LIMIT, so ties are kept.
WITH author_sales AS (
    SELECT
        a.author_id                              AS author_id,
        CONCAT(a.first_name, ' ', a.last_name)   AS author_name,
        SUM(oi.quantity)                         AS total_quantity_sold
    FROM authors a
    INNER JOIN book_authors ba ON ba.author_id = a.author_id
    INNER JOIN order_items oi  ON oi.book_id   = ba.book_id
    GROUP BY a.author_id, a.first_name, a.last_name
)
SELECT
    s.author_name          AS author_name,
    s.total_quantity_sold  AS total_quantity_sold
FROM author_sales s
WHERE s.total_quantity_sold = (SELECT MAX(total_quantity_sold) FROM author_sales);
/*
+---------------+---------------------+
| author_name   | total_quantity_sold |
+---------------+---------------------+
| George Orwell |                   5 |
+---------------+---------------------+
1 row (1984 sold 2 + Animal Farm sold 3)
*/

-- ============================================================
-- PART 4: HAVING
-- ============================================================

-- Query 8: Prolific Reviewers
-- Customers who wrote MORE than 2 reviews, counting only reviews with a
-- rating of 3 or higher (WHERE filters rows, HAVING filters groups).
SELECT
    CONCAT(c.first_name, ' ', c.last_name)  AS customer_name,
    COUNT(r.review_id)                      AS number_of_reviews
FROM customers c
INNER JOIN reviews r ON r.customer_id = c.customer_id
WHERE r.rating >= 3
GROUP BY c.customer_id, c.first_name, c.last_name
HAVING COUNT(r.review_id) > 2
ORDER BY number_of_reviews DESC;
/*
+---------------+-------------------+
| customer_name | number_of_reviews |
+---------------+-------------------+
| An Nguyen Van |                 3 |
+---------------+-------------------+
1 row
*/

-- ============================================================
-- PART 5: VIEW CREATION
-- ============================================================

-- Query 9: Book Sales Summary View
-- Creates v_book_sales_summary: title, ISBN, publisher, total quantity
-- sold, total revenue, average review rating and number of reviews.
-- Sales and reviews are pre-aggregated in separate derived tables so the
-- two one-to-many relationships cannot multiply each other's rows.
-- No sales -> 0 quantity / 0.00 revenue; no reviews -> NULL rating, 0 reviews.
CREATE OR REPLACE VIEW v_book_sales_summary AS
SELECT
    b.title                              AS book_title,
    b.isbn                               AS isbn,
    p.name                               AS publisher_name,
    COALESCE(s.total_quantity_sold, 0)   AS total_quantity_sold,
    COALESCE(s.total_revenue, 0.00)      AS total_revenue,
    r.average_rating                     AS average_rating,
    COALESCE(r.review_count, 0)          AS number_of_reviews
FROM books b
INNER JOIN publishers p ON p.publisher_id = b.publisher_id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity)               AS total_quantity_sold,
        SUM(quantity * unit_price)  AS total_revenue
    FROM order_items
    GROUP BY book_id
) s ON s.book_id = b.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2)  AS average_rating,
        COUNT(*)               AS review_count
    FROM reviews
    GROUP BY book_id
) r ON r.book_id = b.book_id;

-- Query 9 (continued): Select from the view to show that it works.
SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    average_rating,
    number_of_reviews
FROM v_book_sales_summary
ORDER BY total_revenue DESC;
/*
+---------------------------------------+---------------+----------------------+---------------------+---------------+----------------+-------------------+
| book_title                            | isbn          | publisher_name       | total_quantity_sold | total_revenue | average_rating | number_of_reviews |
+---------------------------------------+---------------+----------------------+---------------------+---------------+----------------+-------------------+
| Designing Data-Intensive Applications | 9781449373320 | O'Reilly Media       |                   2 |         90.00 |           5.00 |                 1 |
| The Pragmatic Programmer              | 9780135957059 | Pearson Education    |                   2 |         85.00 |           5.00 |                 1 |
| Sapiens: A Brief History of Humankind | 9780062316097 | HarperCollins        |                   3 |         55.50 |           4.00 |                 1 |
| Dune                                  | 9780441013593 | Penguin Random House |                   3 |         44.97 |           5.00 |                 2 |
| Clean Code                            | 9780132350884 | Pearson Education    |                   1 |         39.99 |           4.00 |                 1 |
| The Hobbit                            | 9780261102217 | HarperCollins        |                   2 |         25.98 |           5.00 |                 1 |
| Animal Farm                           | 9780451526342 | Penguin Random House |                   3 |         25.47 |           4.00 |                 1 |
| 1984                                  | 9780451524935 | Penguin Random House |                   2 |         19.98 |           4.50 |                 2 |
+---------------------------------------+---------------+----------------------+---------------------+---------------+----------------+-------------------+
8 rows
*/

-- ============================================================
-- PART 6: COMBINED COMPLEX QUERY
-- ============================================================

-- Query 10: Monthly Revenue Report
-- Shows all 12 months of the current year with number of orders, items
-- sold and revenue. A recursive CTE generates months 1-12 so months with
-- no orders still appear with zeros. The report year is the current year;
-- if it has no orders yet (the sample data is from 2025), the latest year
-- that has orders is used instead, so the report is never empty.
-- Techniques: recursive CTE, subquery/aggregate, LEFT JOIN, GROUP BY,
-- date functions (YEAR, MONTH, MONTHNAME, MAKEDATE, DATE_ADD, CURDATE).
WITH RECURSIVE months AS (
    SELECT 1 AS month_num
    UNION ALL
    SELECT month_num + 1 FROM months WHERE month_num < 12
),
report_year AS (
    SELECT COALESCE(
               MAX(CASE WHEN YEAR(order_date) = YEAR(CURDATE())
                        THEN YEAR(order_date) END),
               MAX(YEAR(order_date))
           ) AS report_year
    FROM orders
)
SELECT
    m.month_num                                                         AS month_number,
    MONTHNAME(DATE_ADD(MAKEDATE(2000, 1), INTERVAL m.month_num - 1 MONTH)) AS month_name,
    COUNT(DISTINCT o.order_id)                                          AS number_of_orders,
    COALESCE(SUM(oi.quantity), 0)                                       AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00)                    AS total_revenue
FROM months m
CROSS JOIN report_year ry
LEFT JOIN orders o
       ON MONTH(o.order_date) = m.month_num
      AND YEAR(o.order_date)  = ry.report_year
LEFT JOIN order_items oi ON oi.order_id = o.order_id
GROUP BY m.month_num, month_name
ORDER BY m.month_num;
/*
Expected output for the sample data (report year 2025):
+--------------+------------+------------------+------------------+---------------+
| month_number | month_name | number_of_orders | total_items_sold | total_revenue |
+--------------+------------+------------------+------------------+---------------+
|            1 | January    |                1 |                3 |         69.98 |
|            2 | February   |                2 |                5 |        132.48 |
|            3 | March      |                3 |               10 |        184.43 |
|            4 | April      |                0 |                0 |          0.00 |
|            5 | May        |                0 |                0 |          0.00 |
|            6 | June       |                0 |                0 |          0.00 |
|            7 | July       |                0 |                0 |          0.00 |
|            8 | August     |                0 |                0 |          0.00 |
|            9 | September  |                0 |                0 |          0.00 |
|           10 | October    |                0 |                0 |          0.00 |
|           11 | November   |                0 |                0 |          0.00 |
|           12 | December   |                0 |                0 |          0.00 |
+--------------+------------+------------------+------------------+---------------+
12 rows
*/
