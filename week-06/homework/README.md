[Watch the Week 06 demo on YouTube](https://youtu.be/nACGrJ9K80o)

# Week 06 — Designing an online bookstore

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-06/homework.html)

The assignment uses an entity–relationship diagram (ERD) and third normal form (3NF) to organize a bookstore catalog, customer orders, and reviews across ten MySQL tables.

## How the design works

1. Start with the [ERD](bookstore_erd.md). Each book references a publisher. The junction tables `book_authors` and `book_categories` allow several authors and categories per book.
2. Store each purchase in `orders` and its individual lines in `order_items`. Each line records the price at purchase and calculates its subtotal from quantity and unit price.
3. Connect each review to a customer and a book. Load the referenced records before inserting dependent rows.

## Run and verify

**[bookstore_db.sql](bookstore_db.sql) drops and recreates `bookstore_db`.** Back up any existing database before running it in MySQL Workbench.

Run the full script and inspect the verification queries at the end. The sample includes eight books, six orders, and fourteen order items. The final comparison should return no rows because every order total matches the sum of its subtotals.

Keep the sample data for [Week 07](../../week-07/homework).
