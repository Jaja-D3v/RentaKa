<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApartmentListing extends Model
{
    protected $fillable = ['landlord_id', 'apartment_unit_id', 'title', 'description', 'publication_status', 'moderated'];
    public function unit()
    {
        return $this->belongsTo(ApartmentUnit::class, 'apartment_unit_id');
    }
}
