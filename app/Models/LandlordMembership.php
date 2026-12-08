<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandlordMembership extends Model
{
    protected $fillable = ['landlord_id', 'user_id', 'membership_role', 'status'];
    public function landlord()
    {
        return $this->belongsTo(Landlord::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
