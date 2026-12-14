PROJECT TITLE
Rollbook, a Student Record Management System (CCS112 Laboratory 2)
Group 13. Jio Perey, Raymarc Pasague and Jillian Tabanganay.

SELECTED DOMAIN
Student Record Management

SCOPE
Laboratory 1 built CREATE and READ. Laboratory 2 adds UPDATE and DELETE, so the app now does all four CRUD operations on the same database.

DATABASE NAME
student_records_db
Table name is students. The table did not change from Laboratory 1.
Columns are id, student_number, first_name, last_name, email, birth_date, gender, course, year_level, contact_number and created_at.

TECHNOLOGIES
PHP 8 with PDO, MySQL or MariaDB, HTML5, plain CSS and a small plain JavaScript file. No CSS framework is used.

SETUP INSTRUCTIONS
1. Install XAMPP and open the XAMPP Control Panel. Start Apache and MySQL.
2. Put the project folder inside htdocs. On Windows this is usually C:\xampp\htdocs\CCS112-student-records-php.
3. Open http://localhost/phpmyadmin in your browser.
4. Click the Import tab, choose database/project.sql, and click Import. This creates the database, the table and five sample students.
5. Open db.php and check the settings. It uses host 127.0.0.1, port 3306, username root and an empty password, which are the XAMPP defaults.
6. Open http://localhost/CCS112-student-records-php/ in your browser.

HOW TO RUN AND USE THE APPLICATION
1. The records page (index.php) lists every saved student.
2. Click New Student to open the form (create.php). Fill in every field and click Save Student.
3. Click Edit on any row to open edit.php. The form is filled in with that student's saved values. Change what you need and click Update Student.
4. Click Delete on any row. A dialog asks you to confirm. Click Cancel to keep the record, or Delete Student to remove it.
5. After every add, update or delete, you go back to the records page and a message tells you what happened.

HOW THE APP FINDS THE RIGHT RECORD
Every student has an id, which is the primary key of the table.
For UPDATE, the Edit button links to edit.php?id=5. The page checks that the id is a whole number and loads that student with a prepared SELECT. The id is sent again in a hidden field when the form is submitted, so it cannot be edited. The UPDATE uses WHERE id = :id, so only that student changes.
For DELETE, the Delete button opens a confirmation dialog with a small form. The form sends the id to delete.php with the POST method. delete.php refuses any request that is not POST, checks the id, makes sure the student still exists, and then runs a prepared DELETE with WHERE id = :id.
If the id is missing, is not a number, or belongs to a student that no longer exists, the app shows a clear message and changes nothing.

HOW PREPARED STATEMENTS ARE USED
Every query that uses a value from the user is a PDO prepared statement. The SQL has placeholders such as :id and :email, and the real values are passed separately to execute(). The database treats those values as plain data, so typed text can never change the SQL. All of these queries are in includes/student_repository.php.

VALIDATION RULES
Student number must look like 2026-00001 and must be unique.
First name and last name can only have letters, spaces, periods, hyphens and apostrophes.
Email must be a valid address and must be unique.
Birth date must be a real date, not in the future, and the student must be at least 15 years old.
Gender, course and year level must be chosen from the lists.
Contact number must be a Philippine mobile number like 09123456789 or +639123456789.
When you edit a student, the unique checks skip that same student.

SECURITY
All queries that use form or URL values are PDO prepared statements.
Ids from the URL or a form are checked on the server before they are used.
DELETE only works through a POST request after the user confirms.
Every value shown on a page is escaped with htmlspecialchars through the escapeOutput function.

FILE STRUCTURE
index.php                         READ page with Edit and Delete on each row
create.php                        CREATE page with validation and insert
edit.php                          UPDATE page that loads, validates and saves changes
delete.php                        DELETE handler that only accepts POST
db.php                            reusable PDO database connection
includes/header.php               shared page top, sidebar and messages
includes/footer.php               shared page footer with links and team
includes/functions.php            helper functions, dropdown options, flash messages
includes/form_helpers.php         small helpers used by the student form
includes/student_form.php         the student form shared by create and edit
includes/icons.php                the small line icons used in the pages
includes/validation.php           server side validation functions
includes/student_repository.php   SELECT, INSERT, UPDATE and DELETE functions
assets/css/style.css              all styles, written in plain CSS
assets/js/app.js                  mobile menu, message close and delete dialog
assets/js/date-picker.js          the custom calendar for the birth date field
database/project.sql              database structure and sample records
screenshots/                      demo screenshots

TROUBLESHOOTING
If you see a database connection message, make sure MySQL is running in XAMPP and that db.php has the right port, username and password.
If the records page says the students table is missing, import database/project.sql again.
Importing project.sql again resets the students table to the five sample records.
