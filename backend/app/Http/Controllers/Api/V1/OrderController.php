<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orderService, private CartService $cartService) {}

    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['items', 'payment'])
            ->latest()
            ->paginate(10);

        return response()->json(['data' => $orders]);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return response()->json(['data' => $order->load('items', 'payment', 'statusHistory')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipient_name'           => 'required|string',
            'recipient_phone'          => 'required|string',
            'recipient_email'          => 'nullable|email',
            'shipping_address'         => 'required|array',
            'shipping_address.line1'   => 'required|string',
            'shipping_address.city'    => 'required|string',
            'delivery_method'          => 'required|in:delivery,pickup',
            'payment_method'           => 'required|string',
            'coupon_code'              => 'nullable|string',
            'notes'                    => 'nullable|string',
        ]);

        $cart  = $this->cartService->getOrCreateCart($request->session()->getId());
        $order = $this->orderService->createFromCart($cart, $data);

        return response()->json(['data' => $order], 201);
    }
}
