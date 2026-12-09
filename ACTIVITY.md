# Activity Log

## Overdue report follow-up — 2026-12-09

The work progressed from creating `ReportsController` with `php artisan make:controller ReportsController`, wiring `routes/web.php`, testing `Debtor::paginate()`, and checking `\Carbon\Carbon::now()` to implementing the overdue report. The report now queries positive-balance `PaymentSchedule` records dated before today, orders them by date, and limits the result to 50. It loads the related loan, debtor, and installment schedules for the report view.

Added `reports.overdue.blade.php` with a search field and Go button, the requested table columns, and payment-allocation details including installment date, payable amount, and balance. The route and report behavior were verified with the feature tests; the full suite passes.

The report changes are on `main` for publication to the repository.
