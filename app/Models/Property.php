<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = ['landlord_id', 'name', 'description', 'address', 'barangay', 'city', 'province', 'status'];
    public function units()
    {
        return $this->hasMany(ApartmentUnit::class);
    }
}
