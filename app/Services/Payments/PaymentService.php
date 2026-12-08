<?php
namespace App\Services\Payments;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class PaymentService {
 public function confirm(Payment $payment, Invoice $invoice, int $amount, int $actorId): void {
  DB::transaction(function () use ($payment,$invoice,$amount,$actorId) {
   $invoice = Invoice::lockForUpdate()->findOrFail($invoice->id);
   if ($payment->status !== 'pending' || $amount < 1 || $amount > $invoice->balance_centavos) throw ValidationException::withMessages(['amount'=>'Payment is no longer valid for this invoice.']);
   $payment->update(['status'=>'paid','amount_centavos'=>$amount,'paid_at'=>now()]);
   DB::table('payment_allocations')->insert(['payment_id'=>$payment->id,'invoice_id'=>$invoice->id,'amount_centavos'=>$amount,'created_at'=>now(),'updated_at'=>now()]);
   $balance=$invoice->balance_centavos-$amount; $invoice->update(['balance_centavos'=>$balance,'status'=>$balance===0?'paid':'partially_paid']);
   DB::table('activity_logs')->insert(['actor_user_id'=>$actorId,'landlord_id'=>$invoice->landlord_id,'action'=>'payment.confirmed','subject_type'=>'payment','subject_id'=>$payment->id,'created_at'=>now(),'updated_at'=>now()]);
  });
 }
}
