# Laravel Inventory System

An inventory and stock management app built with **Laravel** (11, 12 or 13) and **MySQL** (SQLite works out of the box): products, categories, signed stock movements, low-stock alerts.

## Screenshots

![Inventory](screenshots/inventory.png)

On a 375px phone:

<img src="screenshots/mobile.png" alt="Mobile view" width="260">

## Features

- Products with SKU, category, unit price (stored as integer cents) and reorder level
- Stock is derived from signed movements (in = +, out = -), never a mutable counter: the history is the truth
- Withdrawals that would drive stock negative are rejected server-side
- Low-stock banner and row highlighting when stock <= reorder level
- Eloquent relationships, `withSum` aggregates, form validation, dark Blade UI

## Setup

Requires PHP 8.2+ and Composer.

```bash
composer create-project laravel/laravel inventory
cd inventory
```

Copy this repo's `app/`, `routes/`, `database/`, `resources/` and `tests/` folders over the new project (accept overwriting), then:

```bash
rm tests/Feature/ExampleTest.php   # the stock example test expects the default welcome page
php artisan migrate --seed
php artisan serve
```

A fresh Laravel project uses SQLite by default, so no database setup is needed. To use MySQL instead, set `DB_CONNECTION=mysql` and the `DB_*` values in `.env` and create the database before running `php artisan migrate`.

`--seed` creates four starter categories (Accessories, Displays, Ergonomics, Storage), so you can add products from the UI right away.

## Tests

```bash
php artisan test
```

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

Tested on a fresh Laravel 13 project (PHP 8.x, SQLite): feature tests cover the full create / update / delete flow, validation and page rendering, and the dev server serves the pages. The MySQL connection itself was not exercised, only Laravel's database layer on SQLite.

## Responsive layout

Verified on a fresh Laravel install (tests pass, pages loaded in Chrome at 375, 768 and 1280px, no console errors). The views adapt to phones (375px), tablets (768px) and desktops: forms wrap, tables scroll horizontally inside their container, and buttons keep touch-friendly sizes.
