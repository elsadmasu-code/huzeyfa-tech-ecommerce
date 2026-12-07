<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(private InventoryService $inventory) {}

    public function createFromCart(Cart $cart, array $data): Order
    {
        $items = $cart->items()->with('product')->get();
        abort_if($items->isEmpty(), 422, 'Cart is empty.');

        return DB::transaction(function () use ($cart, $items, $data) {
            // Validate stock and calculate subtotal
            $subtotal = 0;
            foreach ($items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                abort_if(!$product || !$product->isPublished(), 422, "Product '{$item->product->name}' is unavailable.");
                abort_if($product->stock < $item->quantity, 422, "Insufficient stock for '{$product->name}'.");
                $subtotal += $item->price * $item->quantity;
            }

            // Apply coupon
            $discount = 0;
            $couponId = null;
            $couponCode = null;
            if (!empty($data['coupon_code'])) {
                $coupon = Coupon::where('code', $data['coupon_code'])->first();
                if ($coupon && $coupon->isValid() && $subtotal >= $coupon->min_order_amount) {
                    $discount  = $coupon->calculateDiscount($subtotal);
                    $couponId  = $coupon->id;
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }
            }

            $deliveryFee = $data['delivery_method'] === 'pickup' ? 0 : (float)($data['delivery_fee'] ?? 50);
            $total = $subtotal - $discount + $deliveryFee;

            $order = Order::create([
                'order_number'    => 'HT-' . strtoupper(Str::random(8)),
                'user_id'         => $cart->user_id,
                'recipient_name'  => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'recipient_email' => $data['recipient_email'] ?? null,
                'shipping_address'=> $data['shipping_address'],
                'delivery_method' => $data['delivery_method'] ?? 'delivery',
                'delivery_fee'    => $deliveryFee,
                'subtotal'        => $subtotal,
                'discount_amount' => $discount,
                'total'           => $total,
                'coupon_id'       => $couponId,
                'coupon_code'     => $couponCode,
                'payment_method'  => $data['payment_method'],
                'status'          => OrderStatus::Pending,
                'notes'           => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = Product::find($item->product_id);
                $order->items()->create([
                    'product_id'         => $product->id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name'       => $product->name,
                    'product_sku'        => $product->sku,
                    'unit_price'         => $item->price,
                    'quantity'           => $item->quantity,
                    'subtotal'           => $item->price * $item->quantity,
                ]);

                $this->inventory->deduct($product, $item->quantity, 'sale', Order::class, $order->id);
            }

            $order->statusHistory()->create([
                'status'  => OrderStatus::Pending,
                'comment' => 'Order placed.',
            ]);

            $cart->items()->delete();

            return $order->load('items', 'payment', 'statusHistory');
        });
    }

    public function updateStatus(Order $order, string $newStatus, ?string $comment = null, ?int $adminId = null): Order
    {
        $current = $order->status;
        $next    = OrderStatus::from($newStatus);

        abort_unless($current->canTransitionTo($next), 422, "Cannot transition from {$current->value} to {$newStatus}.");

        $order->update(['status' => $next]);

        $order->statusHistory()->create([
            'status'     => $next,
            'comment'    => $comment,
            'changed_by' => $adminId,
        ]);

        if ($next === OrderStatus::Cancelled) {
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $this->inventory->restore($product, $item->quantity, 'return', Order::class, $order->id);
                }
            }
        }

        return $order->fresh('statusHistory');
    }
}
