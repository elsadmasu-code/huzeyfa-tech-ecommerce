<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class InventoryService
{
    public function deduct(Product $product, int $qty, string $type, string $refType = null, int $refId = null): void
    {
        $before = $product->stock;
        $after  = max(0, $before - $qty);
        $product->update(['stock' => $after]);
        $this->log($product, $type, -$qty, $before, $after, $refType, $refId);
    }

    public function restore(Product $product, int $qty, string $type, string $refType = null, int $refId = null): void
    {
        $before = $product->stock;
        $after  = $before + $qty;
        $product->update(['stock' => $after]);
        $this->log($product, $type, $qty, $before, $after, $refType, $refId);
    }

    public function adjust(Product $product, int $newStock, string $note = ''): void
    {
        $before = $product->stock;
        $product->update(['stock' => $newStock]);
        $this->log($product, 'adjustment', $newStock - $before, $before, $newStock, null, null, $note);
    }

    private function log(Product $product, string $type, int $qty, int $before, int $after, ?string $refType, ?int $refId, string $note = ''): void
    {
        InventoryMovement::create([
            'product_id'     => $product->id,
            'type'           => $type,
            'quantity'       => $qty,
            'stock_before'   => $before,
            'stock_after'    => $after,
            'reference_type' => $refType,
            'reference_id'   => $refId,
            'note'           => $note,
            'created_by'     => Auth::id(),
        ]);
    }
}
