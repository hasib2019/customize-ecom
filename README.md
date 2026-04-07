# SuperFirst Ecommerce

Laravel-based ecommerce and POS starter project prepared for:

- Multi landing page management from backend
- Product, category, brand, color, size, and attribute management
- Role-based authentication and user management
- POS
- Reports
- Website setup management
- Courier system
- Orders
- Coupons
- Invoices
- Delivery tracking

## Current Status

The project currently includes:

- Fresh Laravel 12 application
- Laravel Breeze authentication scaffolding
- Spatie role and permission foundation
- Starter homepage
- Starter admin dashboard
- Category management CRUD
- Brand management CRUD
- Color management CRUD
- Size management CRUD
- Attribute management CRUD
- Product management foundation
- Inventory movement foundation
- Attribute values CRUD
- Product variant management
- Product image upload management
- Inventory adjustment screens
- Automatic variant generation
- Bulk variant update tools
- Rich inventory movement entry
- Supplier management CRUD
- Supplier-linked purchase entries
- Purchase history dashboard
- Supplier analytics dashboard
- Gallery ordering controls
- Variant-specific gallery grouping
- Bulk variant deletion tools
- Missing variant regeneration tools
- Order management foundation
- Order item and status workflow
- Coupon management foundation
- Coupon CRUD and validation workflow
- Invoice foundation
- Order-linked invoice workflow
- Courier management foundation
- Order-linked delivery workflow
- Landing page management foundation
- Public home page bound to landing content
- Reports dashboard foundation
- Website setup foundation
- Invoice print formatting
- Invoice HTML export workflow
- Master planning document for full ecommerce scope

## Documentation

Main project document:

- `docs/ECOMMERCE_MASTER_PLAN.md`

## Default Login

- Email: `admin@superfirst.test`
- Password: `password`

## Local Setup

```bash
composer install
php artisan migrate --seed
php artisan storage:link
npm install
npm run dev
php artisan serve
```

## Recommended Next Build Steps

1. Confirm MySQL credentials in `.env`.
2. Add supplier performance filters and exportable analytics.
3. Add drag-and-drop gallery sorting and richer variant media actions.
4. Add courier tracking links, delivery logs, and richer landing page sections.
5. Expand reports with exports and chart widgets.
6. Add PDF invoice generation and branded email sending.
