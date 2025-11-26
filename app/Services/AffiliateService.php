<?php

namespace App\Services;

use App\Models\Affiliate;
use App\Models\Referral;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class AffiliateService
{
    /**
     * Create affiliate account for user
     */
    public function createAffiliate(int $userId)
    {
        $user = User::findOrFail($userId);

        if ($user->hasAffiliate()) {
            throw new \Exception('User already has an affiliate account');
        }

        $affiliate = Affiliate::create([
            'user_id' => $userId,
            'referral_code' => Affiliate::generateReferralCode(),
            'is_active' => true,
        ]);

        return $affiliate;
    }

    /**
     * Track referral click
     */
    public function trackClick(string $referralCode)
    {
        $affiliate = Affiliate::where('referral_code', $referralCode)->first();

        if ($affiliate) {
            $affiliate->increment('total_clicks');
        }
    }

    /**
     * Register referral when user signs up
     */
    public function registerReferral(int $newUserId, string $referralCode)
    {
        $affiliate = Affiliate::where('referral_code', $referralCode)
            ->where('is_active', true)
            ->first();

        if (!$affiliate) {
            return null;
        }

        $referral = Referral::create([
            'affiliate_id' => $affiliate->id,
            'referred_user_id' => $newUserId,
            'status' => 'pending',
        ]);

        $affiliate->increment('total_referrals');

        return $referral;
    }

    /**
     * Calculate commission amount
     */
    public function calculateCommission(float $orderTotal): float
    {
        $rate = config('app.affiliate_commission_rate', env('AFFILIATE_COMMISSION_RATE', 5));
        $type = config('app.affiliate_commission_type', env('AFFILIATE_COMMISSION_TYPE', 'percentage'));

        if ($type === 'percentage') {
            return ($orderTotal * $rate) / 100;
        }

        return $rate; // Fixed amount
    }

    /**
     * Process commission for completed order
     */
    public function processCommission(Order $order)
    {
        if (!$order->affiliate_id || $order->affiliate_commission <= 0) {
            return;
        }

        DB::beginTransaction();

        try {
            $affiliate = $order->affiliate;

            // Update affiliate earnings
            $affiliate->total_earnings += $order->affiliate_commission;
            $affiliate->pending_earnings += $order->affiliate_commission;
            $affiliate->save();

            // Update referral if it's the first purchase
            $referral = Referral::where('affiliate_id', $affiliate->id)
                ->where('referred_user_id', $order->user_id)
                ->first();

            if ($referral && !$referral->first_purchase_at) {
                $referral->first_purchase_at = now();
                $referral->commission_earned += $order->affiliate_commission;
                $referral->status = 'approved';
                $referral->save();
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get affiliate statistics
     */
    public function getAffiliateStats(int $affiliateId)
    {
        $affiliate = Affiliate::with(['referrals.referredUser', 'orders'])
            ->findOrFail($affiliateId);

        $totalOrders = $affiliate->orders()->where('status', 'completed')->count();
        $totalSales = $affiliate->orders()->where('status', 'completed')->sum('total');
        $conversionRate = $affiliate->total_clicks > 0 
            ? ($affiliate->total_referrals / $affiliate->total_clicks) * 100 
            : 0;

        return [
            'affiliate' => $affiliate,
            'total_orders' => $totalOrders,
            'total_sales' => $totalSales,
            'conversion_rate' => round($conversionRate, 2),
        ];
    }

    /**
     * Get affiliate dashboard data
     */
    public function getDashboardData(int $userId)
    {
        $affiliate = Affiliate::where('user_id', $userId)->first();

        if (!$affiliate) {
            throw new \Exception('Affiliate account not found');
        }

        $stats = $this->getAffiliateStats($affiliate->id);

        $recentReferrals = Referral::where('affiliate_id', $affiliate->id)
            ->with('referredUser')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recentOrders = Order::where('affiliate_id', $affiliate->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return [
            'stats' => $stats,
            'recent_referrals' => $recentReferrals,
            'recent_orders' => $recentOrders,
        ];
    }

    /**
     * Request withdrawal
     */
    public function requestWithdrawal(int $affiliateId, float $amount)
    {
        $affiliate = Affiliate::findOrFail($affiliateId);

        if ($amount > $affiliate->pending_earnings) {
            throw new \Exception('Insufficient balance');
        }

        // Here you can create a withdrawal request record
        // For now, we'll just update the affiliate record

        DB::beginTransaction();

        try {
            $affiliate->pending_earnings -= $amount;
            $affiliate->withdrawn_earnings += $amount;
            $affiliate->save();

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
