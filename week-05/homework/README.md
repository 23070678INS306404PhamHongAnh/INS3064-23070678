[Watch the Week 05 demo on YouTube](https://youtu.be/xIt_ktxOdhE)

# Week 05 — Querying university records

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-05/homework.html)

Ten commented queries in [university_queries.sql](university_queries.sql) turn registration records into lists, rankings, and a student grade report.

## How the queries work

- **Queries 1–6** list semesters, filter students by GPA and courses by department and credits, rank students, select the three highest grades, and find course titles containing “Systems”.
- **Queries 7–8** count students by department and use `HAVING` to find students with more than two registrations.
- **Queries 9–10** match courses to instructors, then join students, enrollments, courses, and semesters to show each grade in context.

## Run and verify

1. Use the populated `university_db` from [Week 04](../../week-04/homework). If it is missing, follow the setup instructions there.
2. Open the SQL file in MySQL Workbench and execute each numbered statement. Compare its results with the sample output in the comments.
3. Check that Query 1 returns five semesters and Query 10 returns 27 registrations. A pending grade appears as `NULL` so the registration still appears in the report.
