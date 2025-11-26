<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use App\Services\ReturnService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    protected $orderService;
    protected $returnService;

    public function __construct(OrderService $orderService, ReturnService $returnService)
    {
        $this->middleware(['auth', 'admin']);
        $this->orderService = $orderService;
        $this->returnService = $returnService;
    }

    /**
     * Display orders
     */
    public function index(Request $request)
    {
        $status = $request->status;
        $orders = $this->orderService->getAllOrders($status);

        return view('admin.orders.index', compact('orders', 'status'));
    }

    /**
     * Display order details
     */
    public function show(int $orderId)
    {
        $order = $this->orderService->getOrderDetails($orderId);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(Request $request, int $orderId)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled,refunded',
        ]);

        try {
            $this->orderService->updateOrderStatus($orderId, $request->status);

            return back()->with('success', 'Order status updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display returns
     */
    public function returns(Request $request)
    {
        $status = $request->status;
        $returns = $this->returnService->getAllReturns($status);

        return view('admin.returns.index', compact('returns', 'status'));
    }

    /**
     * Display return details
     */
    public function returnShow(int $returnId)
    {
        $return = $this->returnService->getReturnDetails($returnId);

        return view('admin.returns.show', compact('return'));
    }

    /**
     * Update return status
     */
    public function updateReturnStatus(Request $request, int $returnId)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
            'admin_notes' => 'nullable|string',
        ]);

        try {
            $this->returnService->updateReturnStatus(
                $returnId,
                $request->status,
                $request->admin_notes
            );

            return back()->with('success', 'Return status updated successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
