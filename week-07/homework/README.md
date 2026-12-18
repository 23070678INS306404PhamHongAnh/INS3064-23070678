[Watch the Week 07 demo on YouTube](https://youtu.be/q7OCwQmg4cA)

# Week 07 — Analyzing bookstore sales

[INS3064 assignment brief](https://hieutachi.github.io/INS3064-Student-Site/homework/session-07/homework.html)

[bookstore_queries.sql](bookstore_queries.sql) contains ten SQL exercises that answer questions about the catalog, customer activity, and monthly revenue.

## How the reports work

- **Queries 1–3** join books to authors, publishers, and categories and show which books customers ordered.
- **Queries 4–5** group sales by book and spending by customer. Left joins keep unsold books and customers with no orders in the results.
- **Queries 6–8** use subqueries to find above-average prices and the best-selling author, then filter grouped review counts with `HAVING`.
- **Queries 9–10** create the reusable `v_book_sales_summary` view and build a monthly report. Starting with all twelve months keeps months with no sales visible.

## Run and verify

1. Open the populated [Week 06 database](../../week-06/homework) in MySQL Workbench.
2. Run the numbered statements in order, including the view definition before its first use. Compare each result with the comments in the script.
3. For the 2025 sample, March should show three orders, ten items, and 184.43 in revenue. April should still appear with zero sales.
