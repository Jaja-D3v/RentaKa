<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use PDO;

class NearbyPlacesDatabase
{
    public static function path(): string
    {
        return (string) config('database.connections.nearby_places.database');
    }

    public static function createSchema(PDO $pdo): void
    {
        $pdo->exec('PRAGMA journal_mode = WAL');
        $pdo->exec('CREATE TABLE nearby_places (id INTEGER PRIMARY KEY AUTOINCREMENT, osm_id TEXT NOT NULL, osm_type TEXT NOT NULL, name TEXT NOT NULL, category TEXT NOT NULL, latitude REAL NOT NULL, longitude REAL NOT NULL, address TEXT NULL, tags TEXT NULL, source_updated_at TEXT NULL, imported_at TEXT NOT NULL, UNIQUE(osm_type, osm_id))');
        $pdo->exec('CREATE INDEX nearby_places_category_latitude_longitude ON nearby_places (category, latitude, longitude)');
        $pdo->exec('CREATE INDEX nearby_places_latitude_longitude ON nearby_places (latitude, longitude)');
        $pdo->exec('CREATE TABLE nearby_places_metadata (key TEXT PRIMARY KEY, value TEXT NOT NULL)');
    }

    public static function available(): bool
    {
        $path = self::path();
        if (!is_file($path) || filesize($path) === 0) return false;
        try { DB::purge('nearby_places'); return DB::connection('nearby_places')->getPdo() instanceof PDO; }
        catch (\Throwable) { return false; }
    }
}
