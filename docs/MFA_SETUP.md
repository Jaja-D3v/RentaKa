# MFA setup

RentSpace uses standard time-based one-time passwords (TOTP). After a password login, an MFA-enabled user must complete `/mfa/challenge`; protected routes verify the current session, not merely that a secret exists in the database.

Super Admin accounts are redirected to `/mfa/enroll` until enrollment is completed. Scan the displayed QR code with an authenticator application, verify one code, and store the one-time recovery codes in a password manager. Secrets use Laravel encrypted casts and recovery codes are stored only as password hashes.

## Recovery and changes

An MFA-enabled user may open `/mfa/recovery-codes` after completing MFA to replace recovery codes. This requires the current password and an authenticator or unused recovery code, invalidates all former codes, and displays the new codes exactly once. A recovery code used for any MFA action is consumed.

Landlords and tenants may disable MFA at `/mfa/disable`, again with their password plus an authenticator or recovery code. Super Admin MFA cannot be disabled; an authenticated Super Admin may begin an authenticator replacement from the MFA settings flow and must verify the new authenticator before it replaces the old one.

Each MFA-enabled sign-in requires `/mfa/challenge`. MFA session state is tied to the authenticated user, regenerated after successful MFA, and cleared on logout. TOTP codes are limited to a small clock-skew window and a successfully used time-step cannot be reused.

For local XAMPP use, ensure `APP_KEY` is set and keep the server clock accurate. Production requires HTTPS, session security, and reliable time synchronization.
