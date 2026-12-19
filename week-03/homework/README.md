[Watch the Homework 03 demo on YouTube](https://youtu.be/kOle2ctAmbc) · [YouTube playlist](https://www.youtube.com/playlist?list=PLRI8RGujpWyM)

Automated walkthrough with AI narration.

# Week 03 — Registration and programming survey

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-03/homework.html)

This three-page PHP exercise carries registration details and survey answers across requests using a session. It demonstrates server-side validation, redirects and safe HTML output. It creates no permanent account.

## Run locally

Start Apache in XAMPP with PHP 8, sessions and mbstring enabled. Copy week-03/homework into htdocs, keeping [style.css](style.css) alongside the PHP files. Open [registration](http://localhost/week-03/homework/register.php). No database is required.

## How it works

1. [register.php](register.php) receives POST data. It checks the name, email, password length, confirmation, age from 10 to 100 and gender. Inline messages explain errors. The form retains all fields except passwords. Only the name, email, age and gender enter the session.
2. [survey.php](survey.php) requires registration. It checks the programming language, experience level and at least one interest against the displayed choices. It adds the validated answers to the session and redirects to the summary.
3. [summary.php](summary.php) requires both steps. It escapes values with `htmlspecialchars()` and shows a personalized thank-you message. **Start Over** removes the session data and cookie, then returns to registration.

## Try the flow

- In a fresh session, open survey.php directly. You should land on register.php.
- Use sample details and a disposable practice password of at least six characters. Try an invalid email first. The forms use `novalidate` so you can see PHP's validation messages.
- Correct the email, re-enter both password fields and continue. Try sending the survey without interests, then select Web Development and AI/ML.
- Confirm the summary shows your name and both interests. Choose **Start Over** and check that the summary is no longer accessible directly.
