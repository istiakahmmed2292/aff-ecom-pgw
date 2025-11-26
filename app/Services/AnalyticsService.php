<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductReturn;
use App\Models\Damage;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(array $dateRange = [])
    {
        $query = $this->applyDateRange(Order::query(), $dateRange);

        $totalOrders = (clone $query)->count();
        $completedOrders = (clone $query)->where('status', 'completed')->count();
        $pendingOrders = (clone $query)->where('status', 'pending')->count();
        $cancelledOrders = (clone $query)->where('status', 'cancelled')->count();

        $totalRevenue = (clone $query)
            ->where('status', 'completed')
            ->where('payment_status', 'paid')
            ->sum('total');

        $totalProfit = $this->calculateTotalProfit($dateRange);
        $totalLoss = $this->calculateTotalLoss($dateRange);
        $netProfit = $totalProfit - $totalLoss;

        // Product statistics
        $totalProducts = \App\Models\Product::where('is_active', true)->count();
        $lowStockProducts = \App\Models\Product::where('stock_quantity', '<', 10)
            ->where('stock_quantity', '>', 0)
            ->where('is_active', true)
            ->count();

        return [
            'total_orders' => $totalOrders,
            'completed_orders' => $completedOrders,
            'pending_orders' => $pendingOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_revenue' => $totalRevenue,
            'total_profit' => $totalProfit,
            'total_loss' => $totalLoss,
            'net_profit' => $netProfit,
            'total_products' => $totalProducts,
            'low_stock_products' => $lowStockProducts,
        ];
    }

    /**
     * Calculate total profit from completed orders
     */
    public function calculateTotalProfit(array $dateRange = [])
    {
        $query = OrderItem::whereHas('order', function ($q) use ($dateRange) {
            $q->where('status', 'completed')
                ->where('payment_status', 'paid');
            
            if (!empty($dateRange)) {
                if (isset($dateRange['from'])) {
                    $q->where('completed_at', '>=', $dateRange['from']);
                }
                if (isset($dateRange['to'])) {
                    $q->where('completed_at', '<=', $dateRange['to']);
                }
            }
        });

        $profit = 0;
        $items = $query->get();

        foreach ($items as $item) {
            if ($item->cost_price) {
                $profit += ($item->price - $item->cost_price) * $item->quantity;
            }
        }

        // Subtract affiliate commissions
        $affiliateCommissions = Order::where('status', 'completed')
            ->where('payment_status', 'paid');
        
        if (!empty($dateRange)) {
            if (isset($dateRange['from'])) {
                $affiliateCommissions->where('completed_at', '>=', $dateRange['from']);
            }
            if (isset($dateRange['to'])) {
                $affiliateCommissions->where('completed_at', '<=', $dateRange['to']);
            }
        }

        $profit -= $affiliateCommissions->sum('affiliate_commission');

        return $profit;
    }

    /**
     * Calculate total loss (returns + damages)
     */
    public function calculateTotalLoss(array $dateRange = [])
    {
        // Loss from returns
        $returnsQuery = ProductReturn::where('status', 'completed');
        $returnsQuery = $this->applyDateRange($returnsQuery, $dateRange, 'completed_at');
        $returnsLoss = $returnsQuery->sum('refund_amount');

        // Loss from damages
        $damagesQuery = Damage::query();
        $damagesQuery = $this->applyDateRange($damagesQuery, $dateRange, 'damage_date');
        $damagesLoss = $damagesQuery->sum('loss_amount');

        return $returnsLoss + $damagesLoss;
    }

    /**
     * Get sales report
     */
    public function getSalesReport(array $dateRange = [])
    {
        $query = Order::where('status', 'completed')
            ->where('payment_status', 'paid');

        $query = $this->applyDateRange($query, $dateRange, 'completed_at');

        $orders = $query->with('items')->get();

        $report = [
            'total_sales' => $orders->sum('total'),
            'total_orders' => $orders->count(),
            'average_order_value' => $orders->count() > 0 ? $orders->sum('total') / $orders->count() : 0,
            'total_items_sold' => $orders->sum(function ($order) {
                return $order->items->sum('quantity');
            }),
        ];

        return $report;
    }

    /**
     * Get product performance
     */
    public function getProductPerformance(int $limit = 10)
    {
        return OrderItem::select('product_id', 'product_name')
            ->selectRaw('SUM(quantity) as total_sold')
            ->selectRaw('SUM(subtotal) as total_revenue')
            ->whereHas('order', function ($q) {
                $q->where('status', 'completed');
            })
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_sold', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get return statistics
     */
    public function getReturnStats(array $dateRange = [])
    {
        $query = ProductReturn::query();
        $query = $this->applyDateRange($query, $dateRange);

        return [
            'total_returns' => (clone $query)->count(),
            'pending_returns' => (clone $query)->where('status', 'pending')->count(),
            'approved_returns' => (clone $query)->where('status', 'approved')->count(),
            'completed_returns' => (clone $query)->where('status', 'completed')->count(),
            'rejected_returns' => (clone $query)->where('status', 'rejected')->count(),
            'total_refund_amount' => (clone $query)->where('status', 'completed')->sum('refund_amount'),
        ];
    }

    /**
     * Get damage statistics
     */
    public function getDamageStats(array $dateRange = [])
    {
        $query = Damage::query();
        $query = $this->applyDateRange($query, $dateRange, 'damage_date');

        return [
            'total_damages' => (clone $query)->count(),
            'total_quantity_damaged' => (clone $query)->sum('quantity'),
            'total_loss' => (clone $query)->sum('loss_amount'),
        ];
    }

    /**
     * Apply date range to query
     */
    private function applyDateRange($query, array $dateRange, string $column = 'created_at')
    {
        if (!empty($dateRange)) {
            if (isset($dateRange['from'])) {
                $query->where($column, '>=', $dateRange['from']);
            }
            if (isset($dateRange['to'])) {
                $query->where($column, '<=', $dateRange['to']);
            }
        }

        return $query;
    }

    /**
     * Get monthly sales trend
     */
    public function getMonthlySalesTrend(int $months = 12)
    {
        $data = Order::where('status', 'completed')
            ->where('payment_status', 'paid')
            ->where('completed_at', '>=', now()->subMonths($months))
            ->selectRaw('DATE_FORMAT(completed_at, "%Y-%m") as month')
            ->selectRaw('COUNT(*) as orders')
            ->selectRaw('SUM(total) as revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return $data;
    }
}
