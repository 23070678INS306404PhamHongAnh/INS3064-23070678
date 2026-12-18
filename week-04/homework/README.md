[Watch the Week 04 demo on YouTube](https://youtu.be/5J_SI2YGhQE)

# Week 04 — University course registration

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-04/homework.html)

This assignment models who takes each course, who teaches it, and when a student earns a grade. [university_db.sql](university_db.sql) creates six MySQL tables and loads sample records.

## How the schema works

1. Create departments and semesters first so other tables can reference them.
2. Assign students and instructors to departments. Link each course to its department and instructor.
3. Record each registration in `enrollments` with a student, course, semester, and grade. A unique key on the first three fields prevents duplicate registrations while allowing a student to retake a course in a later semester.

## Run and verify

**Running the script drops and recreates `university_db`.** Use a local practice database or back up existing work first.

Open the script in MySQL Workbench and execute it from top to bottom. Run the following checks in the same session. The sample data should give six tables and 27 enrollments.

```sql
SHOW TABLES;
SELECT COUNT(*) FROM enrollments;
```

Keep the database for [Week 05](../../week-05/homework).
