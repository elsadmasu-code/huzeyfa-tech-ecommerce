<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function getOrCreateCart(?string $sessionId = null): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function addItem(Cart $cart, int $productId, int $quantity, ?int $variantId = null): CartItem
    {
        $product = Product::findOrFail($productId);

        abort_if(!$product->isPublished(), 422, 'Product is not available.');
        abort_if($product->stock < $quantity, 422, 'Insufficient stock.');

        $price = $variantId
            ? ($product->variants()->findOrFail($variantId)->price ?? $product->price)
            : $product->price;

        $item = $cart->items()->where('product_id', $productId)
            ->where('product_variant_id', $variantId)->first();

        if ($item) {
            $newQty = $item->quantity + $quantity;
            abort_if($product->stock < $newQty, 422, 'Insufficient stock.');
            $item->update(['quantity' => $newQty]);
            return $item;
        }

        return $cart->items()->create([
            'product_id'         => $productId,
            'product_variant_id' => $variantId,
            'quantity'           => $quantity,
            'price'              => $price,
        ]);
    }

    public function updateItem(CartItem $item, int $quantity): CartItem
    {
        abort_if($item->product->stock < $quantity, 422, 'Insufficient stock.');
        $item->update(['quantity' => $quantity]);
        return $item;
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }
}
