<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use App\Services\OrderService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    protected $analyticsService;
    protected $orderService;
    protected $productService;

    public function __construct(
        AnalyticsService $analyticsService,
        OrderService $orderService,
        ProductService $productService
    ) {
        $this->middleware(['auth', 'admin']);
        $this->analyticsService = $analyticsService;
        $this->orderService = $orderService;
        $this->productService = $productService;
    }

    /**
     * Admin dashboard
     */
    public function index(Request $request)
    {
        $dateRange = [];
        
        if ($request->from) {
            $dateRange['from'] = $request->from;
        }
        
        if ($request->to) {
            $dateRange['to'] = $request->to;
        }

        $stats = $this->analyticsService->getDashboardStats($dateRange);
        
        // Get recent orders with user relationship
        $recentOrders = \App\Models\Order::with('user')
            ->latest()
            ->take(10)
            ->get();
        
        // Get low stock products
        $lowStockProducts = \App\Models\Product::where('stock_quantity', '<', 10)
            ->where('stock_quantity', '>', 0)
            ->get();
        
        // Chart data for sales overview (last 7 days)
        $chartData = [
            'labels' => [],
            'sales' => []
        ];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $chartData['labels'][] = $date->format('M d');
            
            $dailySales = \App\Models\Order::whereDate('created_at', $date)
                ->where('status', '!=', 'cancelled')
                ->sum('total');
            
            $chartData['sales'][] = (float) $dailySales;
        }
        
        // Order status distribution
        $orderStatusData = [
            \App\Models\Order::where('status', 'pending')->count(),
            \App\Models\Order::where('status', 'processing')->count(),
            \App\Models\Order::where('status', 'completed')->count(),
            \App\Models\Order::where('status', 'cancelled')->count(),
            \App\Models\Order::where('status', 'refunded')->count(),
        ];

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'lowStockProducts',
            'chartData',
            'orderStatusData'
        ));
    }
}
