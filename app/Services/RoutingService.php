<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class RoutingService
{
    public function driving(float $fromLat, float $fromLng, float $toLat, float $toLng): array
    {
        $base = rtrim((string)config('services.mapping.routing_url'), '/');
        if (!str_starts_with($base, 'https://')) throw new RuntimeException('Routing is not configured securely.');
        $response = Http::acceptJson()->timeout(10)->get($base . '/route/v1/driving/' . rawurlencode($fromLng . ',' . $fromLat) . ';' . rawurlencode($toLng . ',' . $toLat), ['overview' => 'full', 'geometries' => 'geojson', 'steps' => 'true']);
        $route = data_get($response->json(), 'routes.0');
        if (!$response->successful() || !is_array($route) || !is_array(data_get($route, 'geometry.coordinates')) || !is_numeric(data_get($route, 'distance')) || !is_numeric(data_get($route, 'duration'))) throw new RuntimeException('No driving route is currently available.');
        return ['coordinates' => data_get($route, 'geometry.coordinates'), 'distance' => (float)$route['distance'], 'duration' => (float)$route['duration']];
    }
}
