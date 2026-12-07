<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductManagementController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index(Request $request)
    {
        $products = Product::with(['category', 'brand', 'primaryImage'])
            ->when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return response()->json(['data' => $products]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:200',
            'sku'               => 'required|string|unique:products,sku',
            'description'       => 'nullable|string',
            'short_description' => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'compare_price'     => 'nullable|numeric|min:0',
            'category_id'       => 'nullable|exists:categories,id',
            'brand_id'          => 'nullable|exists:brands,id',
            'condition'         => 'required|in:new,used',
            'condition_description' => 'nullable|string',
            'stock'             => 'required|integer|min:0',
            'status'            => 'required|in:draft,published,archived',
            'is_featured'       => 'boolean',
            'images.*'          => 'nullable|image|max:5120',
        ]);

        $data['images'] = $request->file('images') ?? [];

        $product = $this->service->create($data);

        return response()->json(['data' => $product], 201);
    }

    public function show(Product $product)
    {
        return response()->json(['data' => $product->load(['category', 'brand', 'images', 'variants'])]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'              => 'sometimes|string|max:200',
            'sku'               => "sometimes|string|unique:products,sku,{$product->id}",
            'description'       => 'nullable|string',
            'price'             => 'sometimes|numeric|min:0',
            'compare_price'     => 'nullable|numeric|min:0',
            'category_id'       => 'nullable|exists:categories,id',
            'brand_id'          => 'nullable|exists:brands,id',
            'condition'         => 'sometimes|in:new,used',
            'stock'             => 'sometimes|integer|min:0',
            'status'            => 'sometimes|in:draft,published,archived',
            'is_featured'       => 'boolean',
            'images.*'          => 'nullable|image|max:5120',
        ]);

        $data['images'] = $request->file('images') ?? [];

        $product = $this->service->update($product, $data);

        return response()->json(['data' => $product]);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Product deleted.']);
    }
}
