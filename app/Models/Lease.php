<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
    protected $fillable = ['landlord_id', 'apartment_unit_id', 'tenant_user_id', 'start_date', 'end_date', 'due_day', 'monthly_rent_centavos', 'status'];
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_user_id');
    }
    public function unit()
    {
        return $this->belongsTo(ApartmentUnit::class, 'apartment_unit_id');
    }
    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
