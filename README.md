# StockFlow

StockFlow is a Laravel application using MySQL and Tailwind CSS 4.

## Requirements

- PHP 8.2 or newer with the `pdo_mysql` extension enabled
- Composer
- MySQL 8.0 or newer, or MariaDB 10.4 or newer (XAMPP provides MariaDB)
- Node.js 20.19 or newer and npm

## Local setup (PowerShell)

1. Install PHP and JavaScript dependencies:

   ```powershell
   composer install
   npm install
   ```

2. Create `.env` if it does not exist, then set the MySQL connection values:

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

   The defaults use `127.0.0.1:3306`, database `stockflow`, and user `root`.

3. Create the database in MySQL:

   ```sql
   CREATE DATABASE stockflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. Generate the application key, apply migrations, build the assets, and start Laravel:

   ```powershell
   php artisan key:generate
   php artisan migrate
   npm run build
   php artisan serve
   ```

Open `http://127.0.0.1:8000`. During frontend development, run `npm run dev` instead of `npm run build`.

Tailwind is integrated through `@tailwindcss/vite`; styles are in `resources/css/app.css`.
