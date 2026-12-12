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

## Inventory workflows

- The dashboard (`/`) shows product count, total units, products at or below their minimum stock, and inventory value (`quantity × price`).
- Products (`/products`) can be created, searched by name or SKU, filtered by category, edited, and deleted when they have no movement history. Entering a category name reuses or creates its category record.
- Product quantities start at zero and can only be changed through the product's **Movements** page. Entries and exits are saved with their stock before/after values in the same database transaction. Exits larger than available stock and non-positive quantities are rejected.
- Products with movement history cannot be deleted, preserving the audit trail. When a signed-in user records a movement, its `user_id` is also stored; authentication is not configured in this phase.

The inventory migrations add only the fields needed for descriptions, stock before/after values, and timestamps to an existing schema. They preserve the existing `categories`, `products`, and `stock_movements` tables and records.
