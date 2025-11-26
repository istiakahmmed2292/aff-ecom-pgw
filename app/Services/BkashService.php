<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BkashService
{
    private $baseUrl;
    private $appKey;
    private $appSecret;
    private $username;
    private $password;
    private $token;

    public function __construct()
    {
        $this->baseUrl = config('services.bkash.base_url', env('BKASH_BASE_URL'));
        $this->appKey = config('services.bkash.app_key', env('BKASH_APP_KEY'));
        $this->appSecret = config('services.bkash.app_secret', env('BKASH_APP_SECRET'));
        $this->username = config('services.bkash.username', env('BKASH_USERNAME'));
        $this->password = config('services.bkash.password', env('BKASH_PASSWORD'));
    }

    /**
     * Get Bkash token
     */
    public function getToken()
    {
        try {
            $url = config('services.bkash.grant_token_url', env('BKASH_GRANT_TOKEN_URL'));

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'username' => $this->username,
                'password' => $this->password,
            ])->post($url, [
                'app_key' => $this->appKey,
                'app_secret' => $this->appSecret,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $this->token = $data['id_token'];
                return $this->token;
            }

            Log::error('Bkash Token Error: ' . $response->body());
            throw new \Exception('Failed to get Bkash token');
        } catch (\Exception $e) {
            Log::error('Bkash Token Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create Bkash payment
     */
    public function createPayment(Order $order)
    {
        try {
            if (!$this->token) {
                $this->getToken();
            }

            $url = config('services.bkash.create_payment_url', env('BKASH_CREATE_PAYMENT_URL'));

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $this->token,
                'X-APP-Key' => $this->appKey,
            ])->post($url, [
                'mode' => '0011',
                'payerReference' => ' ',
                'callbackURL' => route('bkash.callback'),
                'amount' => number_format($order->total, 2, '.', ''),
                'currency' => 'BDT',
                'intent' => 'sale',
                'merchantInvoiceNumber' => $order->order_number,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                // Create payment record
                Payment::create([
                    'order_id' => $order->id,
                    'transaction_id' => 'BKASH-' . time() . '-' . $order->id,
                    'payment_method' => 'bkash',
                    'amount' => $order->total,
                    'status' => 'pending',
                    'payment_details' => json_encode($data),
                    'bkash_payment_id' => $data['paymentID'] ?? null,
                ]);

                return $data;
            }

            Log::error('Bkash Create Payment Error: ' . $response->body());
            throw new \Exception('Failed to create Bkash payment');
        } catch (\Exception $e) {
            Log::error('Bkash Create Payment Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Execute Bkash payment
     */
    public function executePayment(string $paymentId)
    {
        try {
            if (!$this->token) {
                $this->getToken();
            }

            $url = config('services.bkash.execute_payment_url', env('BKASH_EXECUTE_PAYMENT_URL'));

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $this->token,
                'X-APP-Key' => $this->appKey,
            ])->post($url, [
                'paymentID' => $paymentId,
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['transactionStatus']) && $data['transactionStatus'] === 'Completed') {
                    // Update payment record
                    $payment = Payment::where('bkash_payment_id', $paymentId)->first();

                    if ($payment) {
                        $payment->status = 'success';
                        $payment->bkash_transaction_id = $data['trxID'] ?? null;
                        $payment->payment_details = json_encode($data);
                        $payment->paid_at = now();
                        $payment->save();

                        // Update order payment status
                        $order = $payment->order;
                        $order->payment_status = 'paid';
                        $order->payment_method = 'bkash';
                        $order->save();

                        return [
                            'success' => true,
                            'data' => $data,
                            'order' => $order,
                        ];
                    }
                }

                return [
                    'success' => false,
                    'message' => 'Payment not completed',
                    'data' => $data,
                ];
            }

            Log::error('Bkash Execute Payment Error: ' . $response->body());
            throw new \Exception('Failed to execute Bkash payment');
        } catch (\Exception $e) {
            Log::error('Bkash Execute Payment Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Query payment status
     */
    public function queryPayment(string $paymentId)
    {
        try {
            if (!$this->token) {
                $this->getToken();
            }

            $url = config('services.bkash.query_payment_url', env('BKASH_QUERY_PAYMENT_URL'));

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $this->token,
                'X-APP-Key' => $this->appKey,
            ])->post($url, [
                'paymentID' => $paymentId,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bkash Query Payment Error: ' . $response->body());
            throw new \Exception('Failed to query Bkash payment');
        } catch (\Exception $e) {
            Log::error('Bkash Query Payment Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Refund payment
     */
    public function refundPayment(string $paymentId, float $amount, string $trxId)
    {
        try {
            if (!$this->token) {
                $this->getToken();
            }

            $url = $this->baseUrl . '/tokenized/checkout/payment/refund';

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => $this->token,
                'X-APP-Key' => $this->appKey,
            ])->post($url, [
                'paymentID' => $paymentId,
                'amount' => number_format($amount, 2, '.', ''),
                'trxID' => $trxId,
                'sku' => 'product',
                'reason' => 'Product return/refund',
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Bkash Refund Payment Error: ' . $response->body());
            throw new \Exception('Failed to refund Bkash payment');
        } catch (\Exception $e) {
            Log::error('Bkash Refund Payment Exception: ' . $e->getMessage());
            throw $e;
        }
    }
}
