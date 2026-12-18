[Watch the Week 09 demo on YouTube](https://youtu.be/05kVaoXkbcY)

# Week 09 — PHP calculator with error handling

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-09/homework.html)

[calculator.php](calculator.php) handles six operations and shows how to recover from invalid input without losing the values entered in the form.

## How it works

1. The form submits two numbers and an operator to the same page using POST.
2. PHP validates the operands and operator before performing addition, subtraction, multiplication, division, modulo, or exponentiation.
3. Custom exceptions distinguish invalid input, unsupported operators, and division by zero. The catch block displays a readable message and records diagnostic details in `calculator_errors.log`.
4. The PHP session stores up to 50 history entries. Clearing the history resets the current session’s list.

## Run and verify

1. Start Apache in XAMPP and copy this folder, including `.htaccess`, to `htdocs/week-09/homework`. Allow Apache to write the log and enable Apache overrides for the log protection rules.
2. Open [the calculator](http://localhost/week-09/homework/calculator.php). Try `2 ** 3` and confirm that the result is 8.
3. Try `10 / 0`. Check the error message and inspect the log locally. Then perform another calculation and clear the history.
