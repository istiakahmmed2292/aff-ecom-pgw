<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use App\Services\ReturnService;
use App\Services\AffiliateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    protected $orderService;
    protected $returnService;
    protected $affiliateService;

    public function __construct(
        OrderService $orderService,
        ReturnService $returnService,
        AffiliateService $affiliateService
    ) {
        $this->middleware('auth');
        $this->orderService = $orderService;
        $this->returnService = $returnService;
        $this->affiliateService = $affiliateService;
    }

    /**
     * User dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all user orders
        $allOrders = \App\Models\Order::where('user_id', $user->id)->get();
        
        // Get recent orders
        $recentOrders = \App\Models\Order::where('user_id', $user->id)
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();
        
        // Get user returns
        $returns = \App\Models\ProductReturn::where('user_id', $user->id)->get();

        $stats = [
            'total_orders' => $allOrders->count(),
            'total_spent' => $allOrders->where('status', '!=', 'cancelled')->sum('total'),
            'pending_orders' => $allOrders->where('status', 'pending')->count(),
            'total_returns' => $returns->count(),
        ];

        return view('user.dashboard', compact('recentOrders', 'stats'));
    }

    /**
     * User orders
     */
    public function orders(Request $request)
    {
        $query = \App\Models\Order::where('user_id', Auth::id())
            ->with('items.product');
        
        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $orders = $query->latest()->paginate(10);

        return view('user.orders', compact('orders'));
    }

    /**
     * Order details
     */
    public function orderShow(int $orderId)
    {
        $order = $this->orderService->getOrderDetails($orderId);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.order-details', compact('order'));
    }

    /**
     * Cancel order
     */
    public function orderCancel(int $orderId)
    {
        try {
            $order = $this->orderService->getOrderDetails($orderId);

            if ($order->user_id !== Auth::id()) {
                abort(403);
            }

            $this->orderService->cancelOrder($orderId);

            return back()->with('success', 'Order cancelled successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * User returns
     */
    public function returns()
    {
        $returns = $this->returnService->getUserReturnsPaginated(Auth::id(), 10);

        // Potential future enhancement: pass eligible items for creating returns
        return view('user.returns', compact('returns'));
    }

    /**
     * Create return request
     */
    public function createReturn(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'reason' => 'required|string',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            $return = $this->returnService->createReturnRequest(
                $request->order_item_id,
                $request->all()
            );

            return back()->with('success', 'Return request submitted successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * User profile
     */
    public function profile()
    {
        return view('user.profile');
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'zip' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();
        $user->update($request->all());

        return back()->with('success', 'Profile updated successfully');
    }
}
