# Project File Structure and Explanation

The `session-06` folder contains the following files and directories:

## 1. index.php
This is the login page for existing users. It links to the separate account registration page.

## 2. register.php
This page contains the account registration form and handles new customer registration.


### 3. dashboard.php
Its responsible for 
- Checking whether a user is authenticated.
- Displaying a welcome message.
- Retrieving and displaying meals belonging to the logged-in user.
- Providing links to add and edit meals.
- Processing meal deletion requests.
- Providing access to the logout functionality.

### 4. action.php
Its responsible for:
- Displaying a form for adding new meals.
- Inserting new meal records into the database.
- Retrieving existing meal information for editing.
- Updating meal information.
- Validating meal names, prices and categories.

### 5. logout.php
Its responsible for:
- Starting the current session.
- Clearing session variables.
- Destroying the active session.
- Redirecting the user to the login page.

### 5. db.php
Its responsible for:
- Defining database connection credentials.
- Creating a PDO database connection.
- Configuring PDO to report database errors using exceptions.
- Making the database connection available to other PHP files.

### 6. schema.sql
This file contains the SQL commands required to create the application database and its tables.

### 7. style.css
This file contains the Cascading Style Sheets used to control the visual appearance of the application.


### 8. uploads/
The uploaded files are stored using randomly generated filenames. The corresponding filenames are saved in the `profile_picture` column of the users table.
