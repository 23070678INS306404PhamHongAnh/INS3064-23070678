[Watch Exercise 08 on YouTube](https://youtu.be/gjmpIP5xOUE) · [Playlist](https://www.youtube.com/playlist?list=PLTqNNBiIT-u8)

# Session 08 exercises — Midterm review

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-08.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/08-review-and-midterm.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Registration](register.php) checks a name of 2–50 characters, a valid email and an integer age of 18–100. Try 17 and 18.
2. [Sales queries](sales.sql) list buyers, group revenue by year and month and rank five products by units sold. Expect January revenue of 28.00 and February revenue of 37.00.
3. [Course design](courses.sql) separates students and instructors by role. Lessons belong to courses. The composite foreign key on reviews requires a matching enrollment.

These are the public review exercises. The midterm itself is a separate assessment.

## Run locally

Import the SQL files above once in a clean MySQL 8 or MariaDB 10.6+ practice environment. Use a separate instance if a database of the same name already exists.

From the repository root, run `php -S 127.0.0.1:8108 -t week-08/exercise` and open [localhost](http://127.0.0.1:8108/register.php). Replace the filename in the address bar to try the other PHP files. Enable mbstring for multibyte names.
