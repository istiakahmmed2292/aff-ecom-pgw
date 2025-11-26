<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Affiliate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderService
{
    protected $cartService;
    protected $affiliateService;

    public function __construct(CartService $cartService, AffiliateService $affiliateService)
    {
        $this->cartService = $cartService;
        $this->affiliateService = $affiliateService;
    }

    /**
     * Create order from cart
     */
    public function createOrder(array $shippingData, ?string $referralCode = null)
    {
        DB::beginTransaction();

        try {
            $cartItems = $this->cartService->getCartItems();

            if ($cartItems->isEmpty()) {
                throw new \Exception('Cart is empty');
            }

            // Calculate totals
            $subtotal = $cartItems->sum('subtotal');
            $shippingCost = $this->calculateShipping($shippingData);
            $tax = $this->calculateTax($subtotal);

            // Check for affiliate commission
            $affiliate = null;
            $affiliateCommission = 0;

            if ($referralCode) {
                $affiliate = Affiliate::where('referral_code', $referralCode)
                    ->where('is_active', true)
                    ->first();

                if ($affiliate) {
                    $affiliateCommission = $this->affiliateService->calculateCommission($subtotal);
                }
            }

            $total = $subtotal + $shippingCost + $tax;

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'affiliate_id' => $affiliate?->id,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'affiliate_commission' => $affiliateCommission,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'shipping_name' => $shippingData['name'],
                'shipping_email' => $shippingData['email'],
                'shipping_phone' => $shippingData['phone'],
                'shipping_address' => $shippingData['address'],
                'shipping_city' => $shippingData['city'],
                'shipping_state' => $shippingData['state'] ?? null,
                'shipping_zip' => $shippingData['zip'],
                'shipping_country' => $shippingData['country'] ?? 'Bangladesh',
                'notes' => $shippingData['notes'] ?? null,
            ]);

            // Create order items and update stock
            foreach ($cartItems as $cartItem) {
                $product = $cartItem->product;

                if ($product->stock_quantity < $cartItem->quantity) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'cost_price' => $product->cost_price,
                    'subtotal' => $cartItem->subtotal,
                ]);

                // Update stock
                $product->decrement('stock_quantity', $cartItem->quantity);
            }

            // Don't clear cart yet - will be cleared after successful payment
            // $this->cartService->clearCart();

            DB::commit();

            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(int $orderId, string $status)
    {
        $order = Order::findOrFail($orderId);
        $order->status = $status;

        if ($status === 'completed') {
            $order->completed_at = now();
            
            // Process affiliate commission
            if ($order->affiliate_id && $order->payment_status === 'paid') {
                $this->affiliateService->processCommission($order);
            }
        }

        $order->save();

        return $order;
    }

    /**
     * Get user orders
     */
    public function getUserOrders(int $userId)
    {
        return Order::where('user_id', $userId)
            ->with(['items.product', 'payment'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get all orders (admin)
     */
    public function getAllOrders($status = null)
    {
        $query = Order::with(['user', 'items.product', 'payment']);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate(20);
    }

    /**
     * Calculate shipping cost
     */
    private function calculateShipping(array $shippingData): float
    {
        // Simple shipping calculation - can be customized
        $baseCost = 100; // Base shipping cost in BDT
        
        if (isset($shippingData['city']) && strtolower($shippingData['city']) === 'dhaka') {
            return 60; // Inside Dhaka
        }

        return $baseCost; // Outside Dhaka
    }

    /**
     * Calculate tax
     */
    private function calculateTax(float $subtotal): float
    {
        // 0% tax for now - can be customized
        return 0;
    }

    /**
     * Get order details
     */
    public function getOrderDetails(int $orderId)
    {
        return Order::with(['items.product', 'payment', 'affiliate.user', 'returns'])
            ->findOrFail($orderId);
    }

    /**
     * Cancel order
     */
    public function cancelOrder(int $orderId)
    {
        DB::beginTransaction();

        try {
            $order = Order::findOrFail($orderId);

            if (!in_array($order->status, ['pending', 'processing'])) {
                throw new \Exception('Order cannot be cancelled');
            }

            $order->status = 'cancelled';
            $order->save();

            // Restore stock
            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }

            DB::commit();

            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
