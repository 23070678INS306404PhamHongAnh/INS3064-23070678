[Watch Exercise 13 on YouTube](https://youtu.be/glqWq0SW6ow) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Session 13 exercises — Cookies and sessions

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-13.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/13-cookies-and-sessions.html) · [Weekly index](../../README.md)

## Practice tasks

1. Register a test account, sign in with Remember me and visit Profile. Update the email and change the password. [Auth](app/core/Auth.php) verifies persistent sessions with expiring token hashes.
2. All accounts start with the user role. Open Admin to see HTTP 403 and the Unauthorized view. To test both roles, register a separate local account called demo_admin, then run the following as the local database administrator.

```sql
UPDATE ins3064_e13.users SET role='admin' WHERE username='demo_admin';
```

Sign in as demo_admin and open Admin to see the registered account count. [UserController](app/controllers/UserController.php) checks the role on the server. No public form accepts role changes.

## Run locally

Import [sql/schema.sql](sql/schema.sql) once to create `ins3064_e13`. Check [database settings](config/database.php). Use PHP 8.1+ with pdo_mysql, mbstring, fileinfo and sessions. Register a new local demo account. From the repository root, run `php -S 127.0.0.1:8113 -t week-13/exercise/public` and open [localhost](http://127.0.0.1:8113/).
