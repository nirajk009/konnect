# Konnect

Konnect uses CodeIgniter 4 for the public website, the admin panel and the mobile API. The PHP entry point is `public/index.php`. The database settings come from `.env`.

## Local setup

1. Use PHP 8.2 with the intl, mbstring and mysqli extensions. Run `composer install`.
2. Copy `.env.example` to `.env` and set the local URL and database connection. Use an isolated local database with a compatible schema.
3. Make `writable/` writable. Serve the site from `public/` and map `/assets/` and `/uploads/` to the corresponding project directories.
4. Run `php spark serve --host 127.0.0.1 --port 8080`. Check `/`, `/admin` and `/api/settings`.

## Code layout

- `app/Config/Routes.php` defines routes and dispatches controller methods for dynamic API and admin paths.
- `app/Controllers/Front`, `Admin` and `Api` handle public pages, administration and mobile requests.
- `app/Libraries` contains membership, networking and business logic, along with adapters for older CodeIgniter code. The language adapter still uses `application/language`.
- `Resources/Database` contains incremental SQL changes. A fresh installation also needs the underlying schema.

Keep credentials, database dumps, uploads, runtime files and the separate Flutter checkout out of Git.
