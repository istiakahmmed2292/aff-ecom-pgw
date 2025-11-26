<?php

namespace App\Http\Controllers;

use App\Services\AffiliateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AffiliateController extends Controller
{
    protected $affiliateService;

    public function __construct(AffiliateService $affiliateService)
    {
        $this->middleware('auth');
        $this->affiliateService = $affiliateService;
    }

    /**
     * Affiliate dashboard
     */
    public function dashboard()
    {
        try {
            $data = $this->affiliateService->getDashboardData(Auth::id());

            return view('affiliate.dashboard', $data);
        } catch (\Exception $e) {
            // User doesn't have affiliate account
            return view('affiliate.create');
        }
    }

    /**
     * Create affiliate account
     */
    public function create()
    {
        try {
            $affiliate = $this->affiliateService->createAffiliate(Auth::id());

            return redirect()->route('affiliate.dashboard')
                ->with('success', 'Affiliate account created successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Track referral click
     */
    public function track(string $referralCode)
    {
        $this->affiliateService->trackClick($referralCode);

        // Store in session for later use during registration/order
        session(['referral_code' => $referralCode]);

        return redirect('/');
    }

    /**
     * Withdrawal request
     */
    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        try {
            $affiliate = Auth::user()->affiliate;

            if (!$affiliate) {
                throw new \Exception('Affiliate account not found');
            }

            $this->affiliateService->requestWithdrawal($affiliate->id, $request->amount);

            return back()->with('success', 'Withdrawal request submitted successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
