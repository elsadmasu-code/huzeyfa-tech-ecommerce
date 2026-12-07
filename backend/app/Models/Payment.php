<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id', 'method', 'amount', 'status',
        'transaction_ref', 'proof_image', 'notes', 'verified_by', 'verified_at',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'status'      => PaymentStatus::class,
        'verified_at' => 'datetime',
    ];

    public function order()      { return $this->belongsTo(Order::class); }
    public function verifiedBy() { return $this->belongsTo(User::class, 'verified_by'); }
}
