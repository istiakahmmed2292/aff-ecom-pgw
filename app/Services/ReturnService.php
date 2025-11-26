<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductReturn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturnService
{
    protected BkashService $bkashService;

    public function __construct(BkashService $bkashService)
    {
        $this->bkashService = $bkashService;
    }

    /**
     * Create return request
     */
    public function createReturnRequest(int $orderItemId, array $data)
    {
        $orderItem = OrderItem::with('order')->findOrFail($orderItemId);

        // Check if order is eligible for return
        if ($orderItem->order->status !== 'completed') {
            throw new \Exception('Order must be completed to request return');
        }

        // Check if already returned
        $existingReturn = ProductReturn::where('order_item_id', $orderItemId)->first();
        if ($existingReturn) {
            throw new \Exception('Return request already exists for this item');
        }

        $quantity = $data['quantity'] ?? $orderItem->quantity;

        if ($quantity > $orderItem->quantity) {
            throw new \Exception('Return quantity exceeds order quantity');
        }

        $refundAmount = $orderItem->price * $quantity;

        return ProductReturn::create([
            'order_id' => $orderItem->order_id,
            'order_item_id' => $orderItemId,
            'user_id' => Auth::id(),
            'reason' => $data['reason'],
            'quantity' => $quantity,
            'refund_amount' => $refundAmount,
            'status' => 'pending',
        ]);
    }

    /**
     * Update return status (admin)
     */
    public function updateReturnStatus(int $returnId, string $status, ?string $adminNotes = null)
    {
        DB::beginTransaction();

        try {
            $return = ProductReturn::with(['order.user', 'order.payment', 'orderItem.product'])->findOrFail($returnId);

            $return->admin_notes = $adminNotes;

            if ($status === 'approved') {
                // Approve and restock
                $return->status = 'approved';
                $return->approved_at = now();

                if ($return->orderItem && $return->orderItem->product) {
                    $return->orderItem->product->increment('stock_quantity', $return->quantity);
                }

                // If order was paid via bkash, attempt immediate refund, then mark completed
                $payment = $return->order->payment;
                if ($payment && $payment->status === 'success' && $payment->payment_method === 'bkash' && $payment->bkash_payment_id && $payment->bkash_transaction_id) {
                    try {
                        $refundResp = $this->bkashService->refundPayment(
                            $payment->bkash_payment_id,
                            (float) $return->refund_amount,
                            $payment->bkash_transaction_id
                        );

                        Payment::create([
                            'order_id' => $payment->order_id,
                            'transaction_id' => 'REFUND-' . strtoupper(substr(uniqid('', true), -10)),
                            'payment_method' => 'bkash',
                            'amount' => $return->refund_amount,
                            'status' => 'refunded',
                            'payment_details' => json_encode(['return_id' => $return->id, 'gateway' => 'bkash', 'response' => $refundResp]),
                            'bkash_payment_id' => $payment->bkash_payment_id,
                            'bkash_transaction_id' => $payment->bkash_transaction_id,
                            'paid_at' => now(),
                        ]);
                    } catch (\Throwable $e) {
                        \Log::error('Bkash refund failed for return '.$return->id.': '.$e->getMessage());
                        // Still record a local refund entry to keep audit trail
                        Payment::create([
                            'order_id' => $payment->order_id,
                            'transaction_id' => 'REFUND-' . strtoupper(substr(uniqid('', true), -10)),
                            'payment_method' => 'bkash',
                            'amount' => $return->refund_amount,
                            'status' => 'refunded',
                            'payment_details' => json_encode(['return_id' => $return->id, 'gateway' => 'bkash', 'error' => $e->getMessage()]),
                            'bkash_payment_id' => $payment->bkash_payment_id,
                            'bkash_transaction_id' => $payment->bkash_transaction_id,
                            'paid_at' => now(),
                        ]);
                    }

                    // Mark completed after refund attempt
                    $return->status = 'completed';
                    $return->completed_at = now();

                    // If fully refunded, update order statuses
                    $order = $return->order;
                    $refundedTotal = Payment::where('order_id', $order->id)->where('status', 'refunded')->sum('amount');
                    if ((float) $refundedTotal >= (float) $order->total) {
                        $order->payment_status = 'refunded';
                        $order->status = 'refunded';
                        $order->save();
                    }
                }
            } elseif ($status === 'completed') {
                // Manual completion path (e.g., COD/manual refund)
                $return->status = 'completed';
                $return->completed_at = now();

                $order = $return->order;

                // Create refund payment entry if not yet created for this return
                $existing = Payment::where('order_id', $order->id)
                    ->where('status', 'refunded')
                    ->where('amount', $return->refund_amount)
                    ->where(function ($q) use ($return) {
                        $q->where('payment_details', 'like', '%"return_id":'.$return->id.'%');
                    })
                    ->exists();

                if (!$existing) {
                    Payment::create([
                        'order_id' => $order->id,
                        'transaction_id' => 'REFUND-' . strtoupper(substr(uniqid('', true), -10)),
                        'payment_method' => $order->payment_method ?? 'cod',
                        'amount' => $return->refund_amount,
                        'status' => 'refunded',
                        'payment_details' => json_encode(['return_id' => $return->id, 'gateway' => 'manual']),
                        'paid_at' => now(),
                    ]);
                }

                $refundedTotal = Payment::where('order_id', $order->id)->where('status', 'refunded')->sum('amount');
                if ((float) $refundedTotal >= (float) $order->total) {
                    $order->payment_status = 'refunded';
                    $order->status = 'refunded';
                    $order->save();
                }
            } else {
                // pending or rejected
                $return->status = $status;
            }

            $return->save();

            DB::commit();
            return $return;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get user returns
     */
    public function getUserReturns(int $userId)
    {
        return ProductReturn::whereHas('order', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->with(['order', 'orderItem.product'])
        ->orderBy('created_at', 'desc')
        ->get();
    }

    /**
     * Get paginated user returns
     */
    public function getUserReturnsPaginated(int $userId, int $perPage = 10)
    {
        return ProductReturn::whereHas('order', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
        ->with(['order', 'orderItem.product'])
        ->orderBy('created_at', 'desc')
        ->paginate($perPage);
    }

    /**
     * Get all returns (admin)
     */
    public function getAllReturns($status = null)
    {
        $query = ProductReturn::with(['order.user', 'orderItem.product']);

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->paginate(20);
    }

    /**
     * Get return details
     */
    public function getReturnDetails(int $returnId)
    {
        return ProductReturn::with(['order.user', 'orderItem.product'])
            ->findOrFail($returnId);
    }
}

