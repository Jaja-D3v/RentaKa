# RentSpace development progress

## Phase 12–13 functional and UI increment — 2026-12-09

- [x] Private maintenance evidence uploads, workspace-scoped attachment access, filters, priority management, and lifecycle validation.
- [x] Property image upload, cover selection, deletion, landlord preview, and public gallery rendering.
- [x] Notification timestamps and landlord unread counter.
- [~] Live PayMongo/GCash reconciliation and email/SMS require verified external configuration; no financial action was initiated.

## Audit — 2026-12-08

- [x] Laravel 12 project and original reference HTML retained.
- [x] Core workspace-scoped schema and baseline isolation test.
- [x] Additive Phase 2 schema migration: invitations, checkout data, receipts, adjustments, images, inquiries, and maintenance attachments.
- [x] Tenant invitation activation with a hashed, single-use, seven-day token.
- [x] Lease activation/termination and automatic availability update.
- [x] Idempotent monthly rent invoice command scheduled in Asia/Manila.
- [x] Sandbox-oriented PayMongo Checkout service and signed webhook receiver.
- [x] Cash confirmation atomic allocation foundation.

## Remaining / not yet complete

- [~] Phase 3 foundation: additive operational schema, request correlation IDs, Super Admin landlord workflow, Security Center filters/status updates, and authentication auditing are implemented. Full MFA, reconciler, receipts, notifications, reports, health checks, and the broader admin portal remain outstanding.
- [~] Phase 3B MFA: encrypted TOTP secrets, RFC-compatible authenticator verification, session MFA challenge enforcement, hashed one-time recovery codes, rate limiting, and security events are implemented. QR rendering, MFA disable/recovery-code regeneration, and reauthentication controls remain outstanding.
- [x] Phase 3B MFA completion: recovery-code regeneration and one-time consumption, password-and-factor MFA disabling for landlord/tenant accounts, Super Admin authenticator replacement protection, enrollment expiry, session clearing, and practical TOTP replay protection are implemented. Pending migration must be tested and backed up before applying to XAMPP.

- [ ] Email invitation delivery and notification center.
- [ ] Tenant/landlord lease and cash-request management interfaces.
- [ ] Checkout reconciliation polling, refunds/reversals, receipt PDF rendering.
- [ ] Image upload controller/private file serving and inquiry workflow.
- [ ] Maintenance interface and attachment handling.
- [ ] Complete Super Admin management/security/logging interfaces.
- [ ] Real TOTP enrollment, recovery codes, and MFA challenge flow.
- [ ] Reports/CSV/PDF exports and full test coverage.
- [ ] Complete documentation set and MySQL/XAMPP deployment hardening.

## Phase 4 verification — 2026-12-09

- [x] SQLite demo seeder implemented, run twice, and verified idempotent.
- [x] Login rate limiter registered and verified with HTTP 429 behavior.
- [x] Public listing and listing-detail behavior verified.
- [x] Landlord registration, property, unit, lease, invitation, maintenance, and workspace flows covered by automated tests.
- [x] Tenant cash-request idempotency, landlord confirmation, invoice allocation, and receipt creation tested.
- [x] Payment confirmation ownership and allocation checks added.
- [x] HMAC webhook signature, replay, amount, and tenant ownership tests added.
- [x] MFA replay, recovery-code, disable, challenge throttling, logout, and Super Admin protection tested.
- [x] Browser public/login pages verified; authenticated browser MFA challenge reached without bypass.
- [x] Final suite at 23 passed / 124 assertions.
- [~] Email delivery, notifications, receipt PDF, reconciliation polling, image/inquiry workflows, and report exports remain incomplete.

## Security notes

No live payment setup is enabled. Secrets are environment-only. The checkout redirect is not used to settle an invoice; only a signed webhook can do so. Production needs HTTPS, a publicly reachable webhook URL, provider-approved merchant settlement arrangements, queues, and an external security review.

## Development database configuration â€” 2026-12-09

- [x] Local development target is explicit SQLite (`database/database.sqlite`) with foreign keys enabled.
- [x] Automated tests use isolated in-memory SQLite configured by `phpunit.xml`.
- [x] MySQL settings remain available as commented configuration only; existing MySQL data was not accessed or changed.
- [~] Existing SQLite migration status must be reviewed before any pending migration is applied; no local development migration was run during configuration.

## Phases 9–11 — 2026-12-09

- [x] Baseline audit, security regression, production asset build, Blade compilation, route/migration/schedule inspection completed.
- [x] Mapping provider-error and connection-failure coverage isolated and hardened against provider error payloads.
- [x] Webhook mismatch handling records unresolved amount/currency/checkout discrepancies without settling invoices.
- [x] Rental lifecycle reconciliation and overdue-invoice commands are scheduled in Asia/Manila and covered by rerun-safe tests.
- [~] Live PayMongo/GCash, production scheduler, MySQL concurrency, email/SMS delivery, full reconciliation polling, and image-upload workflow require separate external/configuration verification.

## Phase 11.1 mapping — 2026-12-09

- [x] Map-first confirmed property location picker, reverse-geocoded address preview, public listing View Map action, and constrained OSRM driving-route endpoint.
- [x] Published-location access, invalid routing start coordinates, provider failures, and cross-workspace location protection are covered by tests.
- [~] Live browser geolocation, external Nominatim/OSRM traffic, and production mapping-provider capacity require external verification.

## Phase 11.2 mapping verification — 2026-12-09

- [x] Live local HTTP landlord/public checks, OSM tile and OSRM smoke checks, route clearing, and responsive route-canvas invalidation completed.
- [x] Full regression suite remains 48 passing tests / 228 assertions.
- [~] Public Nominatim returned HTTP 403 during one smoke request; GUI interaction/geolocation/mobile verification remains manual work before production.

## Phase 5A premium design foundation — 2026-12-09

- [x] Tailwind CSS 4 activated in the existing Vite setup.
- [x] Inter Variable bundled locally through `@fontsource-variable/inter`.
- [x] Vanilla Lucide package added and tree-shaken to used dashboard icons.
- [x] Centralized RentSpace Tailwind design tokens and brand colors established.
- [x] Reusable Blade components created for shell, cards, alerts, badges, buttons, inputs, selects, tables, dropdowns, dialogs, loading, and empty states.
- [x] Responsive Landlord Dashboard implemented with real existing SQLite records.
- [x] Desktop and 390px mobile browser layouts verified without horizontal overflow.
- [x] Mobile navigation and reduced-motion behavior verified.
- [x] Existing full suite remains green at 23 passed / 124 assertions.
- [x] Production Vite build completed.
- [ ] Remaining pages await design approval and will not be redesigned in this stage.

## Phase 5B UI/UX redesign — 2026-12-09

- [x] Existing Landlord properties and maintenance views redesigned in the approved RentSpace shell.
- [x] Tenant dashboard and maintenance views redesigned with tenant role navigation.
- [x] Super Admin dashboard, landlord management, and Security Center views redesigned.
- [x] Public landing and listing-detail views redesigned.
- [x] Login, landlord registration, tenant invitation, and MFA views redesigned.
- [x] Role-specific shared sidebars/top navigation added.
- [x] Public and MFA/auth routes retain a public shell even with an existing authenticated session.
- [x] Blade views cached successfully.
- [x] 38 application routes inventoried; no routes or controller actions were changed.
- [x] Public, landlord, tenant, and MFA browser layouts checked for overflow.
- [x] Vite build passed and full suite remained green at 23 passed / 124 assertions.
- [~] Property/unit/tenant/lease/invoice/payment-detail and reports/settings screens remain backend-route gaps.
- [~] Super Admin MFA-protected dashboard pages require a real authenticator code for browser visual completion.

## Phase 6 missing modules — 2026-12-09

- [x] Audited existing schema, relationships, routes, policies, controllers, and services.
- [x] Added workspace-scoped Landlord property, lease, and invoice detail routes.
- [x] Added Landlord lease and invoice index pages.
- [x] Added reports using actual unit, invoice, payment, and maintenance records.
- [x] Added password-protected account settings for authenticated roles.
- [x] Added tenant lease list/detail and invoice detail routes.
- [x] Added Super Admin authentication-log review with masked IPs and no user-agent or token rendering.
- [x] Added Phase 6 workspace, ownership, settings, report, and audit-log tests.
- [x] Blade templates compiled and Vite production build passed.
- [x] Full suite: 28 passed / 147 assertions.
- [~] Receipt PDF, reconciliation polling, and tenant-directory/detail pages remain incomplete.
- [~] Super Admin log pages have feature coverage but require real MFA for browser completion.

## Zero-cost mapping — 2026-12-09

- [x] Leaflet.js and locally bundled Vite assets added.
- [x] OpenStreetMap tile provider and attribution made configurable.
- [x] Nominatim geocoding and reverse-geocoding provider made configurable.
- [x] Additive SQLite property coordinate migration applied.
- [x] User-triggered, cached, throttled geocoding endpoints added.
- [x] Leaflet maps added to public listing detail and landlord property detail.
- [x] Google Maps external directions link added without Maps API.
- [x] Mapping tests pass at 3 tests / 9 assertions.
- [x] Full suite passes at 36 tests / 183 assertions.
- [~] Public OSM/Nominatim traffic requires production policy review or self-hosting for scale.

## Phase 7 functional completion — 2026-12-09

- [x] Audited the existing PDF, notification, payment, tenant, report, and reconciliation implementations.
- [x] Added secure paid-only PDF receipts for tenant and landlord workspace owners.
- [x] Added landlord tenant directory search/pagination and tenant detail data.
- [x] Added report date/property/payment-status/lease-status filters and protected CSV export.
- [x] Added formula-injection protection for exported CSV text.
- [x] Added standard database notifications, read/unread status, and ownership enforcement.
- [x] Hardened PayMongo webhook handling for failed, expired, cancelled, reversed, and refunded events.
- [x] Added additive SQLite notifications migration and applied it only to the confirmed local SQLite database.
- [x] Added Phase 7 focused tests for receipts, directory, exports, notifications, and terminal payment events.
- [x] Full suite passes at 33 tests / 174 assertions.
- [x] Vite production build passes.
- [~] Live PayMongo provider settlement, reversals, reconciliation polling, and refund business rules remain unverified with a real sandbox merchant.
