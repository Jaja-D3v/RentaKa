<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAllocation extends Model
{
    protected $fillable = ['payment_id', 'invoice_id', 'amount_centavos'];
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
