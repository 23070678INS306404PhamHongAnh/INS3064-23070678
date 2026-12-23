[Watch Exercise 12 on YouTube](https://youtu.be/ZhnTmdVsY8Q) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Session 12 exercises — Web application development

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-12.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/12-web-application-development.html) · [Weekly index](../../README.md)

## Practice tasks

Open the [inventory dashboard](app/views/products/index.php). The twelve sample products start with 60 units in total.

1. Create a product with stock 10 and a JPEG, PNG or GIF up to 2 MB. The total should become 70.
2. Open the detail page and update the price, stock or image. The dashboard calculates inventory value from price times stock across the entire catalog.
3. Use the page links and remove the new product. The summary returns to its initial values.

## Run locally

Import [sql/schema.sql](sql/schema.sql) once to create `ins3064_e12`. Check [database settings](config/database.php). Use PHP 8.1+ with pdo_mysql, mbstring, fileinfo and sessions. From the repository root, run `php -S 127.0.0.1:8112 -t week-12/exercise/public` and open [localhost](http://127.0.0.1:8112/).
