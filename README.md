# NathiSiConnected

A PHP and MySQL municipal incident reporting system for Makhanda (Makana Local Municipality). Residents report faults and incidents in their ward, councillors track and assign them, and administrators manage users and the system.

Built as a group university project for BA Information Systems at Rhodes University.

## Features

- **Incident reporting:** residents log an incident with type, description, priority, address, ward and an optional photo
- **Role-based access:** Resident, Councillor, Communications Officer and Administrator, each with their own view
- **Account approval:** residents are approved automatically; councillors, officers and administrators wait for an administrator to approve them
- **Ticket management:** councillors see tickets for their own ward, search by ticket ID, assign tickets to a department and add comments
- **Incident dashboard:** Google Charts bar charts by incident type and priority
- **Notices and events:** posted and approved through management pages
- **Account recovery:** password reset using security questions (answers are stored hashed)
- **Security:** hashed passwords, prepared statements on database queries, escaped output

## Tech stack

PHP, MySQL / MariaDB, HTML, CSS, JavaScript, Google Charts

## Setup (local, using XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this project folder into `C:\xampp\htdocs\NathiSiConnected`.
3. Open `http://localhost/phpmyadmin` and create a new database called `nathisi`.
4. Select the `nathisi` database, click **Import**, and import these two files in order:
   1. `database/schema.sql` (creates the tables)
   2. `database/starter_data.sql` (adds wards 1 to 12, ticket statuses and service categories)
5. Check `db_connect.php`. It uses the XAMPP defaults (`root`, no password, database `nathisi`). Change them if your setup differs.
6. Create the `images` folder inside the project if it does not exist. Uploaded incident photos are saved there.
7. Open `http://localhost/NathiSiConnected/login.php`.

## Creating the first administrator

New administrator accounts must be approved by an existing administrator, so the first one is approved directly in the database.

1. Go to `signupPage.php` and register an account with the role **System Administrator**.
2. In phpMyAdmin, open the **SQL** tab for the `nathisi` database and run (use your username):

```sql
UPDATE generalusers SET accountstatus = 1 WHERE Username = 'your_username';
```

3. Log in. You can now approve other users from the administrator pages.

## Project structure

```
NathiSiConnected/
|-- database/        schema.sql and starter_data.sql
|-- docs/            system design specification and UI wireframes
|-- images/          uploaded incident photos (not tracked by Git)
|-- *.php            application pages
|-- style.css        shared styles
```

## Screenshots

_Add screenshots of the login page, incident form, dashboard and admin portal here._

## Authors

- Sesethu Matyolo
- Liyema Banzi
- Anesu Badalani
- Shamain Sibuye
- Karabo Makola

BA Information Systems, Rhodes University
