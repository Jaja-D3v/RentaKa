<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApartmentUnit extends Model
{
    protected $fillable = ['landlord_id', 'property_id', 'unit_code', 'unit_type', 'bedrooms', 'bathrooms', 'monthly_rent_centavos', 'availability_status', 'description'];
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
    public function listing()
    {
        return $this->hasOne(ApartmentListing::class);
    }
    public function images()
    {
        return $this->hasMany(ApartmentImage::class)->orderBy('sort_order')->orderBy('id');
    }
    public function primaryImage()
    {
        return $this->hasOne(ApartmentImage::class)
            ->where('is_primary', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
    public function utilityMeters() { return $this->hasMany(UtilityMeter::class); }
}
