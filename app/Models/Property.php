<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = ['landlord_id', 'name', 'description', 'address', 'barangay', 'city', 'province', 'latitude', 'longitude', 'geocoded_at', 'status'];
    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'geocoded_at' => 'datetime',
        ];
    }
    public function units()
    {
        return $this->hasMany(ApartmentUnit::class);
    }
    public function landlord()
    {
        return $this->belongsTo(Landlord::class);
    }
    public function utilityMeters() { return $this->hasMany(UtilityMeter::class); }
}
