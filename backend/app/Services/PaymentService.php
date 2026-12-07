<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentService
{
    public function record(Order $order, array $data): Payment
    {
        return Payment::create([
            'order_id'        => $order->id,
            'method'          => $data['method'],
            'amount'          => $order->total,
            'status'          => PaymentStatus::Pending,
            'transaction_ref' => $data['transaction_ref'] ?? null,
            'proof_image'     => $data['proof_image'] ?? null,
            'notes'           => $data['notes'] ?? null,
        ]);
    }

    public function verify(Payment $payment, bool $approve): Payment
    {
        $payment->update([
            'status'      => $approve ? PaymentStatus::Paid : PaymentStatus::Failed,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return $payment;
    }
}
