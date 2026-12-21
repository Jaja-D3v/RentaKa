<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UtilityMeterReading extends Model
{
    protected $fillable = ['utility_meter_id', 'landlord_id', 'reading', 'reading_date', 'reading_type', 'recorded_by'];
    protected function casts(): array { return ['reading' => 'decimal:3', 'reading_date' => 'date']; }
    public function meter() { return $this->belongsTo(UtilityMeter::class, 'utility_meter_id'); }
}
