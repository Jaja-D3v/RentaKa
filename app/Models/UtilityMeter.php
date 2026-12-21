<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UtilityMeter extends Model
{
    protected $fillable = ['landlord_id', 'property_id', 'apartment_unit_id', 'meter_type', 'measurement_unit', 'meter_identifier', 'serial_number', 'initial_reading', 'initial_reading_date', 'installation_date', 'status', 'active_key'];
    protected function casts(): array { return ['initial_reading' => 'decimal:3', 'initial_reading_date' => 'date', 'installation_date' => 'date']; }
    public function property() { return $this->belongsTo(Property::class); }
    public function unit() { return $this->belongsTo(ApartmentUnit::class, 'apartment_unit_id'); }
    public function readings() { return $this->hasMany(UtilityMeterReading::class); }
    public function replacement() { return $this->hasOne(UtilityMeterReplacement::class, 'previous_meter_id'); }
}
