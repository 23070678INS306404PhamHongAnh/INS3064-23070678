[Watch the Exercise 05 demo on YouTube](https://youtu.be/5cSpEQf7glk) · [YouTube playlist](https://www.youtube.com/playlist?list=PLRI8RGujpWyM)

Automated walkthrough with AI narration.

# Session 05 exercises — Introduction to SQL

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-05.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/05-introduction-to-sql.html) · [Weekly index](../../README.md)

## Practice tasks

Open [products.sql](products.sql) and execute the three numbered sections in sequence.

1. Insert ten products, list prices above 100, update the lamp price and delete zero-stock items.
2. Add two more rows, then test the top five prices, name search, counts by category and two pages of results.
3. Check the final inventory of 11 products worth 3,913.00. Filter stock below ten and compare the tied price ranks.

## Worksheet

DELETE can target selected rows with WHERE. TRUNCATE empties a table and normally resets its auto-increment sequence in MySQL. LIKE '%abc%' finds a substring. Page n uses LIMIT 10 and an offset of (n − 1) × 10 with a stable ORDER BY.

## Run locally

Import the SQL files above once in a clean MySQL 8 or MariaDB 10.6+ practice environment. Use a separate instance if a database of the same name already exists.
