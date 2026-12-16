<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'paymongo' => [
        'secret_key' => env('PAYMONGO_SECRET_KEY'),
        'webhook_secret' => env('PAYMONGO_WEBHOOK_SECRET'),
        'base_url' => env('PAYMONGO_BASE_URL', 'https://api.paymongo.com'),
        'live_mode' => env('PAYMONGO_LIVE_MODE', false),
    ],

    'mapping' => [
        'tile_url' => env('MAP_TILE_URL', 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'),
        'tile_attribution' => env('MAP_TILE_ATTRIBUTION', '&copy; OpenStreetMap contributors'),
        'nominatim_url' => env('NOMINATIM_URL', 'https://nominatim.openstreetmap.org'),
        'nominatim_email' => env('NOMINATIM_EMAIL'),
        'nominatim_user_agent' => env('NOMINATIM_USER_AGENT', 'RentSpace/1.0'),
        'google_directions_url' => 'https://www.google.com/maps/dir/?api=1',
        'routing_url' => env('ROUTING_URL', 'https://router.project-osrm.org'),
        'overpass_url' => env('OVERPASS_URL', 'https://maps.mail.ru/osm/tools/overpass/api/interpreter'),
        'overpass_fallback_url' => env('OVERPASS_FALLBACK_URL', 'https://overpass-api.de/api/interpreter'),
        'overpass_user_agent' => env('OVERPASS_USER_AGENT', 'RentSpace/1.0 (nearby-place lookup)'),
        'topo_tile_url' => env('TOPO_TILE_URL', 'https://tile.openmaps.fr/opentopomap/{z}/{x}/{y}.png'),
        'topo_tile_attribution' => env('TOPO_TILE_ATTRIBUTION', '&copy; <a href="https://github.com/sletuffe/OpenTopoMap">OpenTopoMap-R</a> <a href="https://openmaps.fr/donate">❤ Donate</a> &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'),
    ],

];
