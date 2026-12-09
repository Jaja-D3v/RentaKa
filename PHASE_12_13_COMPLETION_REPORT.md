# Phases 12–13 completion report

## Delivered in this increment

- Extended the existing database notification center with human-readable timestamps and a landlord unread-count badge. Ownership remains enforced by user-scoped queries.
- Completed secure maintenance evidence uploads, private attachment access, workspace-scoped maintenance filters, priority updates, and protected lifecycle transitions.
- Added secure apartment image upload, cover selection, deletion, landlord draft preview, and published-listing image galleries.
- Preserved map-first registration, public map/routing, payment webhook integrity, and MFA protections.
- Refined public cards and detail galleries to display actual stored apartment photos with an accessible placeholder fallback.

## Security and data

No existing database was reset, wiped, or migrated during this work. The media tables already existed; no destructive schema change was required. Apartment images use generated filenames and server-side type, size, and dimension validation. Maintenance evidence stays private.

## Verification

- Baseline: 48 passing tests, 228 assertions.
- Focused maintenance regression: 8 passing tests, 57 assertions.
- Blade view cache and Vite production build passed after the change.

## Limitations and later work

Live PayMongo/GCash reconciliation remains dependent on documented provider credentials and a sandbox merchant; no external financial operation was initiated. Public Nominatim previously returned HTTP 403 and remains a provider-configuration concern. Full automated browser interaction/mobile viewport verification is still unavailable in this environment. Phase 14–15 work has not begun.
