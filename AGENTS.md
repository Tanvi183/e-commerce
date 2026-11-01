# Oversize Bazar - Project Documentation & Agent Guide

## Project Overview & Philosophy
- **Name:** Oversize Bazar (E-commerce Platform)
- **Framework:** Laravel 12 (PHP 8.2+)
- **Core Integrations:** Spatie Permissions, UddoktaPay, ShurjoPay, ShoppingCart, Facebook Business SDK
- **Origin:** Pulled from cPanel host `cloudzenhost.com` (`oversize`) via SSH/SFTP

## Workspace & Codebase Tree
```text
oversizebazar/
├── app/                  # Application controllers, models, middleware, providers
├── bootstrap/            # Application bootstrap and cache
├── config/               # Configuration files (auth, database, services, etc.)
├── database/             # Migrations, seeders, factories
├── lang/                 # Localization strings
├── public/               # Public assets and entry point
├── resources/            # Views, components, css/js source
├── routes/               # Web, API, and console routes
├── storage/              # File uploads, logs, framework storage
├── tests/                # Automated feature and unit tests
├── .env                  # Environment configuration
├── artisan               # Laravel CLI tool
├── composer.json         # PHP dependencies
└── package.json          # Frontend build tooling
```

## Critical Architectural Rules & Invariants
- **Authentication & Roles:** Powered by `spatie/laravel-permission` and Laravel UI / Sanctum.
- **Payment Gateways:** Integrated with UddoktaPay (`uddoktapay/laravel-sdk`) and ShurjoPay (`shurjopayv2/laravel8`).
- **Environment:** Local `.env` needs valid local database credentials and app key.

## Build, Test & Run Workflow
```bash
# 1. Install PHP dependencies
composer install

# 2. Install Node dependencies and compile assets
npm install
npm run dev

# 3. Generate key and run migrations (if setting up fresh local database)
php artisan key:generate
php artisan migrate

# 4. Start local development server
php artisan serve
```

## Roadmap / Current State
- [x] SSH key configured and authorized on cPanel (`cloudzenhost.com`).
- [x] Codebase pulled and extracted locally to `C:\Users\Tanvi\Desktop\oversizebazar`.
- [x] Configure local `.env` database connection (`oversize_ecommerce` on Laragon MySQL).
- [x] Run `composer install` & `npm install`.
- [x] Admin credentials verified (never store passwords in this file).
- [x] Redesigned and modernized Admin Login Portal (`resources/views/backEnd/auth/login.blade.php`).
- [x] Added customer address field (`আপনার ঠিকানা লিখুন`) to registration form & backend persistence (`register.blade.php` and `CustomerController.php`).
- [x] Redesigned product card action buttons: Replaced dual "অর্ডার করুন" and cart icon buttons with a unified, full-width "কার্টে যোগ করুন" button across all storefront pages (`index`, `shop`, `category`, `subcategory`, `childcategory`, `brand`, `vendor-shop`, `hotdeals`, `search`, and `details`).
- [x] Updated Product Details Page: Removed "অর্ডার করুন" button and unified action into a single full-width "কার্টে যোগ করুন" button with seamless AJAX cart drawer integration (`details.blade.php`, `style.blade.php`).
- [x] Implemented 1000 TK Free Delivery Condition & Popup Flow: Clicking "কার্টে যোগ করুন" (on storefront cards & single product details) now keeps customer on the same page, adds product to cart, shows interactive Free Delivery popup (calculating `1000 - subtotal` remaining or celebrating unlocked free delivery), and applies ৳0 delivery charge at checkout when subtotal >= 1000 TK (`free-delivery-modal.blade.php`, `master.blade.php`, `FrontendController.php`, `ShoppingController.php`, `checkout.blade.php`).
- [x] Checkout Enhancements (500 TK Minimum, Savings Banner, Fast Delivery & Trust Points):
  - **Minimum Order Limit (500 TK):** Enforced on both frontend JS and backend controller; attempts to order below 500 TK pop up `#minOrderModal` blocking checkout and displaying remaining amount needed.
  - **Product Savings Banner ("এত টাকা খরচ বাচলো:"):** Dynamically calculates `(old_price - price) * qty + discount` and prominently displays the total saved amount between "সর্বমোট" and "অর্ডার নিশ্চিত করুন".
  - **Fast Delivery Option (+ ৳ 30):** Checkbox adds 30 TK to total amount when selected, reflects in summary breakdown, and tags `[⚡ ফাস্ট ডেলিভারি: +৳৩০]` in order records.
  - **Simplified Checkout Fields:** Removed redundant division/district/upazila cascaded dropdowns so customers only enter Name, Phone, and Full Address.
  - **Trust Guarantee Points:** Added the 3 exact guarantee/trust bullet points directly under the desktop and mobile "অর্ডার নিশ্চিত করুন" buttons (`checkout.blade.php`, `CustomerController.php`).
- [x] QA fixes (Nov 2026): flat delivery fee comes from the first active row of Admin > Shipping Charge; RedX webhook URL needs `?token=<RedX token>`; online-payment failure cancels the order and restocks; wholesale module routes are disabled because its views were never built. Regression suite: `tests/Feature/QaRegressionTest.php` (run against a copy of the database).
