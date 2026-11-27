# Student Enrollment Application

A simple PHP and MySQL web application for managing student enrollment records. It supports adding, viewing, editing, and deleting students through a responsive browser interface.

## Features

- Create a student enrollment record
- View all enrolled students
- Edit student details
- Delete a student record with confirmation
- Duplicate registration-number validation
- Responsive layout for desktop and mobile screens

## Technologies

- PHP
- MySQL/MariaDB
- PDO with prepared statements
- HTML5
- CSS3

## Project Structure

| File | Purpose |
| --- | --- |
| `index.php` | Main page, enrollment form, and student table |
| `connection.php` | MySQL database connection configuration |
| `insert.php` | Handles creation of student records |
| `select.php` | Loads the student list and optional edit record |
| `update.php` | Handles updates to existing student records |
| `delete.php` | Handles deletion of student records |
| `style.css` | Application layout and responsive styles |

## Requirements

- PHP 8.0 or later
- PHP PDO MySQL extension
- MySQL or MariaDB
- A local web server such as Apache, Nginx, or PHP's built-in server

## Database Setup

Create the database and table:

```sql
CREATE DATABASE CAT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE CAT;

CREATE TABLE students (
  regno VARCHAR(50) PRIMARY KEY,
  firstname VARCHAR(100) NOT NULL,
  lastname VARCHAR(100) NOT NULL,
  location VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL
);
```

Create a dedicated database account for the application and grant it access to the `CAT` database:

```sql
CREATE USER 'student_app'@'localhost' IDENTIFIED BY 'replace-with-a-secure-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON CAT.students TO 'student_app'@'localhost';
FLUSH PRIVILEGES;
```

Update the database host, name, username, password, and character set in `connection.php` if they differ from your environment.

## Running the Application

From the project directory, start PHP's built-in server:

```bash
php -S localhost:8000
```

Then open <http://localhost:8000> in a browser.

Alternatively, place the project directory in the document root of Apache or Nginx and open it through the configured virtual host or URL.

## Usage

1. Enter a registration number, first name, last name, location, and email.
2. Select **Add** to create the record.
3. Select **Edit** beside a row to load and modify it.
4. Select **Update** to save changes or **Cancel** to leave edit mode.
5. Select **Delete** and confirm the prompt to remove the record.

## Security Notes

- Store database passwords outside of source control and restrict the database account to the permissions it needs.
- Database identifiers and form values are handled by prepared statements.
- User-provided values are escaped when rendered in the HTML interface.
- The registration number is the unique student key and is read-only while editing.
