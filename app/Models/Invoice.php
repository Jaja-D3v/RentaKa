<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['landlord_id', 'lease_id', 'invoice_type', 'invoice_number', 'billing_period', 'issue_date', 'due_date', 'total_centavos', 'balance_centavos', 'status'];
    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }
    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class);
    }
}
