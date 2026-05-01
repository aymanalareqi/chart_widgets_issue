# Filament Chart Widgets Centering Issue (RTL) Reproduction

This project is a minimal Laravel/Filament installation used to reproduce a centering issue with chart widgets when the application is in RTL mode.

## Installation

Follow these steps to set up the project locally:

1. **Clone the repository** (if you haven't already).
2. **Install dependencies**:
   ```bash
   composer install
   ```
3. **Set up the environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Configure the database**:
   The project is configured to use SQLite by default. Create the database file:
   ```bash
   touch database/database.sqlite
   ```
5. **Run migrations and seeders**:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Note: The seeder creates a demo user: `admin@example.com` / `password`.*

## Reproducing the Issue

1. **Start the development server**:
   ```bash
   php artisan serve
   ```
2. **Access the Admin Panel**:
   Go to [http://localhost:8000/admin/login](http://localhost:8000/admin/login).
3. **Login**:
   - **Email**: `admin@example.com`
   - **Password**: `password`
4. **Observe the Dashboard**:
   - The application locale is set to `ar` (Arabic) in `.env`, which forces Filament into RTL mode.
   - Look at the various chart widgets on the dashboard (Bar, Line, Pie, etc.).
   - Notice that the charts are not centered within their containers, specifically in RTL mode.
   - **Note**: If you change `APP_LOCALE=en` in `.env`, the charts will be correctly centered in LTR mode.

## Environment Details
- **PHP**: 8.4
- **Laravel**: 13
- **Filament**: 4,5
