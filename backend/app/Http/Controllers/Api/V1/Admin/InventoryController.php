<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(private InventoryService $service) {}

    public function index()
    {
        $products = Product::select('id', 'name', 'sku', 'stock', 'low_stock_threshold', 'status')
            ->orderBy('stock')
            ->paginate(20);

        return response()->json(['data' => $products]);
    }

    public function adjust(Request $request, Product $product)
    {
        $data = $request->validate([
            'stock' => 'required|integer|min:0',
            'note'  => 'nullable|string',
        ]);

        $this->service->adjust($product, $data['stock'], $data['note'] ?? '');

        return response()->json(['data' => $product->fresh(), 'message' => 'Stock adjusted.']);
    }

    public function movements(Product $product)
    {
        $movements = InventoryMovement::where('product_id', $product->id)
            ->with('createdBy:id,name')
            ->latest()
            ->paginate(20);

        return response()->json(['data' => $movements]);
    }
}
