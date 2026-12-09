# SQLite development and testing

RentSpace local development uses `database/database.sqlite` through these `.env` values:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
DB_FOREIGN_KEYS=true
```

The local profile uses file-backed session/cache state and the synchronous queue (`SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`). This avoids relying on un-migrated database cache, session, or jobs tables while first validating a SQLite database. Production/XAMPP configuration may choose database or Redis-backed services after the relevant migrations and workers are ready.

The SQLite database is not an export of, or replacement for, the XAMPP MySQL database. Never copy MySQL table files into SQLite. Before changing to MySQL, back up the intended MySQL database and set `DB_CONNECTION=mysql` plus the `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values in `.env`.

Automated tests do not use this file: `phpunit.xml` sets `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`. This creates an isolated database for each test run.

SQLite compatibility has been checked through the complete migration chain by feature tests. Laravel translates JSON columns to SQLite-compatible storage and enables foreign-key constraints through `DB_FOREIGN_KEYS=true`. The project uses schema-builder indexes, foreign keys, and transactions; no raw MySQL-only SQL was found. SQLite schema alterations are internally rebuilt by Laravel, so verify migration status and back up a development SQLite file before applying any pending migration.

Safe local checks:

```powershell
php artisan optimize:clear
php artisan migrate:status
php artisan test
composer audit
```

Do not run `migrate:fresh` or `db:wipe` against any RentSpace database.
