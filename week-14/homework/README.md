[Watch Homework 14 on YouTube](https://youtu.be/D_rYkOmbnbo) · [Playlist](https://www.youtube.com/playlist?list=PLTqNNBiIT-u8)

# Week 14 — Securing the inventory application

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-14/homework.html)

This version adds request verification, login throttling and response headers to the [Week 13 application](../../week-13/homework). The [security checklist](SECURITY_CHECKLIST.md) links each control to its implementation.

## Local setup

1. Start MySQL or MariaDB. Use PHP 8.1+ with `pdo_mysql`, `mbstring` and sessions enabled. Enable `fileinfo`, allow PHP to write to `public/uploads/`, and set `upload_max_filesize` to at least 2M and `post_max_size` above 2M. PHP also needs write access to `storage/ratelimit/`.
2. Import [sql/schema.sql](sql/schema.sql) once through phpMyAdmin. It creates `ins3064_w14` with its own tables. This week runs independently.
3. Check [config/database.php](config/database.php). Local defaults are `localhost`, `root` and an empty password. Set `DB_HOST`, `DB_USER` and `DB_PASS` in your environment for other credentials. Keep secrets out of Git.
4. From the repository root, run the following command and open [Week 14 on localhost](http://127.0.0.1:8014/). With XAMPP on Windows, replace `php` with `C:\xampp\php\php.exe` if needed. Serve only the public directory.

```sh
php -S 127.0.0.1:8014 -t week-14/homework/public
```

## How requests are checked

1. [Security](app/core/Security.php) sets headers before dispatch. [Csrf](app/core/Csrf.php) compares a hidden form value with the session token before any POST action. Search redirects to a bookmarkable URL containing only the filters.
2. [RateLimiter](app/core/RateLimiter.php) tracks failed logins per IP over a rolling 15-minute window. After five failures, subsequent attempts receive HTTP 429 until the oldest failure expires. Successful login clears the counter.
3. Views escape data with `e()`. Models use native prepared statements. Image uploads require a matching extension, MIME type and image header.

## Try it locally

- Register a new test account for this database. Sign in and check that you can still add and search products.
- Log out. On the login page, open browser developer tools and remove just the hidden `csrf` input from the login form in **Elements**. Submit with dummy values. The request should return **403 Forbidden** before checking credentials. Reload the login URL to restore the form.
- In **Network**, inspect the document response headers. Use a separate test session for failed-login testing, since the block applies to the entire IP address.

Use HTTPS for deployment. The PHP development server is suitable only for local demonstrations. Apache rules for static files require the relevant overrides and `mod_headers`.
