<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MappingService
{
    public function geocode(string $query, bool $useCache = true): array
    {
        $query = trim($query);
        $key = 'map:nominatim:' . hash('sha256', mb_strtolower($query));
        $lookup = function () use ($query) {
            $baseUrl = rtrim((string) config('services.mapping.nominatim_url'), '/');
            $email = config('services.mapping.nominatim_email');
            $response = Http::acceptJson()
                ->withHeaders([
                    'User-Agent' => (string) config('services.mapping.nominatim_user_agent'),
                ])
                ->timeout(10)
                ->get($baseUrl . '/search', array_filter([
                    'q' => $query,
                    'format' => 'jsonv2',
                    'addressdetails' => 1,
                    'limit' => 5,
                    'email' => $email,
                ], fn($value) => $value !== null && $value !== ''));
            $payload = $response->json();
            if (!$response->successful() || data_get($payload, 'error')) throw new RuntimeException('Address geocoding is unavailable.');
            if (!is_array($payload)) throw new RuntimeException('Address geocoding returned an invalid response.');
            return collect($payload)
                ->filter(fn($item) => is_array($item) && isset($item['lat'], $item['lon']) && is_numeric($item['lat']) && is_numeric($item['lon']))
                ->map(fn($item) => [
                    'label' => (string) data_get($item, 'display_name'),
                    'latitude' => (float) $item['lat'],
                    'longitude' => (float) $item['lon'],
                ])
                ->filter(fn($item) => is_finite($item['latitude']) && is_finite($item['longitude']) && abs($item['latitude']) <= 90 && abs($item['longitude']) <= 180)
                ->values()
                ->all();
        };
        return $useCache ? Cache::remember($key, now()->addDays(30), $lookup) : $lookup();
    }

    public function reverse(float $latitude, float $longitude): ?array
    {
        $key = 'map:nominatim:reverse:' . hash('sha256', $latitude . ':' . $longitude);
        return Cache::remember($key, now()->addDays(30), function () use ($latitude, $longitude) {
            $baseUrl = rtrim((string) config('services.mapping.nominatim_url'), '/');
            $email = config('services.mapping.nominatim_email');
            $response = Http::acceptJson()
                ->withHeaders(['User-Agent' => (string) config('services.mapping.nominatim_user_agent')])
                ->timeout(10)
                ->get($baseUrl . '/reverse', array_filter([
                    'lat' => $latitude,
                    'lon' => $longitude,
                    'format' => 'jsonv2',
                    'addressdetails' => 1,
                    'email' => $email,
                ], fn($value) => $value !== null && $value !== ''));
            $json = $response->json();
            if (!$response->successful() || data_get($json, 'error')) throw new RuntimeException('Reverse geocoding is unavailable.');
            if (!is_array($json)) throw new RuntimeException('Reverse geocoding returned an invalid response.');
            $label = data_get($json, 'display_name');
            return is_string($label) && $label !== '' ? ['label' => $label] : null;
        });
    }
}
