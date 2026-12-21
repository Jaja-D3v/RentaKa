<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UtilityMeterReplacement extends Model
{
    protected $fillable = ['landlord_id', 'previous_meter_id', 'replacement_meter_id', 'replaced_on', 'reason', 'recorded_by'];
    protected function casts(): array { return ['replaced_on' => 'date']; }
}
