<?php

namespace App\Http\Controllers;

use App\Services\BkashService;
use App\Services\OrderService;
use App\Services\CartService;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    protected $bkashService;
    protected $orderService;

    public function __construct(BkashService $bkashService, OrderService $orderService)
    {
        $this->middleware('auth');
        $this->bkashService = $bkashService;
        $this->orderService = $orderService;
    }

    /**
     * Initialize Bkash payment
     */
    public function bkash(int $orderId)
    {
        $order = Order::findOrFail($orderId);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status !== 'pending') {
            return redirect()->route('order.show', $order->id)
                ->with('error', 'Payment already processed');
        }

        try {
            $paymentData = $this->bkashService->createPayment($order);

            if (isset($paymentData['bkashURL'])) {
                return redirect($paymentData['bkashURL']);
            }

            return back()->with('error', 'Failed to initialize payment');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Bkash payment callback
     */
    public function bkashCallback(Request $request)
    {
        $paymentId = $request->paymentID;
        $status = $request->status;

        if ($status === 'success' && $paymentId) {
            try {
                $result = $this->bkashService->executePayment($paymentId);

                if ($result['success']) {
                    $order = $result['order'];

                    // Update order status to processing
                    $this->orderService->updateOrderStatus($order->id, 'processing');
                    
                    // Clear cart after successful payment
                    app(CartService::class)->clearCart();

                    return redirect()->route('order.success', $order->id)
                        ->with('success', 'Payment successful');
                }

                return redirect()->route('payment.failed')
                    ->with('error', 'Payment execution failed');
            } catch (\Exception $e) {
                return redirect()->route('payment.failed')
                    ->with('error', $e->getMessage());
            }
        }

        return redirect()->route('payment.failed')
            ->with('error', 'Payment cancelled or failed');
    }

    /**
     * Payment failed page
     */
    public function failed()
    {
        return view('payment.failed');
    }
}
