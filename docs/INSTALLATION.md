# Installation

Copy `.env.example` to `.env`, configure MySQL/mail/queue/PayMongo, then run `composer install`, `php artisan key:generate`, and `php artisan migrate`. Provision the owner with `php artisan rentspace:provision-super-admin owner@example.com "Owner Name"`. Build assets with `npm install && npm run build`.
