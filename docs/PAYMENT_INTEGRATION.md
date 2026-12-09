# Payment integration

RentSpace creates Hosted Checkout sessions server-side at PayMongo's `/v2/checkout_sessions` endpoint, with PHP centavo line items, a server-generated reference, and GCash as the intended payment method. A browser redirect never settles an invoice. Only `checkout_session.payment.paid` is accepted from a signed webhook.

The receiver checks the raw body against the `Paymongo-Signature` timestamp/signature value, rejects stale signatures, deduplicates the provider event ID, and verifies the RentSpace reference, expected centavo amount, PHP currency, and (when stored) checkout-session association before using a locked database transaction to allocate the payment. A verified mismatch is recorded in `payment_discrepancies` and never settles an invoice. Configure `PAYMONGO_SECRET_KEY`, `PAYMONGO_WEBHOOK_SECRET`, and a public HTTPS webhook endpoint. Use `sk_test_` keys locally. Do not set `PAYMONGO_LIVE_MODE=true` until the landlord settlement model is explicitly approved by PayMongo.

No live reconciliation, refund, or financial action was initiated during Phase 12–13. Reconciliation must reuse the same locked payment confirmation path and be tested against a sandbox merchant before scheduling it.
