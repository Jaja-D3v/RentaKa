<?php

namespace App\Console\Commands;

use App\Services\NearbyPlacesDatabase;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use ZipArchive;

class ImportNearbyPlaces extends Command
{
    protected $signature = 'nearby-places:import {--source= : Official Geofabrik Philippines .gpkg.zip archive} {--dry-run : Validate the archive and its GeoPackage schema without replacing data}';
    protected $description = 'Import categorized POIs from Geofabrik’s official Philippines GeoPackage';

    private const POIS = ['hospital'=>'health','clinic'=>'health','school'=>'education','university'=>'education','college'=>'education','supermarket'=>'grocery','greengrocer'=>'grocery','mall'=>'mall','restaurant'=>'food','cafe'=>'food','fast_food'=>'food','pharmacy'=>'pharmacy','convenience'=>'convenience','bank'=>'finance','atm'=>'finance','park'=>'recreation','playground'=>'recreation'];
    private const TRANSPORT = ['bus_station'=>'transport','bus_stop'=>'transport','railway_station'=>'transport','railway_halt'=>'transport','ferry_terminal'=>'transport'];

    public function handle(): int
    {
        $lock = Cache::lock('nearby-places-import', 7200);
        if (!$lock->get()) { $this->error('An import is already running.'); return self::FAILURE; }
        try {
            $archive = $this->archive();
            $package = $this->extract($archive);
            $this->assertSchema($package['path']);
            if ($this->option('dry-run')) { $this->info('Validated official GeoPackage: '.$package['path']); return self::SUCCESS; }
            return $this->build($package['path'], $package['timestamp'], $archive);
        } catch (\Throwable $e) { report($e); $this->error('Import failed; the active database was preserved: '.$e->getMessage()); return self::FAILURE; }
        finally { optional($lock)->release(); }
    }

    private function archive(): string
    {
        $source = $this->option('source') ?: storage_path('app/data/philippines-latest-free.gpkg.zip');
        if (is_file($source)) return realpath($source);
        $metadata = Http::timeout(30)->get('https://download.geofabrik.de/index-v1.json')->throw()->json();
        $feature = collect($metadata['features'] ?? [])->first(fn ($f) => data_get($f, 'properties.id') === 'philippines' && data_get($f, 'properties.parent') === 'asia');
        $url = data_get($feature, 'properties.urls.gpkg');
        if (!$url || !str_starts_with($url, 'https://download.geofabrik.de/')) throw new \RuntimeException('Official Geofabrik Philippines GeoPackage metadata was unavailable.');
        File::ensureDirectoryExists(dirname($source)); Http::timeout(1800)->sink($source)->get($url)->throw();
        return $source;
    }

    private function extract(string $archive): array
    {
        $zip = new ZipArchive(); if ($zip->open($archive) !== true) throw new \RuntimeException('The GeoPackage archive is invalid.');
        $entry = collect(range(0, $zip->numFiles - 1))->map(fn ($i) => $zip->statIndex($i))->first(fn ($e) => str_ends_with(strtolower($e['name']), '.gpkg'));
        if (!$entry || $entry['size'] < 1024) throw new \RuntimeException('The archive contains no valid GeoPackage.');
        $directory = storage_path('app/data/geofabrik-import-'.uniqid()); File::ensureDirectoryExists($directory);
        if (!$zip->extractTo($directory, [$entry['name']])) throw new \RuntimeException('Unable to extract the official GeoPackage.');
        $zip->close();
        return ['path' => $directory.DIRECTORY_SEPARATOR.$entry['name'], 'timestamp' => (new \DateTimeImmutable('@'.$entry['mtime']))->format(DATE_ATOM)];
    }

    private function assertSchema(string $path): void
    {
        $pdo = new \PDO('sqlite:'.$path); $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(\PDO::FETCH_COLUMN);
        foreach (['gis_osm_pois_free','gis_osm_pois_a_free','gis_osm_transport_free','gis_osm_transport_a_free'] as $table) {
            if (!in_array($table, $tables, true)) throw new \RuntimeException("Official GeoPackage is missing {$table}.");
            $columns = $pdo->query("PRAGMA table_info({$table})")->fetchAll(\PDO::FETCH_COLUMN, 1);
            if (array_diff(['osm_id','fclass','name','geom'], $columns)) throw new \RuntimeException("Official GeoPackage has an unsupported {$table} schema.");
        }
    }

    private function build(string $source, string $sourceTimestamp, string $archive): int
    {
        $data = dirname(NearbyPlacesDatabase::path()); File::ensureDirectoryExists($data);
        $temporary = $data.'/nearby_places.'.uniqid().'.sqlite'; $target = new \PDO('sqlite:'.$temporary); $target->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION); NearbyPlacesDatabase::createSchema($target);
        $insert = $target->prepare('INSERT OR IGNORE INTO nearby_places (osm_id,osm_type,name,category,latitude,longitude,tags,source_updated_at,imported_at) VALUES (?,?,?,?,?,?,?,?,?)');
        $sourceDb = new \PDO('sqlite:'.$source); $target->beginTransaction(); $imported = $duplicates = $rejected = 0;
        foreach ([['gis_osm_pois_free', self::POIS, 'point'], ['gis_osm_pois_a_free', self::POIS, 'area'], ['gis_osm_transport_free', self::TRANSPORT, 'point'], ['gis_osm_transport_a_free', self::TRANSPORT, 'area']] as [$table, $map, $type]) {
            $classes = array_keys($map); $marks = implode(',', array_fill(0, count($classes), '?')); $statement = $sourceDb->prepare("SELECT osm_id, fclass, name, geom FROM {$table} WHERE name IS NOT NULL AND trim(name) <> '' AND fclass IN ({$marks})"); $statement->execute($classes);
            while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) { $point = $this->point($row['geom']); if (!$point || abs($point[1]) > 90 || abs($point[0]) > 180) { $rejected++; continue; } $insert->execute([(string) $row['osm_id'], $type, trim($row['name']), $map[$row['fclass']], $point[1], $point[0], json_encode(['fclass' => $row['fclass']]), $sourceTimestamp, now()->toIso8601String()]); $insert->rowCount() ? $imported++ : $duplicates++; }
        }
        $target->commit();
        if ($imported === 0 || $target->query('PRAGMA integrity_check')->fetchColumn() !== 'ok') throw new \RuntimeException('Imported database validation failed.');
        $metadata = ['source_url'=>'https://download.geofabrik.de/asia/philippines/philippines-latest-free.gpkg.zip','source_updated_at'=>$sourceTimestamp,'imported_at'=>now()->toIso8601String(),'archive_size'=>(string) filesize($archive),'duplicates'=>(string) $duplicates,'rejected_coordinates'=>(string) $rejected]; foreach ($metadata as $key=>$value) $target->prepare('INSERT INTO nearby_places_metadata VALUES (?, ?)')->execute([$key,$value]);
        $target = null; DB::purge('nearby_places'); $active = NearbyPlacesDatabase::path(); $backup = $active.'.previous'; if (is_file($active)) { @unlink($backup); rename($active, $backup); } try { rename($temporary, $active); @unlink($backup); } catch (\Throwable $e) { if (is_file($backup)) rename($backup, $active); throw $e; }
        $this->info("Imported {$imported} POIs; {$duplicates} duplicate identities and {$rejected} invalid coordinates rejected."); return self::SUCCESS;
    }

    /** Returns [longitude, latitude] from a GeoPackage point or its XY envelope centre. */
    private function point(string $geometry): ?array
    {
        if (substr($geometry, 0, 2) !== 'GP' || strlen($geometry) < 13) return null; $flags = ord($geometry[3]); $little = ($flags & 1) === 1; $envelope = ($flags >> 1) & 7; $format = $little ? 'e' : 'E';
        if ($envelope === 1 && strlen($geometry) >= 40) { $box = unpack("{$format}minx/{$format}maxx/{$format}miny/{$format}maxy", substr($geometry, 8, 32)); return [($box['minx'] + $box['maxx']) / 2, ($box['miny'] + $box['maxy']) / 2]; }
        $offset = 8; if (ord($geometry[$offset]) !== 1 || unpack('V', substr($geometry, $offset + 1, 4))[1] !== 1) return null; $point = unpack("{$format}x/{$format}y", substr($geometry, $offset + 5, 16)); return [$point['x'], $point['y']];
    }
}
