[Watch Exercise 15 on YouTube](https://youtu.be/7k6SxRPbg8g) · [Playlist](https://www.youtube.com/playlist?list=PLTqNNBiIT-u8)

# Session 15 exercises — jQuery and AJAX

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-15.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/15-jquery-and-ajax.html) · [Weekly index](../../README.md)

## Practice tasks

1. In the product view, switch between Quick guide and About, expand one help question at a time, and open the Add product modal. [app.js](public/js/app.js) binds the tabs, accordion and dialog.
2. Search for planner, clear the filter, then add a temporary item. Confirm deletion and observe the row fade out. The AJAX requests exchange JSON with [ApiController](app/controllers/ApiController.php). Edit opens the standard form.

Sign in with a new local account. jQuery 3.7.1 loads from code.jquery.com. Without the CDN, the standard forms remain available.

## Run locally

Import [sql/schema.sql](sql/schema.sql) once to create `ins3064_e15`. Check [database settings](config/database.php). Use PHP 8.1+ with pdo_mysql, mbstring, fileinfo and sessions. Register a new local demo account. From the repository root, run `php -S 127.0.0.1:8115 -t week-15/exercise/public` and open [localhost](http://127.0.0.1:8115/).
