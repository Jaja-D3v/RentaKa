<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Landlord extends Model
{
    protected $fillable = ['business_name', 'status', 'payment_mode', 'posting_limit'];
    public function properties()
    {
        return $this->hasMany(Property::class);
    }
    public function members()
    {
        return $this->hasMany(LandlordMembership::class);
    }
}
