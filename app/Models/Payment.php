<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['landlord_id', 'tenant_user_id', 'method', 'status', 'amount_centavos', 'provider_reference', 'checkout_session_id', 'currency', 'failure_reason', 'paid_at'];
    protected function casts(): array
    {
        return ['paid_at' => 'datetime'];
    }
    public function allocations()
    {
        return $this->hasMany(PaymentAllocation::class);
    }
}
