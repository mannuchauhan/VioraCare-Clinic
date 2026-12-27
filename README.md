# VioraCare Clinic — Laravel 12 + MySQL

A Laravel conversion of the supplied VioraCare clinic website. It includes the public multilingual website, database-backed appointment and helpdesk forms, a fee list managed from the admin panel, validation, CSRF protection, and login throttling.

## Requirements
- PHP 8.2 or newer
- Composer 2
- MySQL 8 (or compatible MariaDB)
- PHP extensions required by Laravel, including `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`

## Setup (Windows / VS Code)
1. Extract this folder and open it in VS Code.
2. Open Terminal in the `VioraCare_Laravel` folder.
3. Install dependencies:
   ```bash
   composer install
   ```
4. Create environment file:
   ```bash
   copy .env.example .env
   ```
5. Create a MySQL database named `vioracare` in phpMyAdmin / MySQL. Update `DB_USERNAME` and `DB_PASSWORD` in `.env` if needed. The starter uses file-based sessions/cache, so no extra Laravel session/cache tables are needed.
6. Generate the Laravel app key:
   ```bash
   php artisan key:generate
   ```
7. Create tables and sample fee rows:
   ```bash
   php artisan migrate --seed
   ```
8. Start the website:
   ```bash
   php artisan serve
   ```
9. Open `http://127.0.0.1:8000`.

## Admin panel
- URL: `http://127.0.0.1:8000/admin/login`
- Default email: `admin@vioracare.test`
- Default password: `ChangeThis@123`
- Change `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` before deployment. Never use the demo password on a live server.

Admin can view appointment requests, update their status, review helpdesk tickets, and add/remove fee rows. Appointment and helpdesk submissions are stored in MySQL.

## Important before launch
The source design contains sample clinic contact details, a demo doctor profile, placeholder registration/address details, and illustrative fee values. Verify and replace all of these before publishing. This starter does not collect detailed medical records and the forms explicitly discourage sensitive medical information. Add production-grade authentication, HTTPS, privacy notices, backups, and access controls before handling real patient data.

## Common commands
```bash
php artisan optimize:clear
php artisan route:list
php artisan migrate:status
```
