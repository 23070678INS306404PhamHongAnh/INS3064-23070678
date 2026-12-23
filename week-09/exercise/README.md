[Watch Exercise 09 on YouTube](https://youtu.be/k1GsJr_lnD0) · [Playlist](https://www.youtube.com/playlist?list=PLTqNNBiIT-u8)

# Session 09 exercises — Error handling and debugging

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-09.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/09-error-handling-and-debugging.html) · [Weekly index](../../README.md)

## Practice tasks

1. Import [schema.sql](schema.sql) and open [register.php](register.php). Enter an invalid email to trigger a validation error. Try a unique example address and submit it twice.
2. The registration service raises ValidationException for invalid fields and translates PDO failures into DatabaseException. The page catches both types and keeps database details out of the response.

The local connection reads DB_USER and DB_PASS, defaulting to the XAMPP root account with an empty password.

## Run locally

Import the SQL files above once in a clean MySQL 8 or MariaDB 10.6+ practice environment. Use a separate instance if a database of the same name already exists.

From the repository root, run `php -S 127.0.0.1:8109 -t week-09/exercise` and open [localhost](http://127.0.0.1:8109/register.php). Replace the filename in the address bar to try the other PHP files. Enable mbstring for multibyte names.
