# M Dental clinic

Laravel website for M Dental clinic, with public clinic information, appointment and contact forms, and an authenticated admin area for managing content and requests.

## Stack

- PHP 8.3+
- Laravel 13
- MySQL for a typical local/production setup; PHPUnit tests use in-memory SQLite
- Blade templates and Eloquent ORM
- Vite, Tailwind CSS 4, and Laravel Vite Plugin

## Setup and common commands

Install PHP dependencies and configure the environment:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate