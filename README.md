# Dairy Farm Management System

A PHP + MySQL web application based on the uploaded Dairy Farm Management System proposal.

## Requirements
- XAMPP (Apache and MySQL)
- PHP 8.0+ recommended
- MySQL/MariaDB
- Modern browser

## Installation
1. Copy the `dairy_farm_management_system` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Check database settings in `config.php` (default XAMPP settings: user `root`, blank password).
6. Visit `http://localhost/dairy_farm_management_system/register.php`.
7. Create the first account. The first account is automatically assigned the admin role.
8. Sign in and start entering farm records.

## Modules
Dashboard, animal registration, milk production, animal health/vaccinations, breeding, calving, feeding, income/expenses, reports, and admin user management.

## Notes
- This is a local development starter application. Change database credentials and configure HTTPS, backups, and production security before public deployment.
- Financial reports use the currency unit entered by the farm; the system does not assume a currency.
- For a fresh installation, import `database.sql` before opening the application.
