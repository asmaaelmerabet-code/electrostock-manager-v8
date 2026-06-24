# ElectroStock Manager

ElectroStock Manager is a Laravel + MySQL + Bootstrap web application for an electronics store manager.

## Implemented Features

- Product management (create, update, delete, search, filters).
- Stock management by category and brand.
- Manual sales registration.
- Automatic stock decrement after each sale.
- Profit and revenue statistics (daily, weekly, monthly).
- Dashboard with top products and low-stock alerts.

## Tech Stack

- Laravel 8 (compatible with PHP 8.0 in this environment)
- MySQL
- Bootstrap 5 (CDN in Blade layout)

## Database Design

### Tables

- `categories`: id, name, description, timestamps
- `brands`: id, name, description, timestamps
- `products`: category_id, brand_id, name, sku, description, cost_price, sale_price, stock_quantity, low_stock_threshold, is_active, timestamps
- `sales`: reference, sold_at, total_amount, total_profit, notes, timestamps
- `sale_items`: sale_id, product_id, quantity, unit_cost_price, unit_sale_price, line_total, line_profit, timestamps

### Relationships

- Category has many Products
- Brand has many Products
- Product belongs to Category and Brand
- Sale has many SaleItems
- SaleItem belongs to Sale and Product

## Stock and Profit Logic

- Sale creation runs in a DB transaction.
- Each sale line checks stock before insert.
- `products.stock_quantity` is reduced by sold quantity.
- Line profit formula: `(unit_sale_price - unit_cost_price) * quantity`.
- Sale totals are aggregated from sale lines.

## Project Structure

- Models: `app/Models`
- Controllers: `app/Http/Controllers`
- Routes: `routes/web.php`
- Views: `resources/views`
- Migrations: `database/migrations`
- Seeders: `database/seeders`

## Setup Steps

1. Copy and configure environment:
   - `copy .env.example .env`
2. Set database credentials in `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
3. Install dependencies:
   - `php composer.phar install`
4. Generate app key:
   - `php artisan key:generate`
5. Run migrations and seeders:
   - `php artisan migrate --seed`
6. Start the app:
   - `php artisan serve`

## Useful Routes

- `/` dashboard
- `/products` product CRUD + search/filters
- `/sales` sales list and registration
- `/stock` stock by category/brand + alerts

## Manual Test Checklist

- Create a product with stock 10 and threshold 3.
- Register a sale with quantity 4, verify stock becomes 6.
- Verify sale profit matches expected formula.
- Check daily/weekly/monthly dashboard totals.
- Check low-stock alert appears when stock <= threshold.

## 2-Week OFPPT PFA Development Plan

### Week 1

1. Bootstrap project and base layout.
2. Build migrations and seed base data.
3. Add models and Eloquent relationships.
4. Implement product CRUD.
5. Add search and filtering.
6. Build stock overview page.
7. Implement sale registration transaction.

### Week 2

8. Build dashboard profit/revenue aggregates.
9. Add low-stock alerting.
10. Improve UX and validation.
11. Prepare demo and documentation.
12. Perform final quality checks.
