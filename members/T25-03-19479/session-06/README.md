# DormNet — Session 06 (PHP, MySQL & File Uploads)

A full-stack peer-to-peer dormitory Wi-Fi marketplace built with PHP (PDO), MySQL, and HTML/CSS. Students can register, log in, list their dormitory routers with photos, search available hotspots by name or block, and update or delete their listings.

---

## Folder Structure

```text
session-06/
├── action.php        # Add, edit, and connect/buy router bundles + photo upload
├── dashboard.php     # Protected marketplace dashboard with search & delete
├── db.php            # Session initialization and MySQL PDO connection
├── index.php         # Student login page
├── logout.php        # Session destruction and redirect
├── register.php      # New student registration with password hashing
├── style.css         # Mobile-first DormNet styling
├── uploads/          # Directory for uploaded router images
├── screenshots/      # Proof of working app and database tables
└── README.md         # Setup instructions and screenshots
```

---

## Steps to Run Locally

1. **Start MySQL & Apache (XAMPP / Laragon):**
   - Open XAMPP Control Panel and start **MySQL** (and **Apache** if using phpMyAdmin).

2. **Create the Database & Tables:**
   - Open `http://localhost/phpmyadmin` in your browser.
   - Create a database named `dormnet_db` (`utf8mb4_general_ci`).
   - Run the SQL schema to create the `users` and `routers` tables.

3. **Configure Database Credentials:**
   - Verify `db.php` matches your local MySQL settings (`host = '127.0.0.1'`, `db_name = 'dormnet_db'`, `username = 'root'`, `password = ''`).

4. **Start the PHP Built-in Server:**
   - Open your terminal inside the `session-06` folder and run:
     ```bash
     php -S localhost:8000
     ```

5. **Open in Browser:**
   - Visit `http://localhost:8000/register.php` to create an account, log in, and add a router with an image.

---

## Screenshots

### 1. DormNet Dashboard1
![DormNet Dashboard](screenshots/dashboard1.png)

### 2. DormNet Dashboard2
![DormNet Dashboard](screenshots/dashboard2.png)

### 2. phpMyAdmin Database Tables (`dormnet_db`)
![phpMyAdmin Tables](screenshots/database.png)
