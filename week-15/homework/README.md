[Watch Homework 15 on YouTube](https://youtu.be/26rq7xKNKT4) · [Playlist](https://www.youtube.com/playlist?list=PLTqNNBiIT-u8)

# Week 15 — AJAX product management

[Homework brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-15/homework.html)

This extends [Week 14](../../week-14/homework) with live product search, category filtering, image uploads and confirmed deletion. The original HTML forms remain available when JavaScript or the CDN is unavailable.

## Run locally

1. Import [schema.sql](sql/schema.sql) once into MySQL or MariaDB to create ins3064_w15. Check [database.php](config/database.php). Use PHP 8.1+ with pdo_mysql, mbstring, fileinfo and sessions. Make public/uploads and storage/ratelimit writable by PHP.
2. From the repository root run `php -S 127.0.0.1:8015 -t week-15/homework/public`. Open [localhost](http://127.0.0.1:8015/), register a test account and sign in. The browser loads jQuery 3.7.1 from code.jquery.com.
3. In Network, select Fetch/XHR. Type planner quickly and pause. Expect one search request after 300 ms. Choose Paper, inspect the JSON response, then clear the filters.
4. Open Add product. Submit an empty form to see validation, then enter a name, price and optional JPEG, PNG or GIF up to 2 MB. Save and confirm deletion. The row fades out without a page reload.

## Request flow

[app.js](public/js/app.js) sends XMLHttpRequest requests to [the router](app/core/Router.php) using `index.php?route=api/products`. [ApiController](app/controllers/ApiController.php) returns success, data and message or field errors. The client renders values as text and shows a spinner while requests are active.

| Method | Route | Purpose |
| --- | --- | --- |
| GET | api/products | List products with optional search and category_id |
| GET | api/categories | Populate the dropdowns |
| POST | api/products | Send multipart FormData |
| DELETE | api/products/{id} | Remove the selected product |

All endpoints require authentication. Writes require the session token in X-CSRF-Token. The API uses 401 for signed-out requests, 403 for CSRF failure and 422 for invalid fields. [Security checklist](SECURITY_CHECKLIST.md) covers the inherited protections.
