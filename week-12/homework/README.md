[Watch Homework 12 on YouTube](https://youtu.be/ayyn5-AFxjw) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Week 12 — Product and category management

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-12/homework.html)

This mini inventory application manages stationery products, prices, images and categories. It uses a front controller and separate MVC components for each resource.

## Local setup

1. Start MySQL or MariaDB. Use PHP 8.1+ with `pdo_mysql`, `mbstring` and sessions enabled. Enable `fileinfo`, allow PHP to write to `public/uploads/`, and set `upload_max_filesize` to at least 2M and `post_max_size` above 2M.
2. Import [sql/schema.sql](sql/schema.sql) once through phpMyAdmin. It creates `ins3064_w12` with its own tables. This week runs independently.
3. Check [config/database.php](config/database.php). Local defaults are `localhost`, `root` and an empty password. Set `DB_HOST`, `DB_USER` and `DB_PASS` in your environment for other credentials. Keep secrets out of Git.
4. From the repository root, run the following command and open [Week 12 on localhost](http://127.0.0.1:8012/). With XAMPP on Windows, replace `php` with `C:\xampp\php\php.exe` if needed. Serve only the public directory.

```sh
php -S 127.0.0.1:8012 -t week-12/homework/public
```

## How it works

- [ProductController](app/controllers/ProductController.php) validates the name, price, category and optional image before saving. An edit without a new image retains the previous file. Replacement and deletion clean up the old file.
- [ProductModel](app/models/ProductModel.php) uses the same search and category conditions for counts and results. Pages show ten records, newest first. The navigation preserves both filters.
- [CategoryController](app/controllers/CategoryController.php) manages category records. The foreign key uses `ON DELETE SET NULL` so removing a category leaves its products visible as **Uncategorized**.
- Forms preserve invalid input for correction. Successful writes redirect to a GET page with a one-time message.

## Try it

1. Start with the twelve seeded products. Click **Next** to see the last two, then **Previous**.
2. Choose **Add product**. Enter Demo Notebook, 8.50 and Paper. Attach a JPEG, PNG or GIF up to 2 MB and save.
3. Open the title to inspect the detail view. Edit the price, then search for Demo and filter by Paper.
4. Delete the demo product. To check the foreign key separately, create a temporary category, assign a test product to it, then remove the category. The product remains.
