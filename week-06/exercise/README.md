**YouTube demo** — Link pending upload.

# Session 06 exercises — Database design

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-06.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/06-database-design.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Blog](blog.sql) separates users, categories, posts, comments and tags. A post has one author and one category. The composite key in post_tags prevents duplicate post–tag pairs.
2. [Library](library.sql) connects books to authors through book_authors. Each loan links a member and book with borrowing, due and return dates. A separate loan ID allows repeat borrowing.

Inspect the foreign keys in phpMyAdmin. Compare the two junction tables with the borrowing history.

## Run locally

Import the SQL files above once in a clean MySQL 8 or MariaDB 10.6+ practice environment. Use a separate instance if a database of the same name already exists.
