# HT Booking – Hotel Booking Management (Laravel 13)

## Requirements
PHP 8.3+ (gd, fileinfo, pdo_mysql), Composer 2, Node 20+, MySQL 8.

## Setup
```
composer install
cp .env.example .env        # DB: hotel_booking / rpm / 123 / 3306
php artisan key:generate
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Admin panel: `/admin` — `admin` / `11223344` (change after first login).

## Notes
- `DB_STRICT_MODE=false` by default because legacy queries rely on non-strict MySQL.
- Tests: `php artisan test`. Formatting: `vendor/bin/pint`.
