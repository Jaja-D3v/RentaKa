<?php

namespace App\Services\Payments;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Receipt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class PaymentService
{
    public function confirm(Payment $payment, Invoice $invoice, int $amount, int $actorId): void
    {
        DB::transaction(function () use ($payment, $invoice, $amount, $actorId) {
            $invoice = Invoice::lockForUpdate()->findOrFail($invoice->id);
            $payment = Payment::lockForUpdate()->findOrFail($payment->id);
            abort_unless($payment->tenant_user_id === $invoice->lease->tenant_user_id, 422, 'Payment tenant does not match this invoice.');
            abort_unless($payment->landlord_id === $invoice->landlord_id && $payment->currency === 'PHP', 422, 'Payment does not match this invoice currency or workspace.');
            abort_unless(DB::table('payment_allocations')->where('payment_id', $payment->id)->where('invoice_id', $invoice->id)->exists(), 422, 'Payment is not allocated to this invoice.');
            if ($payment->status !== 'pending' || $amount < 1 || $amount > $invoice->balance_centavos) throw ValidationException::withMessages(['amount' => 'Payment is no longer valid for this invoice.']);
            $payment->update(['status' => 'paid', 'amount_centavos' => $amount, 'paid_at' => now()]);
            DB::table('payment_allocations')->updateOrInsert(['payment_id' => $payment->id, 'invoice_id' => $invoice->id], ['amount_centavos' => $amount, 'updated_at' => now(), 'created_at' => now()]);
            $balance = $invoice->balance_centavos - $amount;
            $invoice->update(['balance_centavos' => $balance, 'status' => $balance === 0 ? 'paid' : 'partially_paid']);
            Receipt::firstOrCreate(
                ['payment_id' => $payment->id],
                ['receipt_number' => 'RS-RCP-' . str_pad((string) $payment->id, 8, '0', STR_PAD_LEFT), 'document_path' => null]
            );
            DB::table('activity_logs')->insert(['actor_user_id' => $actorId > 0 ? $actorId : null, 'landlord_id' => $invoice->landlord_id, 'action' => 'payment.confirmed', 'subject_type' => 'payment', 'subject_id' => $payment->id, 'created_at' => now(), 'updated_at' => now()]);
            $tenant = \App\Models\User::find($payment->tenant_user_id);
            $tenant?->notifications()->create([
                'id' => (string) Str::uuid(),
                'type' => 'RentSpace\\Notifications\\PaymentConfirmed',
                'data' => json_encode([
                    'title' => 'Payment confirmed',
                    'body' => '₱' . number_format($amount / 100, 2) . ' was confirmed for invoice ' . $invoice->invoice_number . '.',
                ]),
            ]);
        });
    }
    public function markFailed(Payment $payment, string $reason): void
    {
        if ($payment->status === 'pending') $payment->update(['status' => 'failed', 'failure_reason' => str($reason)->limit(500)]);
    }

    public function markExpired(Payment $payment, string $reason): void
    {
        if ($payment->status === 'pending') $payment->update(['status' => 'failed', 'failure_reason' => str($reason)->limit(500)]);
    }

    public function reverse(Payment $payment, string $reason): void
    {
        DB::transaction(function () use ($payment, $reason) {
            $payment = Payment::lockForUpdate()->findOrFail($payment->id);
            if ($payment->status !== 'paid') return;
            $allocation = $payment->allocations()->first();
            if ($allocation) {
                $invoice = Invoice::lockForUpdate()->findOrFail($allocation->invoice_id);
                $invoice->update([
                    'balance_centavos' => min($invoice->total_centavos, $invoice->balance_centavos + $allocation->amount_centavos),
                    'status' => $invoice->balance_centavos + $allocation->amount_centavos >= $invoice->total_centavos ? 'unpaid' : 'partially_paid',
                ]);
                $allocation->update(['amount_centavos' => 0]);
            }
            $payment->update(['status' => 'reversed', 'failure_reason' => str($reason)->limit(500)]);
            DB::table('activity_logs')->insert([
                'actor_user_id' => null,
                'landlord_id' => $payment->landlord_id,
                'action' => 'payment.reversed',
                'subject_type' => 'payment',
                'subject_id' => $payment->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
