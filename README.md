# Products CRUD — Laravel 11

A simple Laravel application for creating, viewing, updating, and deleting products, backed by MySQL.

## Features

- Full CRUD for `Product` (name, description, price, stock)
- Form validation with error messages
- Bootstrap-styled views (list, create, edit, show)
- Pagination on the product list
- Database factory + seeder for sample data

## Requirements

- PHP 8.2+
- Composer
- MySQL 5.7+ (or MariaDB)

## Setup

1. **Install dependencies**

   ```bash
   composer install
   ```

2. **Copy the environment file**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Create the MySQL database**

   ```sql
   CREATE DATABASE laravel_products;
   ```

   Then edit `.env` and set your MySQL credentials:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_products
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

4. **Run migrations** (creates the `products` table)

   ```bash
   php artisan migrate
   ```

5. **(Optional) Seed sample data**

   ```bash
   php artisan db:seed
   ```

6. **Start the development server**

   ```bash
   php artisan serve
   ```

   Visit **http://localhost:8000** — it redirects to `/products`.

## Project structure

```
app/Http/Controllers/ProductController.php   # CRUD logic
app/Models/Product.php                       # Eloquent model
database/migrations/..._create_products_table.php
database/factories/ProductFactory.php
database/seeders/DatabaseSeeder.php
resources/views/products/                    # index, create, edit, show, _form
resources/views/layouts/app.blade.php        # shared layout
routes/web.php                               # Route::resource('products', ...)
```

## Routes

| Method | URI                     | Action  | Route name        |
|--------|-------------------------|---------|--------------------|
| GET    | /products               | index   | products.index     |
| GET    | /products/create        | create  | products.create    |
| POST   | /products                | store   | products.store     |
| GET    | /products/{product}      | show    | products.show      |
| GET    | /products/{product}/edit | edit    | products.edit      |
| PUT    | /products/{product}       | update  | products.update    |
| DELETE | /products/{product}       | destroy | products.destroy   |

## Notes

This project was generated as a complete file structure (no `vendor/` folder included). Running `composer install` will download Laravel and all dependencies before it can be served.
