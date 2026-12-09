# Rental automation

Scheduled commands use `Asia/Manila` in `routes/console.php`:

- `rentspace:reconcile-rental-lifecycle` daily at 00:10: activates due pending leases, expires ended active leases, and synchronizes each unit's occupancy.
- `rentspace:mark-overdue-invoices` daily at 00:15: changes only outstanding `unpaid` or `partially_paid` invoices whose due date has passed to `overdue`.
- `rentspace:generate-invoices` monthly on day 1 at 01:05: creates one invoice per eligible active lease and billing period. The `(lease_id, billing_period)` unique constraint makes reruns safe.

For Windows Task Scheduler, run `php artisan schedule:run` every minute from the project directory. Use `php artisan schedule:list` to inspect registered work. Commands are idempotent and do not require destructive database operations.
