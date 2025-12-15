<?php

namespace App\Services;

use App\Events\PaymentConfirmed;
use App\Events\PaymentRefused;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Confirm a payment and send notification.
     */
    public function confirmPayment(Payment $payment): Payment
    {
        return DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            // Update invoice status
            $payment->invoice->update(['status' => 'paid']);

            // Dispatch event to send webhook notification
            event(new PaymentConfirmed($payment));

            return $payment->fresh();
        });
    }

    /**
     * Refuse a payment and send notification.
     */
    public function refusePayment(Payment $payment, string $reason): Payment
    {
        return DB::transaction(function () use ($payment, $reason) {
            $payment->update([
                'status' => 'refused',
                'refused_at' => now(),
                'refusal_reason' => $reason,
            ]);

            // Update invoice status
            $payment->invoice->update(['status' => 'failed']);

            // Dispatch event to send webhook notification
            event(new PaymentRefused($payment));

            return $payment->fresh();
        });
    }
}
