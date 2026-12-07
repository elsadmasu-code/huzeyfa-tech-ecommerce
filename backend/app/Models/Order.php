<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'user_id',
        'recipient_name', 'recipient_phone', 'recipient_email',
        'shipping_address', 'delivery_method', 'delivery_fee',
        'subtotal', 'discount_amount', 'total',
        'coupon_id', 'coupon_code',
        'payment_method', 'status', 'notes',
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'subtotal'         => 'decimal:2',
        'discount_amount'  => 'decimal:2',
        'delivery_fee'     => 'decimal:2',
        'total'            => 'decimal:2',
        'status'           => OrderStatus::class,
    ];

    public function user()          { return $this->belongsTo(User::class); }
    public function items()         { return $this->hasMany(OrderItem::class); }
    public function payment()       { return $this->hasOne(Payment::class); }
    public function statusHistory() { return $this->hasMany(OrderStatusHistory::class)->latest(); }
    public function coupon()        { return $this->belongsTo(Coupon::class); }
}
