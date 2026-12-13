# Clinic Appointment System

A Laravel learning project for clinic record management. It brings together doctors, patients, and appointments in one application and gives me a place to practice PHP, database design, and Laravel's MVC structure.

## Project overview

- Doctor and patient records are organized with Laravel models, controllers, Blade views, and migrations.
- Laravel Breeze provides authentication; Spatie Laravel Permission is used for roles and permissions.
- Form validation, Eloquent queries, search, and pagination are demonstrated in the record management code.
- Appointments have their own model, migration, controller, and form.

## Code to review

- [`DoctorController.php`](app/Http/Controllers/DoctorController.php): input validation, Eloquent CRUD, search, and pagination.
- [`PatientController.php`](app/Http/Controllers/PatientController.php) and [`app/Http/Requests/`](app/Http/Requests/): patient CRUD and dedicated validation requests.
- [`routes/web.php`](routes/web.php): authenticated resource routes and deletion permissions.
- [`database/migrations/`](database/migrations/): database schema for doctors, patients, and appointments.

Application logic (controllers, validation, migrations, routes) is my own code. View templates use AI-assisted markup on top of logic I wrote myself.

## Run locally

Requirements: PHP 8.2+, Composer, Node.js/npm, and SQLite with the PHP SQLite extension.

```bash
git clone https://github.com/Fares-Awarik/clinic-appointment.git
cd clinic-appointment
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
php artisan db:seed --class=RolesSeeder
npm install
npm run build
php artisan serve
```

The example environment uses SQLite. Open the local URL shown by `php artisan serve`, register an account, and sign in. To use another database, change the `DB_*` values in `.env` before running migrations.

## Appointment reminders

Laravel checks tomorrow's confirmed appointments at 09:00 in `APP_TIMEZONE` (Europe/Istanbul in the example). Appointment times are local wall-clock times. The command skips patients without a valid email address. The worker rechecks the booking and current address when it runs. It skips cancellations, deleted bookings, appointments outside tomorrow and reminders already processed.

Run `php artisan migrate` after updating. On Windows, `.\serve-local.cmd` starts the local server, scheduler and reminders worker together. Otherwise, run these in separate terminals alongside the web server.

```bash
php artisan schedule:work
php artisan queue:work --queue=reminders
```

Keep the scheduler running at 09:00. If it was offline or a booking was confirmed later, run the command manually on the day before the visit.

```bash
php artisan appointments:remind --dry-run
php artisan appointments:remind
```

The first command only counts eligible appointments. The second queues them. A unique job prevents repeated dispatch while waiting. The worker tries up to three times, one minute apart, and records `reminder_sent_at` after the mailer accepts the message.

With `APP_ENV=local`, reminders always use the log mailer and `preview@example.test`. Check `storage/logs/laravel.log` with the default logging setup. A local timestamp records a preview. No email leaves the application. The database queue stores appointment IDs without patient addresses.

## Stack

PHP, Laravel 12, Blade, Eloquent ORM, Laravel Breeze, Spatie Laravel Permission, SQLite for local setup, and Vite/Tailwind CSS for assets.
