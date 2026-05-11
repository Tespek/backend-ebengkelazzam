<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransService
{
    public function __construct()
    {
        // Set your Merchant Server Key
        Config::$serverKey = config('midtrans.server_key');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        Config::$isProduction = config('midtrans.is_production', false);
        // Set sanitization on (default)
        Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        Config::$is3ds = true;
    }

    /**
     * Create Midtrans Snap Token
     */
    public function createSnapToken($orderId, $grossAmount, $customerDetails, $itemDetails = [])
    {
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => $customerDetails,
            'item_details' => $itemDetails,
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return $snapToken;
        } catch (\Exception $e) {
            throw new \Exception('Failed to generate Snap Token: ' . $e->getMessage());
        }
    }

    /**
     * Handle Notification / Webhook
     */
    public function parseNotification()
    {
        try {
            return new Notification();
        } catch (\Exception $e) {
            throw new \Exception('Failed to process Midtrans notification: ' . $e->getMessage());
        }
    }
}
