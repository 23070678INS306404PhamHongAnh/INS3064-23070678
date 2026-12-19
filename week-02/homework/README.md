[Watch the Homework 02 demo on YouTube](https://youtu.be/fIbgKJQXy7k) · [YouTube playlist](https://www.youtube.com/playlist?list=PLRI8RGujpWyM)

Automated walkthrough with AI narration.

# Week 02 — Student Grade Calculator

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-02/homework.html)

[grade_calculator.php](grade_calculator.php) ranks seven fictional students by their average test score. Each row shows the original scores, average, highest and lowest scores, and a color-coded letter grade.

## Run locally

Start Apache in XAMPP, copy week-02/homework into the htdocs directory, and open [the calculator](http://localhost/week-02/homework/grade_calculator.php). The PHP file includes all sample data, HTML and CSS. No database is required.

## How it works

1. Each associative student record contains a name and an indexed list of scores. A foreach loop processes the records.
2. The for loop in `calculateAverage()` adds every score, including zero. The function divides the sum by the number of tests and rounds to one decimal place.
3. `assignGrade()` checks thresholds from highest to lowest. The minimum averages are 90 for A, 80 for B, 70 for C and 60 for D. Averages below 60 receive F.
4. `min()` and `max()` find the extremes. `usort()` sorts by descending average before the table assigns rank numbers.

## Check the output

| Student | What to verify | Expected result |
|---|---|---|
| Tran Gia Bao | Four perfect scores | 100.0, A, first place |
| Bui Thu Trang | Exactly at the A threshold | 90.0, A |
| Nguyen Minh Anh | 337 divided by 4 | 84.3, B |
| Hoang Linh Chi | A zero counts toward the average | 60.0, D |
| Do Quang Minh | Four zero scores | 0.0, F, last place |
