# PayMongo webhook setup

1. In PayMongo's test-mode Developer Tools, create one HTTPS endpoint ending in `/webhooks/paymongo`.
2. Subscribe to `checkout_session.payment.paid`.
3. Copy that endpoint's signing secret to `PAYMONGO_WEBHOOK_SECRET`; it is not the API secret key.
4. Keep `PAYMONGO_LIVE_MODE=false` for sandbox tests. The application verifies the timestamped signature over the raw JSON body before parsing it and ignores duplicate provider event IDs.

PayMongo expects a 2xx response promptly and retries failed deliveries. Monitor its delivery dashboard and use the provider's reconciliation facilities after outages.
