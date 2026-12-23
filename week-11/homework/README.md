[Watch Homework 11 on YouTube](https://youtu.be/17jPfiZIcRo) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0)

# Week 11 — Contact Manager with MVC

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-11/homework.html)

This refactors the [Week 10 contact manager](../../week-10/homework) into models, views and a controller. It keeps the original list, sorting, search, groups, inline validation and delete confirmation.

## Local setup

1. Start MySQL or MariaDB. Use PHP 8.1+ with `pdo_mysql`, `mbstring` and sessions enabled. **Reimporting the Week 11 script drops the contacts table. Back up any existing records first.**
2. Import [sql/schema.sql](sql/schema.sql) once through phpMyAdmin. It creates `ins3064_w11` with its own tables. This week runs independently.
3. Check [config/database.php](config/database.php). Local defaults are `localhost`, `root` and an empty password. Set `DB_HOST`, `DB_USER` and `DB_PASS` in your environment for other credentials. Keep secrets out of Git.
4. From the repository root, run the following command and open [Week 11 on localhost](http://127.0.0.1:8011/). With XAMPP on Windows, replace `php` with `C:\xampp\php\php.exe` if needed. Serve only the public directory.

```sh
php -S 127.0.0.1:8011 -t week-11/homework/public
```

## Follow an edit request

1. [public/index.php](public/index.php) registers an autoloader for the core, model and controller directories. It declares which HTTP methods each route accepts.
2. [Router](app/core/Router.php) maps `GET ?route=edit&id=1` to `ContactController::edit()`. The alias `?route=contacts/edit&id=1` reaches the same action.
3. [ContactController](app/controllers/ContactController.php) asks [ContactModel](app/models/ContactModel.php) for the record. The abstract [Model](app/models/Model.php) obtains a shared PDO connection from the [Database singleton](app/core/Database.php).
4. The [edit view](app/views/contacts/edit.php) includes the shared form. Submitting it sends a POST to `?route=update&id=1`. The controller checks input and duplicate emails, saves through the model, and redirects to the list.

## Try it

Create a contact called Demo Student, search for Demo, and edit its group. Try reusing the same email on another contact to see the validation message. Delete only your test contact using the confirmation screen.
