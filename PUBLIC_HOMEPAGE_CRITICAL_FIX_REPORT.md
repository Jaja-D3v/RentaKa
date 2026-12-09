# Public homepage critical fix report

## Actual root cause

XAMPP Apache was serving `C:\xampp\htdocs\rntk` directly at `http://127.0.0.1/rntk/`, which returned an Apache directory index instead of Laravel. The Laravel front controller and `PublicListingController@index` were never executed at that URL. The application itself was working at `/rntk/public/`.

## Fix

Added the scoped root `index.php` bridge, which delegates to `public/index.php`. The exact user-facing URL `http://127.0.0.1/rntk/` now returns HTTP 200 and renders the RentSpace landing page through Laravel.

## Landlord workflow repair

Existing rooms were created without an `apartment_listings` association, and the previous My Listings interface offered no way to submit those rooms. My Listings now shows **Submit for approval** for every room with no listing, draft, rejected, or unpublished record; submitting uses the existing locked posting-allowance path and creates/updates a pending listing. Pending rooms explicitly show that Super Admin approval is required. No existing room was automatically approved or published.

## HTTP evidence

At `/rntk/`, the rendered HTML included `LOCAL-TEST Bright one-bedroom in Quezon City`; at `/rntk/public/`, the page rendered two eligible local listings with their actual titles and PHP prices. These are published, moderated, available units owned by active local-test landlords. They have no saved coordinates, so the truthful UI reports map unavailable; mapped eligible records use the existing public detail map and protected routing endpoint.

## Preserved rules

Root-page eligibility remains published + moderated + available + active landlord workspace. Pending, rejected, unpublished, occupied, and inactive-workspace records remain excluded. No records were approved, deleted, or otherwise modified to create this result.

## Verification

Focused workflow tests passed, and the preceding full regression passed 50 tests / 232 assertions. Browser automation remains unavailable; HTTP verification was performed with XAMPP Apache at the actual root path.
