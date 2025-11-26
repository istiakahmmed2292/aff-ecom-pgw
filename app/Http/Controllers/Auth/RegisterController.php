<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AffiliateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    protected $affiliateService;

    public function __construct(AffiliateService $affiliateService)
    {
        $this->affiliateService = $affiliateService;
    }

    /**
     * Show registration form
     */
    public function show()
    {
        return view('auth.register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'user',
        ];

        // Check for referral code
        $referralCode = $request->ref ?? session('referral_code');
        
        if ($referralCode) {
            $userData['referred_by'] = $referralCode;
        }

        $user = User::create($userData);

        // Register referral if exists
        if ($referralCode) {
            try {
                $this->affiliateService->registerReferral($user->id, $referralCode);
            } catch (\Exception $e) {
                // Log error but don't fail registration
                \Log::error('Referral registration failed: ' . $e->getMessage());
            }
        }

        Auth::login($user);

        return redirect('/')->with('success', 'Registration successful!');
    }
}
