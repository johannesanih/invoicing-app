# Invoicing App

A multi-user invoicing and payments app built with Laravel 13 and MySQL.
Create customers, issue invoices, record payments (including partial
payments), and track what you're owed.

![Dashboard](docs/dashboard.png)

## Features

- Registration, login and logout
- Customers: add, edit, delete
- Invoices with multiple line items
- Invoice lifecycle: draft, sent, paid, void (overdue is calculated)
- Payment ledger with partial payments; invoices become paid automatically
- Dashboard: received, received this month, outstanding and overdue totals
- Automated tests for the money and permission rules

## Things I'm proud of

- **Money in kobo.** Amounts are stored as whole numbers, never decimals,
  so there are no floating-point rounding errors.
- **Concurrency-safe payments.** Recording a payment locks the invoice row
  inside a database transaction, so two simultaneous payments can't
  overpay an invoice.
- **Authorization.** Policies stop one user from viewing or changing
  another user's invoices and customers (403 Forbidden).
- **Enforced status rules.** An enum plus allowed transitions mean a paid
  invoice can never go back to draft.
- **Calculated values.** Totals, balances and overdue status are computed,
  never stored, so they can't drift out of sync.

## Tech

PHP 8.5, Laravel 13, MySQL, Blade, Tailwind CSS, Vite, PHPUnit

## Run it locally

    git clone [your repo link]
    cd invoicing-app
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate

Create an empty MySQL database, then put its name and your credentials in `.env`:

    DB_CONNECTION=mysql
    DB_DATABASE=invoicing_app
    DB_USERNAME=root
    DB_PASSWORD=

Then:

    php artisan migrate --seed --seeder=DemoSeeder
    npm run dev
    php artisan serve

Log in with `demo@example.com` / `password`.

## Tests

    php artisan test

## Screenshots

![Invoice](docs/invoice.png)
![Invoice list](docs/invoices.png)