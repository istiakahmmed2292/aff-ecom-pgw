<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductService
{
    /**
     * Get all products with filters
     */
    public function getAllProducts(array $filters = [])
    {
        $query = Product::with('category')->where('is_active', true);

        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (isset($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_low':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'popular':
                    $query->orderBy('views', 'desc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return $query->paginate($filters['per_page'] ?? 12);
    }

    /**
     * Get product by slug
     */
    public function getProductBySlug(string $slug)
    {
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();
        
        // Increment views
        $product->increment('views');
        
        return $product;
    }

    /**
     * Get featured products
     */
    public function getFeaturedProducts(int $limit = 8)
    {
        return Product::where('is_featured', true)
            ->where('is_active', true)
            ->limit($limit)
            ->get();
    }

    /**
     * Create product (admin)
     */
    public function createProduct(array $data)
    {
        if (!isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        // Ensure unique slug
        $originalSlug = $data['slug'];
        $counter = 1;
        while (Product::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        return Product::create($data);
    }

    /**
     * Update product (admin)
     */
    public function updateProduct(int $productId, array $data)
    {
        $product = Product::findOrFail($productId);

        if (isset($data['name']) && $data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']);
            
            // Ensure unique slug
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Product::where('slug', $data['slug'])->where('id', '!=', $productId)->exists()) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $product->update($data);

        return $product;
    }

    /**
     * Delete product (admin)
     */
    public function deleteProduct(int $productId)
    {
        $product = Product::findOrFail($productId);
        $product->delete();

        return true;
    }

    /**
     * Get related products
     */
    public function getRelatedProducts(int $productId, int $limit = 4)
    {
        $product = Product::findOrFail($productId);

        return Product::where('category_id', $product->category_id)
            ->where('id', '!=', $productId)
            ->where('is_active', true)
            ->limit($limit)
            ->get();
    }

    /**
     * Check product availability
     */
    public function checkAvailability(int $productId, int $quantity): bool
    {
        $product = Product::findOrFail($productId);
        return $product->stock_quantity >= $quantity;
    }
}
