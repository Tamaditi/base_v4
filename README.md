# base_v4 — Open-Source Invoicing & Billing Management System

**base_v4** is a lightweight, modular, and open-source invoice and billing management system built with **Laravel**, **Vue.js**, and **Tailwind CSS**. It is designed to help freelancers, small businesses, and SaaS developers automate invoice generation, multi-currency tax calculations, client tracking, and PDF exports.

## Key Features
- **Automated Invoice Generation:** Sequential numbering, customizable prefixes, and instant status tracking (`Draft`, `Sent`, `Paid`, `Overdue`).
- **Dynamic Tax & Discount Engine:** Item-level and invoice-level tax/VAT calculation with multi-currency support.
- **Client & Ledger Management:** Track client billing profiles, payment history, and outstanding balances.
- **RESTful API:** Clean JSON endpoints for integrating billing workflows into existing ERP or SaaS applications.
- **PDF Ready:** Structured templates ready for instant PDF rendering and email dispatch.

## Tech Stack
- **Backend:** PHP 8.2+ / Laravel 11+
- **Frontend:** Vue.js 3 / Tailwind CSS
- **Database:** PostgreSQL / MySQL

## Quick Installation

```bash
# 1. Clone the repository
git clone https://github.com/Tamaditi/base_v4.git
cd base_v4

# 2. Install PHP & JS dependencies
composer install
npm install && npm run build

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Run database migrations
php artisan migrate
```

## API Usage Example

Create a new invoice via `POST /api/v1/invoices`:

```json
{
  "client_id": 1,
  "currency": "MAD",
  "due_date": "2026-12-31",
  "items": [
    { "description": "Web Development Services", "quantity": 1, "unit_price": 5000.00, "tax_rate": 20 }
  ]
}
```

## License
Released under the [MIT License](LICENSE).
