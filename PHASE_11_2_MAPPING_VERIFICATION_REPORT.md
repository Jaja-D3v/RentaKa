# Phase 11.2 mapping verification report

## Verification performed

- Local server: HTTP 200 for the public landing page; authenticated landlord login redirected to the dashboard; authenticated `/landlord/properties` returned HTTP 200 and contained the interactive `data-location-picker` markup.
- Headless Edge was available and launched against the local landing page. This environment did not expose DOM/screenshot automation output, so this is not claimed as full GUI interaction verification.
- OSM tile smoke request: HTTP 200.
- OSRM driving-route smoke request: HTTP 200.
- One Nominatim reverse smoke request with a descriptive user agent: HTTP 403. No retries were made. Mocked application tests continue to cover success, provider error, and connection failure.

## Bugs fixed

- Added a visible Clear Route control. It resets the route view by reloading the anchored location section, which disposes Leaflet layers/listeners cleanly.
- Added route-canvas resize invalidation via `ResizeObserver` to reduce blank-map risk after responsive layout changes.
- Route results continue to replace the existing Leaflet route layer rather than accumulating layers.

## Automated verification

- `php artisan test`: **48 passed, 228 assertions**.
- `npm.cmd run build`: passed.
- `php artisan view:cache`: passed.
- Apartment public routes registered: listing detail and route endpoint.
- `composer audit --no-interaction`: no vulnerability advisories.

## Remaining limitations

- Full GUI drag/click/geolocation/mobile viewport verification was not possible with the available browser tooling.
- Browser geolocation needs HTTPS outside localhost and user permission.
- Public Nominatim rejected the live request; configure a compliant contact/user agent and production provider before relying on it. OSRM public infrastructure is demonstration capacity only.
