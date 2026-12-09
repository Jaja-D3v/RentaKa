<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceAttachment extends Model
{
    protected $fillable = ['maintenance_request_id', 'path', 'mime_type', 'size_bytes'];

    public function maintenanceRequest()
    {
        return $this->belongsTo(MaintenanceRequest::class);
    }
}
