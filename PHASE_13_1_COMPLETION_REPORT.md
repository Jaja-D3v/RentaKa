# Phase 13.1 completion report

## Root causes fixed

Units/rooms were only surfaced through property views, so landlords had no complete all-status room index. More importantly, the publish endpoint set `publication_status=published` and `moderated=false`, while the public query requires both published and moderated; no moderation workflow existed to make those records eligible.

## Implementation

- Added workspace-scoped My Listings with property, room, availability, publication state, image, rent, location, date, filters, and allowance summary.
- Changed publication to pending moderation that reserves a posting slot. Super Admin controls approve to published or reject to release it. Unpublish also releases a slot.
- Added additive landlord override and platform-default limits, including unlimited status.
- Enforced slots server-side in a locked transaction; pending and published records consume slots.

## Verification

- SQLite migration `2026_12_11_000100_add_listing_controls`: applied.
- Full regression: 48 passed, 228 assertions.
- Listing allowance coverage: 2 passed, 4 assertions.
- Vite build, Blade cache, routes, and Composer audit passed.

Browser automation output was unavailable; GUI verification is not claimed.
