[Watch Exercise 14 on YouTube](https://youtu.be/zFU24EwNtBo) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Session 14 exercises — Web application security

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-14.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/14-security-methods.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Login](app/controllers/AuthController.php) uses password hashes, native prepared statements, output escaping and a per-session CSRF token. Register a disposable account, log in and inspect the form and response headers.
2. [Image upload](app/controllers/ProductController.php) checks the extension, MIME type, image signature and 2 MB limit. Try a plain text file followed by a PNG. Randomly named images are stored in storage/uploads outside public. The image route serves the file only after authentication.

Allow PHP to write to storage/uploads and storage/ratelimit. Serve only public.

## Run locally

Import [sql/schema.sql](sql/schema.sql) once to create `ins3064_e14`. Check [database settings](config/database.php). Use PHP 8.1+ with pdo_mysql, mbstring, fileinfo and sessions. Register a new local demo account. From the repository root, run `php -S 127.0.0.1:8114 -t week-14/exercise/public` and open [localhost](http://127.0.0.1:8114/).
