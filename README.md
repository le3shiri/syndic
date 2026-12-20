# Syndic

Multi-tenant SaaS for property-management companies (syndics): residences, units,
invoices, payments, expenses and maintenance tickets, with a subscription plan per syndic.

## Two panels (Filament)

**Platform admin (`/admin`)**
- Syndic companies and their users
- Plans and subscriptions
- Overview of residences, invoices, payments, expenses and tickets
- Audit log of every important action

**Syndic panel (`/syndic`)**
- Dashboard with trends (`flowframe/laravel-trend`)
- Residences and units
- Invoices and payments per unit
- Expenses and tickets

Each syndic only sees its own data (`syndic_id` on users and records).
Roles and permissions use `spatie/laravel-permission`.

## Stack

- PHP 8.2, Laravel 12
- Filament 5 (two panels)
- MySQL
- Laravel Pint

## Data model

`Syndic` → `Residence` → `Unit` → `Invoice` → `Payment`, plus `Expense`, `Ticket`,
`Plan`, `Subscription` and `AuditLog`.

## Local setup

```bash
git clone https://github.com/le3shiri/syndic.git
cd syndic
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan make:filament-user
npm run dev
php artisan serve
```

Then open `/admin` or `/syndic`.
