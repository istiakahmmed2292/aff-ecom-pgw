<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index()
    {
        // Get featured products (you can add a 'is_featured' column or just get latest)
        $featuredProducts = Product::where('stock_quantity', '>', 0)
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();
        
        // Get categories with product count
        $categories = Category::withCount('products')->get();
        
        return view('home', compact('featuredProducts', 'categories'));
    }
}
