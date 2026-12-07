<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function list(array $filters = [])
    {
        $query = Product::with(['category', 'brand', 'primaryImage'])
            ->where('status', 'published');

        if (!empty($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }
        if (!empty($filters['brand'])) {
            $query->where('brand_id', $filters['brand']);
        }
        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }
        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }
        if (!empty($filters['condition'])) {
            $query->where('condition', $filters['condition']);
        }
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('description', 'like', "%{$filters['search']}%")
                  ->orWhere('sku', 'like', "%{$filters['search']}%");
            });
        }
        if (!empty($filters['featured'])) {
            $query->where('is_featured', true);
        }

        $sort = $filters['sort'] ?? 'latest';
        match($sort) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc'   => $query->orderBy('name'),
            default      => $query->latest(),
        };

        return $query->paginate($filters['per_page'] ?? 12);
    }

    public function create(array $data): Product
    {
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);

        $product = Product::create($data);

        if (!empty($data['images'])) {
            $this->uploadImages($product, $data['images']);
        }

        return $product->load(['category', 'brand', 'images']);
    }

    public function update(Product $product, array $data): Product
    {
        if (!empty($data['name'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);
        }

        $product->update($data);

        if (!empty($data['images'])) {
            $this->uploadImages($product, $data['images']);
        }

        return $product->fresh(['category', 'brand', 'images']);
    }

    private function uploadImages(Product $product, array $images): void
    {
        foreach ($images as $index => $image) {
            if ($image instanceof UploadedFile) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'path'       => $path,
                    'is_primary' => $index === 0 && !$product->primaryImage()->exists(),
                    'sort_order' => $index,
                ]);
            }
        }
    }
}
