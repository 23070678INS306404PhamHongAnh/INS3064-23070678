[Watch the Exercise 04 demo on YouTube](https://youtu.be/teN8Jr3bluI) · [YouTube playlist](https://www.youtube.com/playlist?list=PLRI8RGujpWyM)

Automated walkthrough with AI narration.

# Session 04 exercises — Introduction to MySQL

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-04.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/04-introduction-to-mysql.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Students](students.sql) creates `student_management`. Each student references a class through its numeric key.
2. [Shop](shop.sql) creates `shop_db`. A category can contain many products. The sample query returns a planner with 20 units.
3. [Library](library.sql) creates `ins04_library`. Borrowings connect readers and books over time. An empty return date denotes an open loan.

## Worksheet

CHAR stores fixed-width character data, while VARCHAR supports variable lengths up to a limit. A primary key uniquely identifies a row and cannot be null. AUTO_INCREMENT allocates the next numeric identifier when the insert omits it. Gaps are possible.

## Run locally

Import the SQL files above once in a clean MySQL 8 or MariaDB 10.6+ practice environment. Use a separate instance if a database of the same name already exists.
