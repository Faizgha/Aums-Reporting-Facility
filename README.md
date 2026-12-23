# AUMS Reporting Management System

## Overview

A web application for reporting damaged facilities at Universiti Malaysia Sabah (UMS). It helps students of the Preparatory Centre for Science and Technology (PPST) send complaints faster and follow their progress.

Students report a problem in the PPST or ANNEX building and can attach a photo. Administrators review the reports and update their status.

The system was first built in 2023 by Ahmad Faiz and Ervin. It is now the baseline for a software evolution project in **KK45103 Software Evolution Management**.

**Built with:** PHP, MySQL/MariaDB, HTML, CSS and JavaScript.

## Features

### Visitor

- View the home and information pages, including report history and statistics charts
- Send a message through the contact form

### Student

- Log in and log out
- Reset a forgotten password
- Submit a report with phone number, location, building, details and an optional photo
- View recent reports, and update or delete them
- View the status history of each of their reports (new in v2.0)
- View and update the profile
- Change the password

### Administrator

- Log in with an admin ID
- View a dashboard with report counts by status, charts and recent reports
- Set each report to *not processed yet*, *being processed*, *fixed* or *cancelled*
- See who changed the status of a report and when (status history, new in v2.0)
- Update the admin profile
- Add another administrator

> **Form rules (CR-03):** passwords need 8-64 characters with letters and numbers, phone numbers need 9-12 digits, and photos must be JPG or PNG up to 5 MB.
>
> This is a learning project and is not secure enough for production use. Run it locally only.

## Changes in v2.0

- CR-02: status history for every report, with a database upgrade script (`migrations/v1_to_v2.sql`)

## Getting Started

### Requirements

- [XAMPP](https://www.apachefriends.org/). The database was exported with PHP 8.1.12 and MariaDB 10.4.27
- Windows (image uploads expect the project at `C:\xampp\htdocs\aums`)
- A web browser and Git
- An internet connection for the icons and the pie chart

### Using the system

Complete [Building From Source](#building-from-source) first. Then log in with a test account:

| Role | Page | Login | Password |
| --- | --- | --- | --- |
| Student 1 | `http://localhost/aums/users/login.php` | `student@example.com` | `student123` |
| Student 2 | `http://localhost/aums/users/login.php` | `student2@example.com` | `student123` |
| Student 3 | `http://localhost/aums/users/login.php` | `student3@example.com` | `student123` |
| Administrator | `http://localhost/aums/admin/admin-login.php` | `1234` | `1234` |

1. As a student, select **Make Report**, fill in the form and submit it.
2. As an administrator, open **Manage Report** and update the status.
3. Log in as the student again to see the new status.

## Building From Source

PHP needs no compilation step. Run the project on a local server.

1. Clone the repository into `htdocs`. The folder must be named `aums`, because the pages link to `/aums/...`:

   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/Faizgha/Aums-Reporting-Facility.git aums
   ```

2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, go to the **Import** tab and import `aums.sql`. It creates the `aums` database.
4. The default connection is host `localhost`, user `root`, empty password. If yours differs, update these files:
   - `config.php`
   - `admin/config.php`
   - `users/config.php`
5. Open `http://localhost/aums/home.php`.

If logging in shows `Field 'userid' doesn't have a default value`, run `SET GLOBAL sql_mode='NO_ENGINE_SUBSTITUTION';` in the phpMyAdmin **SQL** tab.

### Upgrading an existing v1.0 database to v2.0

Skip this if you import the current `aums.sql`, it already contains v2.0.

1. Back up the database first (phpMyAdmin: **Export**).
2. In phpMyAdmin select the `aums` database, open the **SQL** tab and run `migrations/v1_to_v2.sql`. It adds the `status_history` table and one baseline row per existing report.
3. To go back to v1.0, run `migrations/v2_to_v1_rollback.sql`. This deletes the status history.

## Acknowledgement

- [Highcharts](https://www.highcharts.com/) and [Google Charts](https://developers.google.com/chart) for the charts
- [Font Awesome](https://fontawesome.com/) for the icons
- [XAMPP](https://www.apachefriends.org/) for the local server

## Contributors

| Name | Original project |
| --- | --- |
| Ahmad Faiz Ghazali Bin Amran ([Faizgha](https://github.com/Faizgha)) | Developer |
| Ervin | Developer |

### KK45103 team

Members working on the software evolution project:

- Ahmad Faiz Ghazali Bin Amran (team leader)
- Lazhuardy Bin Kamshary
- Marcelus Mickelson Anak Mathiew
