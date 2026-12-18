# Invoicing App

A multi-user invoicing and payments app built with Laravel 13 and MySQL.
Create customers, issue invoices, record payments (including partial
payments), issue a receipt for each payment, and send PDFs by email.

![Home page](docs/home.png)

## Features

- Landing page, registration, login and logout
- Customers: add, edit, delete
- Invoices with multiple line items
- Invoice lifecycle: draft, sent, paid, void (overdue is calculated)
- Payment ledger with partial payments; an invoice becomes paid automatically
- A numbered receipt for every payment, showing the balance still due
- PDF output for invoices and receipts
- Email any invoice or receipt to the customer with the PDF attached
- Dashboard: received, received this month, outstanding and overdue totals
- Automated tests for the money, permission and document rules

## Things I'm proud of

- **Money in kobo.** Amounts are stored as whole numbers, never decimals,
  so there are no floating-point rounding errors.
- **Concurrency-safe payments.** Recording a payment locks the invoice row
  inside a database transaction, so two simultaneous payments can't
  overpay an invoice.
- **Authorization.** Policies stop one user from viewing, changing, PDF-ing
  or emailing another user's invoices, customers and receipts (403).
- **Enforced status rules.** An enum plus allowed transitions mean a paid
  invoice can never go back to draft, and "paid" can only come from
  real payments.
- **Calculated values.** Totals, balances and overdue status are computed,
  never stored, so they can't drift out of sync.
- **Safe emailing.** The document list is built from the invoice's own
  payments, so a tampered form can't attach someone else's receipt, and
  sending is rate-limited.

## Tech

PHP 8.5, Laravel 13, MySQL, Blade, Tailwind CSS, Vite, Dompdf, PHPUnit,
Mailpit (local email testing)

## Run it locally

    git clone https://github.com/YOUR_USERNAME/invoicing-app.git
    cd invoicing-app
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate

(On Windows PowerShell, use `copy .env.example .env`.)

Create an empty MySQL database called `invoicing_app`, then put your MySQL
username and password in `.env`:

    DB_USERNAME=root
    DB_PASSWORD=your_password

Build the tables and load demo data:

    php artisan migrate --seed --seeder=DemoSeeder

Run the app (three terminals):

    php artisan serve
    npm run dev
    mailpit

Open http://127.0.0.1:8000 and log in with `demo@example.com` / `password`.

### Testing email

Emails go to [Mailpit](https://github.com/axllent/mailpit), a local fake
mail server. Start it, send an invoice or receipt from the invoice page,
then read it at http://localhost:8025.

## Tests

    php artisan test

## Screenshots

![Dashboard](docs/dashboard.png)
![Invoice list](docs/invoices.png)
![Invoice with payments](docs/invoice.png)
![New invoice form](docs/new-invoice.png)

## Ideas for later

- Receipt and invoice numbers that count without gaps for each business
- Queue emails so sending happens in the background
- Online payments through a payment provider