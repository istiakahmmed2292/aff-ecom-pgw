<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Get session ID for guest users
     */
    private function getSessionId(): string
    {
        if (!Session::has('cart_session_id')) {
            Session::put('cart_session_id', Session::getId());
        }
        return Session::get('cart_session_id');
    }

    /**
     * Add product to cart
     */
    public function addToCart(int $productId, int $quantity = 1)
    {
        $product = Product::findOrFail($productId);

        if ($product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock available');
        }

        $cartData = [
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $product->effective_price,
        ];

        if (Auth::check()) {
            $cartData['user_id'] = Auth::id();
            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->first();
        } else {
            $cartData['session_id'] = $this->getSessionId();
            $cart = Cart::where('session_id', $this->getSessionId())
                ->where('product_id', $productId)
                ->first();
        }

        if ($cart) {
            $cart->quantity += $quantity;
            $cart->save();
        } else {
            $cart = Cart::create($cartData);
        }

        return $cart;
    }

    /**
     * Update cart item quantity
     */
    public function updateQuantity(int $cartId, int $quantity)
    {
        $cart = Cart::findOrFail($cartId);

        if ($cart->product->stock_quantity < $quantity) {
            throw new \Exception('Insufficient stock available');
        }

        $cart->quantity = $quantity;
        $cart->save();

        return $cart;
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(int $cartId)
    {
        $cart = Cart::findOrFail($cartId);
        $cart->delete();

        return true;
    }

    /**
     * Get cart items
     */
    public function getCartItems()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())
                ->with('product')
                ->get();
        }

        return Cart::where('session_id', $this->getSessionId())
            ->with('product')
            ->get();
    }

    /**
     * Get cart total
     */
    public function getCartTotal()
    {
        $items = $this->getCartItems();
        return $items->sum('subtotal');
    }

    /**
     * Get cart count
     */
    public function getCartCount()
    {
        $items = $this->getCartItems();
        return $items->sum('quantity');
    }

    /**
     * Merge guest cart to user cart on login
     */
    public function mergeGuestCart(int $userId)
    {
        $sessionId = $this->getSessionId();
        $guestCartItems = Cart::where('session_id', $sessionId)->get();

        foreach ($guestCartItems as $guestItem) {
            $userCart = Cart::where('user_id', $userId)
                ->where('product_id', $guestItem->product_id)
                ->first();

            if ($userCart) {
                $userCart->quantity += $guestItem->quantity;
                $userCart->save();
                $guestItem->delete();
            } else {
                $guestItem->user_id = $userId;
                $guestItem->session_id = null;
                $guestItem->save();
            }
        }
    }

    /**
     * Clear cart
     */
    public function clearCart()
    {
        if (Auth::check()) {
            Cart::where('user_id', Auth::id())->delete();
        } else {
            Cart::where('session_id', $this->getSessionId())->delete();
        }
    }
}
