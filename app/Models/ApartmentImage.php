<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApartmentImage extends Model
{
    protected $fillable = ['apartment_unit_id', 'path', 'alt_text', 'is_primary', 'sort_order'];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function unit()
    {
        return $this->belongsTo(ApartmentUnit::class, 'apartment_unit_id');
    }
}
