# M Dental clinic

A Laravel website for M Dental clinic with public clinic information, appointment requests, and an authenticated content-management area.

## Requirements

- PHP 8.3 or later with PDO MySQL, Fileinfo, and Mbstring enabled
- Composer
- MySQL

## Local setup

1. Create a MySQL database named `dental_hospital` (use `utf8mb4` and `utf8mb4_unicode_ci`).
2. Install dependencies and configure the environment:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

3. Set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`. The example is configured for a local MySQL server and the `dental_hospital` database.
4. Run database migrations and populate the editable site defaults:

   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Create the first administrator using the interactive prompts:

   ```powershell
   php artisan admin:create
   ```

6. Start the development server:

   ```powershell
   php artisan serve
   ```

Visit `http://127.0.0.1:8000`. The administrator sign-in is at `/admin/login`.

## Included features

- Responsive homepage and pages for About, owner vision, treatments and oral health services (both with category groupings and detail pages), facilities, doctors and staff, testimonials, gallery, and contact.
- Appointment request and contact forms with server-side validation and database storage.
- Admin-managed homepage/page/contact settings and create, edit, publish, reorder, and delete tools for public content.
- Admin-managed treatment page copy, treatment categories, descriptions, photos, ordering, and publication status.
- Admin-managed services page copy, service categories, descriptions, photos, ordering, and publication status.
- Admin-only appointment status management and private contact-message inbox.
- Public content images stored on Laravel's public disk. Run `php artisan storage:link` to serve uploads.
- Testimonials are only visible when an administrator publishes them.

The initial seed includes general service and treatment-information examples. Review and update this copy, and add verified clinic-specific contact details, staff profiles, and approved patient testimonials in the admin area before launch.

Run automated tests with `php artisan test`.
