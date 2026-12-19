[Watch the Exercise 01 demo on YouTube](https://youtu.be/-9KyucduuH8) · [YouTube playlist](https://www.youtube.com/playlist?list=PLRI8RGujpWyM)

Automated walkthrough with AI narration.

# Session 01 exercises — Introduction to PHP

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-01.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/01-introduction-to-php.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Hello World](hello.php) prints a greeting and the course code.
2. [Profile](profile.php) combines student information, an example email and the current time.
3. [Calculator](calculator.php) evaluates four operations on 25 and 7, including a zero-divisor guard.
4. [Corrected code](fixed.php) adds the missing semicolon and concatenates two strings for print.
5. [Personal information](myinfo.php) uses a fictional record to demonstrate the worksheet fields without publishing a real birth date.
6. [Welcome](welcome.php) chooses a greeting in Vietnam time, prints the weekday and counts the remaining days after today.

## Worksheet

PHP stands for PHP: Hypertext Preprocessor. The server executes PHP between `<?php` and `?>` and sends the resulting HTML in the HTTP response. The browser then renders it. A semicolon terminates a statement. The multiple-choice answers are B, B and C.

`echo` writes output and accepts several expressions. `print` accepts one expression and returns 1. For example, `echo "Hello", " PHP";` outputs both strings.

## Run locally

From the repository root, run `php -S 127.0.0.1:8101 -t week-01/exercise` and open [localhost](http://127.0.0.1:8101/hello.php). Replace the filename in the address bar to try the other PHP files. Enable mbstring for multibyte names.
