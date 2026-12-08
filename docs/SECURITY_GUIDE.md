# Security guide

Workspace context comes from the authenticated active membership, not a request parameter. Controllers scope workspace records. Financial values are integer centavos; payment confirmation locks the invoice row and records an allocation in one transaction. The PayMongo webhook is CSRF-exempt only at its endpoint and requires HMAC verification and unique event IDs.

Production requires HTTPS, secure cookies, genuine TOTP MFA for Super Admins, provider-approved landlord merchant onboarding, queues, backups, and security review.
