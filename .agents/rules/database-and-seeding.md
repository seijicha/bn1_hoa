# Database Migrations, Schema Design & Seeding Rules

## 1. Modifying Schema & Migrations (STRICT PROHIBITION of Add/Drop Migrations)

- **Always Modify Origin Migrations**:
  - Never create separate `add_column_*`, `drop_column_*`, or alter migration files during development.
  - Always locate and directly modify the original source/origin migration file defining the table.
- **Always Refresh Migrations**:
  - Whenever schema changes are made, run `php artisan migrate:fresh --seed` (or `php artisan migrate:refresh --seed`) to rebuild and reseed the database from its original schema definitions.

## 2. Dynamic UI Data & Seeding (STRICT PROHIBITION of Static / Mock UI Data)

- **No Static or Hardcoded Mock Data in UI**:
  - Blade views, components, and templates must never rely on hardcoded static data or inline mock arrays for dynamic business entities (e.g. users, advisories, bookings, amenities, gate passes, dues).
- **Always Create and Maintain Seeders**:
  - Every UI feature, component, and data entity must be backed by an Eloquent model and populated via database seeders (`database/seeders/`).
  - Seeders must be registered in `DatabaseSeeder.php` so that `php artisan migrate:fresh --seed` immediately provides realistic, fully functional data for the entire application.
