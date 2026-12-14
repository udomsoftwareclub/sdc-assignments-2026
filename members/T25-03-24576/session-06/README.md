# ClubHub - Session 06 (PHP & MySQL)

## How to Run
1. Start **Apache** and **MySQL** in XAMPP or Laragon.
2. Open **phpMyAdmin**, select **Import**, choose `schema.sql`, and click **Go** to create `clubhub_db` and the `users` and `clubs` tables.
3. Check database credentials (`$host`, `$dbname`, `$username`, `$password`) in `db.php`.
4. Open a terminal in `members/T25-03-24576/session-06` and run:
   ```bash
   php -S localhost:8000