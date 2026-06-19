# Laravel Quote PDF Generator Design Notes

Open source Laravel starter created by Nathan de Barros.

The application manages clients, professional quotes, quote items, backend totals, quote status workflow and PDF export.

Core stack:

- Laravel 13
- PHP 8.3+
- Blade
- CSS via Vite
- Vanilla JavaScript
- MySQL/MariaDB
- Eloquent models
- Form Requests
- Services for calculations and quote numbering
- barryvdh/laravel-dompdf

Primary entities:

- Client
- Quote
- QuoteItem

Quote numbers use the format `Q-YYYY-0001`. Tables become cards on mobile. Totals are recalculated on the backend and previewed in the browser.
