[Watch Exercise 10 on YouTube](https://youtu.be/DoNRTnuxOZA) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Session 10 exercises — PHP with MySQL

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-10.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/10-php-with-mysql.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Product management](app/controllers/ProductController.php) supports search and create, edit and delete operations. Create a test product, edit its price, search for it and delete it. Each write redirects with a confirmation.
2. [Pagination](app/models/ProductModel.php) uses ten rows per page and keeps the active filters. The twelve sample rows give ten on page one and two on page two. Try the numbered links, Next and Previous.

## Run locally

Import [sql/schema.sql](sql/schema.sql) once to create `ins3064_e10`. Check [database settings](config/database.php). Use PHP 8.1+ with pdo_mysql, mbstring, fileinfo and sessions. From the repository root, run `php -S 127.0.0.1:8110 -t week-10/exercise/public` and open [localhost](http://127.0.0.1:8110/).
