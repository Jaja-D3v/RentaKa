# RentSpace development progress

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

- [ ] Email invitation delivery and notification center.
- [ ] Tenant/landlord lease and cash-request management interfaces.
- [ ] Checkout reconciliation polling, refunds/reversals, receipt PDF rendering.
- [ ] Image upload controller/private file serving and inquiry workflow.
- [ ] Maintenance interface and attachment handling.
- [ ] Complete Super Admin management/security/logging interfaces.
- [ ] Real TOTP enrollment, recovery codes, and MFA challenge flow.
- [ ] Reports/CSV/PDF exports and full test coverage.
- [ ] Complete documentation set and MySQL/XAMPP deployment hardening.

## Security notes

No live payment setup is enabled. Secrets are environment-only. The checkout redirect is not used to settle an invoice; only a signed webhook can do so. Production needs HTTPS, a publicly reachable webhook URL, provider-approved merchant settlement arrangements, queues, and an external security review.
