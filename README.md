# Laravel Quote PDF Generator

A simple and modern Laravel starter for creating professional quotes and exporting them as PDF files.

Perfect for freelancers, agencies, technicians, electricians and small businesses that need a clean quote management workflow.

Created by [Nathan de Barros](https://nathandebarros.com/).

## Screenshots

![Dashboard](docs/screenshots/dashboard.png)

### Quote Management

![Quote list](docs/screenshots/quotes.png)

### Quote Detail

![Quote detail](docs/screenshots/quote-detail.png)

### Mobile Cards

![Mobile quote cards](docs/screenshots/mobile-quotes.png)

## Features

- Client CRUD with contact, tax and address fields.
- Quote CRUD with multiple line items.
- Automatic quote numbers like `Q-2026-0001`.
- Status workflow: draft, sent, accepted, rejected, expired and cancelled.
- Backend-first subtotal, discount, tax and total calculation.
- Live vanilla JavaScript totals while editing.
- Professional A4 PDF export using `barryvdh/laravel-dompdf`.
- Modern Blade UI with responsive tables that become cards on mobile.
- Demo seed data, factories and basic tests.

## Requirements

- PHP 8.3 or higher
- Composer
- Node.js and npm
- MySQL or MariaDB for normal use
- SQLite extension if you want to run the default test suite as configured

## Installation

```bash
git clone https://github.com/your-user/laravel-quote-pdf-generator.git
cd laravel-quote-pdf-generator
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure your database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_quote_pdf_generator
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and seed demo data:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Company Configuration

Company data used in the dashboard and PDF comes from `config/company.php`.

Add these values to `.env`:

```env
COMPANY_NAME="Your Company"
COMPANY_EMAIL="hello@example.com"
COMPANY_PHONE="+000 000 000"
COMPANY_ADDRESS="Company address"
COMPANY_CITY="City"
COMPANY_TAX_ID=""
COMPANY_LOGO=""
PROJECT_AUTHOR="Nathan de Barros"
```

## Main Routes

- `GET /` dashboard
- `GET /clients` client list
- `GET /clients/create` create client
- `GET /quotes` quote list
- `GET /quotes/create` create quote
- `GET /quotes/{quote}` quote detail
- `PATCH /quotes/{quote}/status` update status
- `GET /quotes/{quote}/pdf` download PDF

## Customizing the PDF

Edit `resources/views/pdf/quote.blade.php` to change the PDF layout, colors, footer, company information or item table.

The PDF receives:

- `$quote` with `client` and `items` loaded.
- `$company` from `config/company.php`.

Totals are stored in the database and recalculated by `App\Services\QuoteCalculatorService` when quotes are created or updated.

## Project Structure

- `app/Models/Client.php`
- `app/Models/Quote.php`
- `app/Models/QuoteItem.php`
- `app/Enums/QuoteStatus.php`
- `app/Services/QuoteCalculatorService.php`
- `app/Services/QuoteNumberService.php`
- `app/Http/Controllers/*`
- `app/Http/Requests/*`
- `resources/views/clients`
- `resources/views/quotes`
- `resources/views/pdf/quote.blade.php`

## Testing

```bash
php artisan test
```

The default `phpunit.xml` uses in-memory SQLite. If your local PHP does not have `pdo_sqlite`, install/enable it or point the testing environment to another database.

## Roadmap

- Send quotes by email.
- Simple digital signature.
- Public approval link.
- Convert quote to invoice.
- Convert quote to project.
- Multi-company and multi-user support.
- Custom PDF templates.
- Multiple currencies.
- CSV export.
- Dashboard charts.

## Contributing

Pull requests are welcome. Keep the starter simple, readable and useful for real client projects.

## Author

Built by [Nathan de Barros](https://nathandebarros.com/).

## License

This project is open-sourced software licensed under the MIT license.
