<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    protected $fillable = [
        'product_id', 'type', 'quantity', 'stock_before', 'stock_after',
        'reference_type', 'reference_id', 'note', 'created_by',
    ];

    protected $casts = ['quantity' => 'integer', 'stock_before' => 'integer', 'stock_after' => 'integer'];

    public function product()   { return $this->belongsTo(Product::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
}
