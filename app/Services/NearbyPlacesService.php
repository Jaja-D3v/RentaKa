<?php

namespace App\Services;

use App\Exceptions\NearbyPlacesDatabaseUnavailable;
use Illuminate\Support\Facades\DB;

class NearbyPlacesService
{
    public const CATEGORIES = ['health', 'education', 'grocery', 'mall', 'food', 'pharmacy', 'convenience', 'transport', 'finance', 'recreation'];

    /** Searches the locally imported OSM POI database; no web request is made. */
    public function find(float $latitude, float $longitude, int $radius, array $categories): array
    {
        $categories = array_values(array_intersect(self::CATEGORIES, $categories));
        if (!$categories) return [];
        if (!NearbyPlacesDatabase::available()) {
            throw new NearbyPlacesDatabaseUnavailable('The local nearby-places database has not been imported yet.');
        }

        $latDelta = $radius / 111320;
        $lngDelta = $radius / max(111320 * cos(deg2rad($latitude)), 0.00001);
        try {
            $rows = DB::connection('nearby_places')->table('nearby_places')
                ->select(['osm_id', 'osm_type', 'name', 'category', 'latitude', 'longitude', 'address'])
                ->whereIn('category', $categories)
                ->whereBetween('latitude', [$latitude - $latDelta, $latitude + $latDelta])
                ->whereBetween('longitude', [$longitude - $lngDelta, $longitude + $lngDelta])
                ->get();
        } catch (\Throwable $exception) {
            throw new NearbyPlacesDatabaseUnavailable('The local nearby-places database cannot be read.', previous: $exception);
        }

        return $rows->map(function ($place) use ($latitude, $longitude) {
            $distance = round($this->distance($latitude, $longitude, (float) $place->latitude, (float) $place->longitude));
            return ['id' => $place->osm_type.'-'.$place->osm_id, 'name' => $place->name, 'category' => $place->category, 'latitude' => (float) $place->latitude, 'longitude' => (float) $place->longitude, 'address' => $place->address ?? '', 'distance' => $distance];
        })->filter(fn (array $place) => $place['distance'] <= $radius)
            ->unique('id')->sortBy('distance')->take(100)->values()->all();
    }

    /** Haversine distance in metres. */
    public function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1); $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;
        return 6371000 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
