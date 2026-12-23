[Watch Exercise 11 on YouTube](https://youtu.be/9wA6hheL2b4) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Session 11 exercises — Object-oriented PHP and MVC

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-11.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/11-programming-techniques.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Model](app/models/Model.php) supplies create, find, update and delete operations. [ProductModel](app/models/ProductModel.php) extends it with fixed statements and validation. Try a negative price to see the controller reject it.
2. [The front controller](public/index.php) maps products, products/create, products/edit, products/show and products/delete through the [router](app/core/Router.php). Follow a create request through the controller, model and view, then edit and remove the test record.

## Run locally

Import [sql/schema.sql](sql/schema.sql) once to create `ins3064_e11`. Check [database settings](config/database.php). Use PHP 8.1+ with pdo_mysql, mbstring, fileinfo and sessions. From the repository root, run `php -S 127.0.0.1:8111 -t week-11/exercise/public` and open [localhost](http://127.0.0.1:8111/).
