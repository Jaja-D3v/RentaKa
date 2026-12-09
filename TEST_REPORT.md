# Test report — Phases 9–11

Run locally against isolated SQLite testing storage:

```powershell
php artisan test
npm.cmd run build
php artisan view:cache
php artisan schedule:list
composer audit --no-interaction
```

Final local verification: **45 passed, 223 assertions**, zero failures. `npm.cmd run build` completed successfully, `php artisan view:cache` completed successfully, `php artisan route:list` found 64 routes, `php artisan migrate:status` showed all tracked migrations as run on SQLite, `php artisan schedule:list` showed the three scheduled rental commands, and Composer audit found no vulnerability advisories.

Phase 11.1 follow-up: **48 passed, 228 assertions** after map-first property registration and public routing tests; Vite build, Blade cache, and Composer audit again passed.

Phase 11.2 retained **48 passed, 228 assertions**. Limited live provider checks: OSM tile HTTP 200, OSRM HTTP 200, Nominatim reverse HTTP 403 (one request; no retry).

The final command results must be read from the terminal run accompanying this change. Tests cover workspace isolation, tenant ownership, payment signatures/replays, receipt authorization, MFA lifecycle, mapping access/throttling, billing idempotency, local demo seed safety, rental lifecycle reconciliation, and overdue status updates.

No live PayMongo, GCash settlement, email/SMS, or production scheduler verification was performed.

Phase 12–13 increment: the maintenance regression suite passed 8 tests / 57 assertions after secure private evidence uploads and lifecycle filtering; Blade cache and Vite build passed. Full-suite verification is recorded with the terminal run for this increment.
