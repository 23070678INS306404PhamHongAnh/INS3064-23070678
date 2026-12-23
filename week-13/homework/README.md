[Watch Homework 13 on YouTube](https://youtu.be/YB4USwpbyks) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Week 13 — Accounts, sessions and persistent login

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-13/homework.html)

This extends the [Week 12 inventory](../../week-12/homework) with account registration, sign-in by username or email, profile editing and password changes. All signed-in users share one catalog.

## Local setup

1. Start MySQL or MariaDB. Use PHP 8.1+ with `pdo_mysql`, `mbstring` and sessions enabled. Enable `fileinfo`, allow PHP to write to `public/uploads/`, and set `upload_max_filesize` to at least 2M and `post_max_size` above 2M.
2. Import [sql/schema.sql](sql/schema.sql) once through phpMyAdmin. It creates `ins3064_w13` with its own tables. This week runs independently.
3. Check [config/database.php](config/database.php). Local defaults are `localhost`, `root` and an empty password. Set `DB_HOST`, `DB_USER` and `DB_PASS` in your environment for other credentials. Keep secrets out of Git.
4. From the repository root, run the following command and open [Week 13 on localhost](http://127.0.0.1:8013/). With XAMPP on Windows, replace `php` with `C:\xampp\php\php.exe` if needed. Serve only the public directory.

```sh
php -S 127.0.0.1:8013 -t week-13/homework/public
```

## How authentication works

1. [AuthController](app/controllers/AuthController.php) validates unique account details, matching passwords and the eight-character minimum. [UserModel](app/models/UserModel.php) stores a password hash. Registration redirects to sign-in.
2. [Auth](app/core/Auth.php) regenerates the session ID on login and stores the user ID and username. The [front controller](public/index.php) checks access before dispatching protected routes.
3. **Remember me** sets a random 30-day HttpOnly, SameSite=Lax cookie. HTTPS turns on Secure. The database stores the token hash and expiry. After 30 minutes of inactivity or loss of the session, a valid cookie can restore login and rotate the token.
4. [UserController](app/controllers/UserController.php) checks the current password before changing it. Changing the password revokes the persistent token. Logout also destroys the session and clears cookies.

## Try it

Register a disposable account and sign in with **Remember me**. Remove only the `INSWeek13` session cookie locally and reload to check automatic login. Update your email under **Profile**. Log out, open `?route=categories` directly and confirm the redirect to sign-in. Sign in with the updated email.

This is the teaching version before the [Week 14 security changes](../../week-14/homework). Keep it on localhost.
