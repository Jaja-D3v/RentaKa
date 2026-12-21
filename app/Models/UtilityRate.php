<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UtilityRate extends Model
{
    protected $fillable = ['landlord_id', 'property_id', 'apartment_unit_id', 'meter_type', 'scope_key', 'rate_per_unit', 'effective_from', 'effective_to', 'created_by'];
    protected function casts(): array { return ['rate_per_unit' => 'decimal:4', 'effective_from' => 'date', 'effective_to' => 'date']; }
}
