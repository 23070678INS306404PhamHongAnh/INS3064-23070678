[Watch the Exercise 02 demo on YouTube](https://youtu.be/QOJa0p1M2ck) · [YouTube playlist](https://www.youtube.com/playlist?list=PLRI8RGujpWyM)

Automated walkthrough with AI narration.

# Session 02 exercises — Programming with PHP

[Session guide](https://hieutachi.github.io/INS3064-Student-Site/sessions/session-02.html) · [Exercise brief](https://hieutachi.github.io/INS3064-Student-Site/ebook/02-programming-with-php.html) · [Weekly index](../../README.md)

## Practice tasks

1. [BMI calculator](bmi.php) uses the fixed adult example from the chapter. It divides 65 by 1.70 squared, then compares the result with the worksheet thresholds.
2. [Multiplication tables](multiplication.php) use nested loops for columns 2–9 and rows 1–10. Check that the last cell is 90.
3. [Prime numbers](primes.php) rejects numbers below 2 and checks possible factors through the square root. The 25 results start with 2 and end with 97.

## Worksheet

The valid variable is `$_name` (B). Comparing 5 with the string "5" using == yields true (A), while === yields false (B) because their types differ.

```php
$isEven = $number % 2 === 0;
for ($i = 10; $i >= 1; $i--) {
    echo $i . ' ';
}
```

## Run locally

From the repository root, run `php -S 127.0.0.1:8102 -t week-02/exercise` and open [localhost](http://127.0.0.1:8102/bmi.php). Replace the filename in the address bar to try the other PHP files. Enable mbstring for multibyte names.
