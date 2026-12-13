# Study Space Finder (PHP + MySQL)

**Registration number:** T25-03-16876

A PHP backend for the Study Space Finder app: register, login, logout, a dashboard of my study spaces with search, create/edit/delete, and a photo upload.

## Requirements

- PHP 8 (XAMPP or Laragon)
- MySQL (start it from XAMPP or Laragon)

## Run it

1. Start **MySQL** in XAMPP or Laragon.
2. Open phpMyAdmin, choose **Import**, select `schema.sql`, then click **Go**.
3. If your MySQL user has a password, edit it in `db.php`.
4. In a terminal:

   ```bash
   cd members/T25-03-16876/session-06
   php -S localhost:8000
   ```

5. Open http://localhost:8000 in your browser, register an account and log in.

## Features

- Passwords stored with `password_hash()` and checked with `password_verify()`
- `session_regenerate_id(true)` after login
- Dashboard and Action redirect to Login when not signed in
- Create, Read (with search), Update and Delete, only on the signed-in user's rows (`AND user_id = ?`)
- Prepared statements everywhere, output escaped with `htmlspecialchars()`
- Photo upload: max 2 MB, real type checked with `finfo`, saved under a random name

## Screenshots

Add your screenshots here before submitting:

- Dashboard: `screenshots/dashboard.png`
- phpMyAdmin tables: `screenshots/tables.png`

![Dashboard](screenshots/dashboard.png)
![Tables in phpMyAdmin](screenshots/tables.png)
