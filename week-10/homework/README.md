[Watch Homework 10 on YouTube](https://youtu.be/w4SbD9E8QLU) · [Playlist](https://www.youtube.com/playlist?list=PLBNpzX_oT-R0) · [Earlier recording](https://youtu.be/ZRxA5WV65bo)

# Week 10 — PHP and MySQL contact manager

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-10/homework.html)

This application lets users create, view, edit, delete, and search contacts. It uses PDO prepared statements to pass form values to MySQL.

## How it works

- [index.php](index.php) lists contacts, searches names and email addresses, and supports sorting.
- [add.php](add.php) and [edit.php](edit.php) share [form.php](form.php). The [validation helpers](helpers.php) check required names, field lengths, and duplicate email addresses.
- [delete.php](delete.php) handles removal. After a change, a session message tells the user what happened.

## Run and verify

1. Start Apache and MySQL in XAMPP. Enable the PHP extensions `pdo_mysql` and `mbstring`.
2. Copy this folder to `htdocs/week-10/homework`. Import [setup.sql](setup.sql) in phpMyAdmin. **The script drops and recreates the contacts table in `contact_manager`.** Back up any existing contacts first.
3. Check the database settings in [config.php](config.php) against your local MySQL installation. Keep personal credentials out of Git.
4. Open [the contact list](http://localhost/week-10/homework/index.php). Add a test contact, search by email, edit the name, and confirm the change in the list.
5. Try adding another contact with the same email to check validation. Delete the test contact and search again to confirm its removal.
