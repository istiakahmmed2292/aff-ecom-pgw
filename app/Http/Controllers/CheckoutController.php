<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    protected $orderService;
    protected $cartService;

    public function __construct(OrderService $orderService, CartService $cartService)
    {
        $this->orderService = $orderService;
        $this->cartService = $cartService;
    }

    /**
     * Show checkout page
     */
    public function index()
    {
        $cartItems = $this->cartService->getCartItems();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $subtotal = $cartItems->sum('subtotal');
        $shippingCost = $subtotal >= 500 ? 0 : 50;
        $total = $subtotal + $shippingCost;

        return view('checkout.index', compact('cartItems', 'subtotal', 'total'));
    }

    /**
     * Process checkout
     */
    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'payment_method' => 'required|in:bkash,cod',
        ]);

        try {
            $shippingData = [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'state' => $request->state,
                'zip' => $request->zip,
                'country' => $request->country ?? 'Bangladesh',
                'notes' => $request->notes,
            ];

            $referralCode = session('referral_code');
            $order = $this->orderService->createOrder($shippingData, $referralCode);

            // Redirect based on payment method
            if ($request->payment_method === 'bkash') {
                // Don't clear cart yet - will be cleared after successful payment
                return redirect()->route('payment.bkash', ['order' => $order->id]);
            } else {
                // Cash on Delivery - clear cart immediately
                $this->cartService->clearCart();
                return redirect()->route('order.success', ['order' => $order->id]);
            }
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Order success page
     */
    public function success(int $orderId)
    {
        $order = $this->orderService->getOrderDetails($orderId);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }
}
