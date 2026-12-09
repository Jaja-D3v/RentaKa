<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    protected $fillable = ['landlord_id', 'apartment_unit_id', 'tenant_user_id', 'title', 'description', 'category', 'priority', 'status', 'landlord_response', 'resolution_notes', 'completed_at'];
    protected function casts(): array
    {
        return ['completed_at' => 'datetime'];
    }
    public function attachments()
    {
        return $this->hasMany(MaintenanceAttachment::class);
    }
    public function unit()
    {
        return $this->belongsTo(ApartmentUnit::class, 'apartment_unit_id');
    }
}
