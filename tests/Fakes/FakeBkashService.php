<?php

namespace Tests\Fakes;

use App\Services\BkashService;

class FakeBkashService extends BkashService
{
    /**
     * Override to avoid real network call and return a success payload.
     */
    public function refundPayment(string $paymentId, float $amount, string $trxId)
    {
        return [
            'paymentID' => $paymentId,
            'trxID' => $trxId,
            'amount' => $amount,
            'statusCode' => '0000',
            'statusMessage' => 'Successful',
        ];
    }
}
