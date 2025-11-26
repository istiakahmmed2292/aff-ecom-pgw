<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display product listing
     */
    public function index(Request $request)
    {
        $filters = [
            'category_id' => $request->category_id,
            'search' => $request->search,
            'min_price' => $request->min_price,
            'max_price' => $request->max_price,
            'sort' => $request->sort,
            'per_page' => $request->per_page ?? 12,
        ];

        $products = $this->productService->getAllProducts($filters);
        $categories = \App\Models\Category::withCount('products')->get();

        return view('products.index', compact('products', 'filters', 'categories'));
    }

    /**
     * Display single product
     */
    public function show($id)
    {
        // Check if it's numeric ID or slug
        if (is_numeric($id)) {
            $product = \App\Models\Product::with('category')->findOrFail($id);
        } else {
            $product = $this->productService->getProductBySlug($id);
        }
        
        $relatedProducts = $this->productService->getRelatedProducts($product->id);

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
