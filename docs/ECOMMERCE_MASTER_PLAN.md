# SuperFirst Ecommerce Master Plan

## 1. Project Summary

SuperFirst Ecommerce is a Laravel-based ecommerce and POS platform for managing website sales, in-store sales, order fulfillment, courier delivery, promotions, invoices, and reports from one backend.

## 2. Core Goals

- Manage multiple landing pages from the backend.
- Manage products, categories, brands, colors, sizes, and other attributes.
- Use role-based authentication and permissions.
- Support POS billing for shop counter sales.
- Generate operational and financial reports.
- Manage website setup from the admin panel.
- Manage courier assignment and delivery flow.
- Manage customer orders end to end.
- Manage coupons and discounts.
- Generate invoices and print-ready documents.
- Track delivered, pending, and returned orders.

## 3. Recommended Extra Modules

These are strongly recommended for a real ecommerce business:

- Inventory and stock ledger
- Supplier or vendor management
- Payment method management
- Tax and shipping charge rules
- Return and refund management
- Expense management
- Customer address book
- Notification system (email, SMS, WhatsApp)
- Banner and campaign scheduler
- Audit log

## 4. System Users

### Super Admin

- Full access to every module
- Manages roles, permissions, settings, and users

### Admin

- Manages catalog, orders, reports, couriers, coupons, invoices, and settings

### Manager

- Manages products, stock, reports, and order operations

### POS Operator

- Handles POS sales and invoice generation

### Courier

- Views assigned deliveries and updates delivery status

### Customer

- Registers, places orders, tracks order history, and downloads invoices

## 5. Functional Modules

### 5.1 Multi Landing Page Management

- Create unlimited landing pages
- Dynamic slug and SEO metadata
- Drag-and-drop style content sections
- Banner, hero, CTA, testimonial, featured products, FAQ sections
- Assign products, categories, and campaigns to landing pages
- Publish, draft, schedule publish

### 5.2 Product Management

- Product CRUD
- Category, subcategory, brand, color, size, unit, and tag management
- Product images and gallery
- SKU and barcode
- Cost price, sale price, discount price
- Stock quantity and low-stock alert
- Product status: draft, active, inactive
- Product type: simple, variant
- Featured, trending, new-arrival flags

### 5.3 User Management and RBAC

- Admin and staff login
- Customer registration and login
- Role management
- Permission management
- Staff activation and suspension
- Password reset and profile management

### 5.4 POS

- Fast product search
- Barcode search
- Add to cart
- Walk-in customer sale
- Existing customer selection
- Discount and tax calculation
- Invoice print
- Daily POS closing summary

### 5.5 Reports

- Sales report
- Order report
- Product report
- Stock report
- Courier performance report
- Coupon usage report
- Invoice report
- Delivery status report
- POS daily report

### 5.6 Website Setup Management

- Website name, logo, favicon
- Contact information
- Social links
- Footer management
- Home page sections
- Payment settings
- Delivery charge settings
- Email configuration
- Invoice settings

### 5.7 Courier System

- Courier company CRUD
- Delivery zone setup
- Delivery charge by area
- Assign courier to order
- Track shipment status
- COD collection status

### 5.8 Order Management

- Customer order list
- Order details
- Order status workflow
- Payment status
- Fulfillment status
- Manual order creation from admin
- Cancel, hold, packed, shipped, delivered, returned states

### 5.9 Coupon Management

- Fixed amount or percentage coupon
- Start and end date
- Usage limit
- Minimum purchase amount
- Coupon status
- Product or category based coupon rules

### 5.10 Invoice Management

- Auto invoice number
- Printable invoice
- POS invoice
- Online order invoice
- Company details in invoice
- Payment and delivery status in invoice

### 5.11 Delivery and Delivered Module

- Delivery status update
- Delivery boy or courier assignment
- Delivered confirmation
- Partial delivery tracking if needed
- Return-to-origin and failed delivery status

## 6. Proposed Database Entities

### Core Catalog

- users
- roles
- permissions
- brands
- categories
- subcategories
- colors
- sizes
- attributes
- attribute_values
- products
- product_variants
- product_images
- stocks
- stock_movements

### Marketing and CMS

- landing_pages
- landing_page_sections
- banners
- coupons
- coupon_usages

### Sales and Orders

- customers
- customer_addresses
- carts
- orders
- order_items
- payments
- invoices
- invoice_items
- deliveries
- couriers
- courier_zones

### POS and Finance

- pos_sales
- pos_sale_items
- cash_registers
- expenses

### Settings and Logs

- settings
- activity_logs
- notifications

## 7. Order Status Workflow

- pending
- confirmed
- processing
- packed
- shipped
- out_for_delivery
- delivered
- cancelled
- returned
- failed_delivery

## 8. Suggested Technology Stack

- Backend: Laravel 12
- Frontend: Blade + Tailwind CSS
- Auth UI: Laravel Breeze
- RBAC: Spatie Laravel Permission
- Database: MySQL for production, SQLite for quick local bootstrap
- Queue: Laravel queue
- Media library: later phase if multiple product images become complex
- Reporting: Eloquent + export package in later phase

## 9. Development Phases

### Phase 1: Foundation

- Laravel setup
- Authentication
- Role and permission system
- Project documentation
- Basic dashboard

### Phase 2: Master Data

- Brand, category, color, size, attribute modules
- Product and variant module
- Media upload

### Phase 3: Sales Flow

- Cart and checkout
- Order management
- Coupon module
- Invoice module

### Phase 4: POS and Courier

- POS module
- Courier module
- Delivery workflow

### Phase 5: CMS and Reports

- Multi landing page builder
- Website settings
- Business reports

### Phase 6: Hardening

- Validation and policy rules
- Audit log
- Notifications
- Performance tuning
- Automated tests

## 10. Minimum Viable Delivery

For the first production-ready release, the priority should be:

- Authentication and RBAC
- Product and category management
- Orders
- Coupons
- Invoices
- Courier and delivery status
- Reports dashboard
- Website settings

## 11. Current Starter Work Completed

- Fresh Laravel application initialized
- Laravel Breeze authentication installed
- Spatie permission package installed
- Permission tables published
- Seed-ready roles and permissions prepared
- Project home page and starter dashboard created
- Category management module created
- Brand management module created
- Color management module created
- Size management module created
- Attribute management module created
- Product management foundation created
- Product variants, product images, and stock movement tables created
- Attribute values module created
- Product variant management screens created
- Product image upload screens created
- Inventory adjustment screens created
- Automatic variant generation from attribute values created
- Variant attribute-value pivot storage created
- Bulk variant update tools created
- Richer inventory entry workflow with movement types and references created
- Supplier management module created
- Supplier-linked purchase entry workflow created
- Purchase history dashboard created
- Supplier analytics dashboard created
- Gallery ordering controls created
- Variant-specific gallery grouping created
- Bulk variant deletion tools created
- Missing variant regeneration tools created
- Order management foundation created
- Order item and order status workflow created
- Coupon management foundation created
- Coupon CRUD and validation workflow created
- Invoice foundation created
- Order-linked invoice generation workflow created
- Courier management foundation created
- Order-linked delivery workflow created
- Landing page management foundation created
- Public home page bound to managed landing content
- Reports dashboard foundation created
- Website setup foundation created
- Invoice print formatting created
- Invoice HTML export workflow created

## 12. Immediate Next Tasks

1. Add supplier performance filters and exportable analytics.
2. Add drag-and-drop gallery sorting and richer variant media actions.
3. Add courier tracking links and delivery activity logs.
4. Expand landing pages into multi-layout sections and publish scheduling.
5. Expand reports with exports and chart widgets.
6. Add PDF invoice generation and branded email sending.

## 13. Default Seed Credentials

- Email: admin@superfirst.test
- Password: password

## 14. Notes

- This document is the full master specification and implementation roadmap.
- Large modules should be built phase by phase to keep the system stable.
- The current project already contains the foundation layer and can now continue into database and module development.
