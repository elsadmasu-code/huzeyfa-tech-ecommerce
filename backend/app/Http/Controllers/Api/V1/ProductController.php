<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function index(Request $request)
    {
        $products = $this->service->list($request->all());
        return response()->json(['data' => $products]);
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'brand', 'images', 'variants', 'reviews' => fn($q) => $q->where('is_approved', true)->with('user')])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return response()->json(['data' => $product]);
    }

    public function featured()
    {
        $products = Product::with(['primaryImage'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();

        return response()->json(['data' => $products]);
    }
}
