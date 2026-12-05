# Laravel Inventory System

An inventory and stock management app built with **Laravel 11** and **MySQL**: products, categories, signed stock movements, low-stock alerts.

## Features

- Products with SKU, category, unit price (stored as integer cents) and reorder level
- Stock is derived from signed movements (in = +, out = -), never a mutable counter: the history is the truth
- Withdrawals that would drive stock negative are rejected server-side
- Low-stock banner and row highlighting when stock <= reorder level
- Eloquent relationships, `withSum` aggregates, form validation, dark Blade UI

## Setup

```bash
composer create-project laravel/laravel inventory
# copy this repo's app/, routes/, database/ and resources/ over it
cp .env.example .env   # set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan migrate
php artisan serve
```

Seed a category first (e.g. `Category::create(['name' => 'Accessories'])` in tinker), then add products from the UI.

## Structure

```
app/Models/{Category,Product,StockMovement}.php
app/Http/Controllers/{ProductController,StockMovementController}.php
app/Http/Requests/StoreProductRequest.php
database/migrations/2026_01_01_000001_create_inventory_tables.php
resources/views/products/index.blade.php
routes/web.php
```

This repository contains the application code (not a full Laravel skeleton).

## Development note

Written against Laravel 11 / PHP 8.2 conventions and statically reviewed; not yet executed in a live environment. Please open an issue if the setup hits a snag.
