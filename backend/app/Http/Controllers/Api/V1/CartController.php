<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $service) {}

    public function index(Request $request)
    {
        $cart = $this->service->getOrCreateCart($request->session()->getId());
        return response()->json(['data' => $cart->load('items.product.primaryImage')]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id'         => 'required|exists:products,id',
            'quantity'           => 'required|integer|min:1',
            'product_variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $cart = $this->service->getOrCreateCart($request->session()->getId());
        $item = $this->service->addItem($cart, $data['product_id'], $data['quantity'], $data['product_variant_id'] ?? null);

        return response()->json(['data' => $item], 201);
    }

    public function update(Request $request, CartItem $item)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1']);
        $item = $this->service->updateItem($item, $data['quantity']);
        return response()->json(['data' => $item]);
    }

    public function remove(CartItem $item)
    {
        $this->service->removeItem($item);
        return response()->json(['message' => 'Item removed.']);
    }

    public function clear(Request $request)
    {
        $cart = $this->service->getOrCreateCart($request->session()->getId());
        $this->service->clear($cart);
        return response()->json(['message' => 'Cart cleared.']);
    }
}
