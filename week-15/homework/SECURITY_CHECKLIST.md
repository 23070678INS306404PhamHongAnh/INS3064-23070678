# Week 15 security checklist

Scope covers the PHP inventory application served from `public/`. Use a local database and disposable accounts for the demonstration.

## 1. CSRF protection

- [x] [Csrf.php](app/core/Csrf.php) generates 32 random bytes per session and compares tokens with `hash_equals`.
- [x] Every form includes the hidden token, including logout, deletion and search. Pagination uses read-only links.
- [x] [public/index.php](public/index.php) rejects missing or invalid tokens with HTTP 403 before dispatching POST requests.

## 2. XSS prevention

- [x] The `e()` helper calls `htmlspecialchars` with ENT_QUOTES and UTF-8 for values, text, URLs and image attributes. Conditional attributes use fixed strings.
- [x] Reviewed [layout](app/views/layout.php), [auth](app/views/auth) login and registration, [user](app/views/user) profile and password, [categories](app/views/categories) index/create/edit/form and [products](app/views/products) index/create/edit/form/card/show.

## 3. SQL injection prevention

- [x] [Database](app/core/Database.php) disables PDO emulated prepares. [Model](app/models/Model.php) prepares statements and executes them with parameter arrays.
- [x] Reviewed [ProductModel](app/models/ProductModel.php) filters, pagination and CRUD, [CategoryModel](app/models/CategoryModel.php) CRUD, and [UserModel](app/models/UserModel.php) account and token queries. SQL text is fixed.

## 4. HTTP headers

[Security.php](app/core/Security.php) runs before authentication and routing. [Apache configuration](public/.htaccess) also sets headers on static responses when mod_headers and overrides are enabled.

- [x] X-Content-Type-Options set to nosniff
- [x] X-Frame-Options set to DENY
- [x] X-XSS-Protection set to 1 with block mode for legacy clients
- [x] Referrer-Policy set to strict-origin-when-cross-origin
- [x] Content-Security-Policy allows jQuery from code.jquery.com, restricts forms to the same origin and disallows framing and base tags

## 5. Rate limiting

- [x] [RateLimiter](app/core/RateLimiter.php) locks a file per remote IP and counts five failures in a rolling 900-second window.
- [x] [AuthController](app/controllers/AuthController.php) responds with 429 and the remaining wait in minutes on subsequent attempts.
- [x] Successful password verification resets the counter. Storage belongs outside the public directory. This implementation assumes one server and direct client connections.

## 6. File uploads

- [x] [ProductImages](app/core/ProductImages.php) accepts jpg, jpeg, png and gif up to 2 MB.
- [x] Both finfo_file and getimagesize must agree with the extension.
- [x] Random 128-bit names replace client filenames. Only generated names qualify for cleanup.
- [x] [Upload rules](public/uploads/.htaccess) disable directory listings and CGI and block common script extensions on Apache with overrides enabled. Uploaded product images are public assets.

## 7. Authentication

- [x] Passwords use password_hash with PASSWORD_DEFAULT and password_verify.
- [x] [Auth](app/core/Auth.php) regenerates the session ID on login. Protected routes check a 30-minute inactivity limit.
- [x] Persistent login uses a hashed, rotating 30-day token. Logout revokes it. Cookie options include HttpOnly, SameSite=Lax and Secure over HTTPS.

## 8. Configuration and errors

- [x] [Database settings](config/database.php) accept environment variables. Use a dedicated database user and HTTPS outside local testing.
- [x] PHP display_errors is disabled at entry. Unexpected errors go to the server log and produce a generic response. Keep logs private.
