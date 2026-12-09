# Phase 13.2 completion report

The root route is `PublicListingController@index`. Public visibility requires a published, moderated listing, an available unit, and an active landlord workspace; pending moderation is the normal reason new landlord submissions do not appear until Super Admin approval.

Image uploads now accept up to ten JPEG, PNG, or WebP files per room, including existing saved images in the limit. Laravel validates MIME, decodability, dimensions, and a 15 MB input cap. The browser upgrades current landlord image forms to multi-select and asynchronously uses Canvas to resize to at most 1920px and encode WebP at quality 0.80 before submitting; Canvas encoding strips metadata. PHP GD is installed, but no fabricated compression measurement or browser-interaction verification is claimed.

Public image delivery and root-page eligibility require an active landlord workspace. The homepage retains public View Map links to the existing detail-page Leaflet/OSRM directions implementation.

Verification: `npm.cmd run build`, `php artisan test` (50 passed, 232 assertions), and `php artisan view:cache` passed. Browser automation was unavailable.

Final verification also confirmed all tracked migrations are applied to the configured local SQLite database, public apartment detail/route/media routes are registered, scheduled rental jobs are registered, and Composer audit has no vulnerability advisories. The local diagnostic command could not be completed through the Windows shell's quoting layer without risking a write-oriented workaround, so no fabricated record counts are reported. Use the Super Admin moderation queue to inspect pending records; only published, moderated, available units owned by active workspaces are eligible at `/`.
