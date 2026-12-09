# Installation

Copy `.env.example` to `.env`, configure MySQL/mail/queue/PayMongo, then run `composer install`, `php artisan key:generate`, and `php artisan migrate`. Provision the owner with `php artisan rentspace:provision-super-admin owner@example.com "Owner Name"`. Build assets with `npm install && npm run build`.
# Mapping configuration

For local development the defaults use OpenStreetMap-compatible tiles, Nominatim, and OSRM. Configure production provider endpoints in `.env` without accepting provider URLs from browser requests:

```dotenv
MAP_TILE_URL=https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png
NOMINATIM_URL=https://nominatim.openstreetmap.org
NOMINATIM_USER_AGENT=RentSpace/1.0 (contact@example.com)
ROUTING_URL=https://router.project-osrm.org
```

Use HTTPS for browser geolocation. Review provider policies and deploy capacity-appropriate tile, geocoding, and routing services before production.

Apartment uploads use the configured public disk; maintenance evidence uses the private local disk and is served through authorized application routes. Ensure the web server cannot directly expose `storage/app/private`.
