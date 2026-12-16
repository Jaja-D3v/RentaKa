<?php

namespace App\Console\Commands;

use App\Services\NearbyPlacesDatabase;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NearbyPlacesStatus extends Command
{
    protected $signature = 'nearby-places:status';
    protected $description = 'Show local OpenStreetMap nearby-places database status';

    public function handle(): int
    {
        $path = NearbyPlacesDatabase::path();
        if (!NearbyPlacesDatabase::available()) {
            $this->error("Unavailable: {$path}. Run nearby-places:import.");
            return self::FAILURE;
        }
        $db = DB::connection('nearby_places');
        $meta = $db->table('nearby_places_metadata')->pluck('value', 'key');
        $this->table(['Item', 'Value'], [
            ['Database', $path], ['Size', number_format(filesize($path)).' bytes'], ['POIs', $db->table('nearby_places')->count()],
            ['Imported', $meta['imported_at'] ?? 'unknown'], ['Extract timestamp', $meta['source_updated_at'] ?? 'unknown'], ['Source', $meta['source_url'] ?? 'unknown'],
        ]);
        $this->table(['Category', 'POIs'], $db->table('nearby_places')->selectRaw('category, count(*) as count')->groupBy('category')->orderBy('category')->get()->map(fn ($r) => [$r->category, $r->count])->all());
        return self::SUCCESS;
    }
}
