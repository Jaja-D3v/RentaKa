# Public mapping and routing

Landlords create new properties through the map-first location picker on `landlord/properties`. A pin must be placed and explicitly confirmed before submission. The selected latitude/longitude are authoritative; reverse geocoding only supplies an address label. If the provider fails, the confirmed coordinates are retained with a clearly labelled map-selected fallback address.

The picker supports click-to-place, draggable marker placement, optional browser current location, reset, confirmation, and a keyboard coordinate alternative. Reverse lookups are server-side, throttled, timeout-bound, and tied to the authenticated landlord workspace.

Published, moderated, available listings with coordinates show **View map** and a detail map. The public route endpoint accepts only validated starting coordinates, resolves only published listings, and uses the configured `ROUTING_URL` server-side. It returns OSRM driving geometry, distance, and duration; it is not an open proxy. Google Maps remains the external fallback using the saved destination coordinates.

For production, set trusted HTTPS `NOMINATIM_URL`, `MAP_TILE_URL`, and `ROUTING_URL` values, identify your Nominatim user agent/contact, apply provider usage policies, and use HTTPS so browser geolocation is available. Public Nominatim and OSRM demonstration endpoints are not an unlimited production service. No visitor location is stored.

The route panel supports a Clear Route control and responsive Leaflet canvas invalidation. A route failure leaves the Google Maps fallback available. Phase 11.2 limited smoke testing received HTTP 200 from an OSM tile and OSRM, while the public Nominatim reverse endpoint returned HTTP 403; configure an approved production provider/contact before deployment.

Phase 12–13 preserves coordinate-first registration even when reverse geocoding is unavailable. The public map marker, OSRM route request, and Google Maps fallback remain independent of address lookup results.
