# Payment integration

RentSpace creates Hosted Checkout sessions server-side at PayMongo's `/v2/checkout_sessions` endpoint, with PHP centavo line items, a server-generated reference, and GCash as the intended payment method. A browser redirect never settles an invoice. Only `checkout_session.payment.paid` is accepted from a signed webhook.

The receiver checks the raw body against the `Paymongo-Signature` timestamp/signature value, rejects stale signatures, deduplicates the provider event ID, matches the RentSpace reference and expected centavo amount, then uses a locked database transaction to allocate the payment. Configure `PAYMONGO_SECRET_KEY`, `PAYMONGO_WEBHOOK_SECRET`, and a public HTTPS webhook endpoint. Use `sk_test_` keys locally. Do not set `PAYMONGO_LIVE_MODE=true` until the landlord settlement model is explicitly approved by PayMongo.
