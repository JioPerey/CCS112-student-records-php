# Rollbook, a Student Record Management System

CCS112 Laboratory 2 for Group 13. Developed by Jio Perey, Raymarc Pasague and Jillian Tabanganay.

A small database driven web app built with PHP, MySQL, HTML5 and plain CSS. You can add a student, view all saved students, edit a student, and delete a student. These are the four CRUD operations.

## Selected Domain

Student Record Management

## Scope

Laboratory 1 built CREATE and READ. Laboratory 2 adds UPDATE and DELETE and checks that all four work together on the same database.

## Screenshots

### Students page (READ)

![Students page listing every saved student](screenshots/01_students_list.png)

### New Student form (CREATE)

![Empty New Student form](screenshots/02_new_student_form.png)

### Validation feedback

![Form showing error messages under invalid fields](screenshots/03_validation_errors.png)

### Student added

![Students page with a success message after adding a student](screenshots/04_student_added.png)

### Edit form filled in (UPDATE)

![Edit Student form filled in with the saved values](screenshots/05_edit_form.png)

### Student updated

![Students page with the updated row highlighted](screenshots/06_student_updated.png)

### Delete confirmation (DELETE)

![Dialog asking to confirm deleting a student](screenshots/07_delete_confirmation.png)

### Student deleted

![Students page with a message saying the student was deleted](screenshots/08_student_deleted.png)

### Invalid or missing id

![Student not found message for an id that does not exist](screenshots/09_student_not_found.png)

### Mobile view

![Students page on a phone sized screen](screenshots/10_mobile_view.png)

## Database

The database name is `student_records_db` and the table name is `students`. The table did not change from Laboratory 1.

| Column | Type | Notes |
| --- | --- | --- |
| id | INT UNSIGNED | Auto increment primary key |
| student_number | VARCHAR(10) | Required and unique |
| first_name | VARCHAR(50) | Required |
| last_name | VARCHAR(50) | Required |
| email | VARCHAR(100) | Required and unique |
| birth_date | DATE | Required |
| gender | VARCHAR(20) | Required |
| course | VARCHAR(100) | Required |
| year_level | TINYINT UNSIGNED | Required |
| contact_number | VARCHAR(13) | Required |
| created_at | TIMESTAMP | Set automatically when the record is saved |

## Technologies

PHP 8 with PDO, MySQL or MariaDB, HTML5, plain CSS and a small plain JavaScript file. No CSS framework is used. The font is Reddit Sans from Google Fonts. Without internet the page falls back to the system font.

## Setup Instructions

1. Install XAMPP and open the XAMPP Control Panel. Start Apache and MySQL.
2. Put the project folder inside `htdocs`. On Windows this is usually `C:\xampp\htdocs\CCS112-student-records-php`.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Click the Import tab, choose `database/project.sql`, and click Import. This creates the database, the table and five sample students.
5. Open `db.php` and check the settings. It uses host `127.0.0.1`, port `3306`, username `root` and an empty password, which are the XAMPP defaults.
6. Open `http://localhost/CCS112-student-records-php/` in your browser.

## How to Use the Application

1. The records page (`index.php`) lists every saved student.
2. Click New Student to open the form (`create.php`). Fill in every field and click Save Student.
3. Click Edit on any row to open `edit.php`. The form is already filled in with that student's saved values. Change what you need and click Update Student.
4. Click Delete on any row. A dialog asks you to confirm. Click Cancel to keep the record, or Delete Student to remove it.
5. After every add, update or delete, you go back to the records page and a message in the top right tells you what happened.

## How the App Finds the Right Record

Every student has an `id`, which is the primary key of the table.

For UPDATE, the Edit button links to `edit.php?id=5`. The page reads the id, checks that it is a whole number, and loads that one student with a prepared SELECT. The id is sent again in a hidden field when the form is submitted. The id is never shown as an input, so it cannot be edited. The UPDATE uses `WHERE id = :id`, so only that student changes.

For DELETE, the Delete button opens a confirmation dialog that holds a small form. The form sends the id to `delete.php` with the POST method. A plain link cannot delete anything, because `delete.php` refuses any request that is not POST. The page checks the id, makes sure the student still exists, and then runs a prepared DELETE with `WHERE id = :id`.

If the id is missing, is not a number, or belongs to a student that no longer exists, the app shows a clear message and changes nothing.

## How Prepared Statements Are Used

Every query that uses a value from the user is a PDO prepared statement. The SQL is written with placeholders such as `:id` and `:email`, and the real values are passed separately to `execute()`. The database treats those values as plain data, so text typed into a form can never change the SQL itself. This protects INSERT, SELECT, UPDATE and DELETE from SQL injection. All of these queries live in `includes/student_repository.php`.

## Validation Rules

- Student number must look like 2026-00001 and must be unique.
- First name and last name can only have letters, spaces, periods, hyphens and apostrophes.
- Email must be a valid address and must be unique.
- Birth date must be a real date, not in the future, and the student must be at least 15 years old.
- Gender, course and year level must be chosen from the lists.
- Contact number must be a Philippine mobile number like 09123456789 or +639123456789.

When you edit a student, the unique checks skip that same student. This way you can save a record without changing its email or student number.

The forms use the `novalidate` attribute on purpose. It stops the browser from checking the fields first, so the server side validation can be shown and tested.

## Security

- All queries that use form or URL values are PDO prepared statements.
- Ids from the URL or a form are checked on the server before they are used.
- DELETE only works through a POST request after the user confirms.
- Every value shown on a page is escaped with `htmlspecialchars` through the `escapeOutput` function.
- Database errors are written to the server log. The user only sees a short friendly message.

## File Structure

```
CCS112-student-records-php/
├── index.php                         READ page with Edit and Delete on each row
├── create.php                        CREATE page with validation and insert
├── edit.php                          UPDATE page that loads, validates and saves changes
├── delete.php                        DELETE handler that only accepts POST
├── db.php                            reusable PDO database connection
├── includes/
│   ├── header.php                    shared page top, sidebar and messages
│   ├── footer.php                    shared page footer with links and team
│   ├── functions.php                 helper functions, dropdown options, flash messages
│   ├── form_helpers.php              small helpers used by the student form
│   ├── student_form.php              the student form shared by create and edit
│   ├── icons.php                     the small line icons used in the pages
│   ├── validation.php                server side validation functions
│   └── student_repository.php        SELECT, INSERT, UPDATE and DELETE functions
├── assets/
│   ├── css/style.css                 all styles, written in plain CSS
│   └── js/
│       ├── app.js                    mobile menu, message close and delete dialog
│       └── date-picker.js            the custom calendar for the birth date field
├── database/
│   └── project.sql                   database structure and sample records
├── screenshots/                      demo screenshots
└── README.md
```

## Testing Done

- [x] Adding and viewing students still work from Laboratory 1.
- [x] Each row has an Edit button that opens the correct student.
- [x] The edit form is filled in with the saved values.
- [x] Valid changes update only the selected student.
- [x] Missing or invalid values are rejected with a clear message.
- [x] Using an email or student number that belongs to another student is rejected.
- [x] A missing id, a text id like `abc`, and an id that does not exist all show "Student not found".
- [x] Each row has a Delete button.
- [x] The app asks for confirmation before deleting.
- [x] Clicking Cancel does not delete the student.
- [x] Confirming deletes only the selected student.
- [x] Opening `delete.php` in the address bar does not delete anything.
- [x] The records page shows the latest data after every change.
- [x] The records page shows "No records found." when the table is empty.
- [x] The layout works on desktop, tablet and phone sized screens.

## Troubleshooting

- If you see a database connection message, make sure MySQL is running in XAMPP and that `db.php` has the right port, username and password.
- If the records page says the students table is missing, import `database/project.sql` again.
- Importing `project.sql` again resets the students table to the five sample records.
