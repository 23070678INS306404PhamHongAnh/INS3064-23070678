[Watch the Exercise 03 demo on YouTube](https://youtu.be/JGfoOUjdQL0) · [YouTube playlist](https://www.youtube.com/playlist?list=PLRI8RGujpWyM)

Automated walkthrough with AI narration.

# Session 03 exercises — Dynamic websites and forms

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-03.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/03-dynamic-websites-and-forms.html) · [Weekly index](../../README.md)

## Practice tasks

1. [Contact](contact.php) validates the name, email, phone and message. Try an invalid email and correct it. The exercise sends no mail.
2. [Calculator](calculator.php) uses POST to receive two numbers and an operator. Try 12 divided by 3, then 12 divided by 0.
3. [Practice login](login.php) counts consecutive failed attempts per session. Use the lesson's dummy pair `admin` and `123456` to reset the counter. This example has no private data or real accounts.

## Worksheet

Use GET for a bookmarkable read such as a search. Use POST to submit a form that changes state. HTTPS protects data in transit. Keep submitted values in the form on validation failure, escape them with `htmlspecialchars()` for HTML and leave password inputs blank.

## Run locally

From the repository root, run `php -S 127.0.0.1:8103 -t week-03/exercise` and open [localhost](http://127.0.0.1:8103/contact.php). Replace the filename in the address bar to try the other PHP files. Enable mbstring for multibyte names.
