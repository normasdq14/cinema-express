<?php

namespace App\Services;

use Config\Midtrans as MidtransConfig;

class MidtransService extends BaseService
{
    protected MidtransConfig $config;

    public function __construct()
    {
        parent::__construct();
        $this->config = config('Midtrans');
        
        // Ensure Midtrans library is configured
        if (class_exists('\Midtrans\Config')) {
            \Midtrans\Config::$serverKey = $this->config->serverKey;
            \Midtrans\Config::$isProduction = $this->config->isProduction;
            \Midtrans\Config::$isSanitized = $this->config->isSanitized;
            \Midtrans\Config::$is3ds = $this->config->is3ds;
        }
    }

    public function generateSnapToken($booking)
    {
        if (!class_exists('\Midtrans\Snap')) {
            return null; // fallback if package is not ready
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $booking->booking_code,
                'gross_amount' => (int) $booking->final_amount,
            ],
            'customer_details' => [
                'first_name' => $booking->user_name ?? 'Customer',
                'email'      => $booking->user_email ?? 'customer@example.com',
            ],
            // Optional: Item details
        ];

        try {
            return \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            log_message('error', 'Midtrans Error: ' . $e->getMessage());
            return null;
        }
    }
    
    public function getClientKey()
    {
        return $this->config->clientKey;
    }
    
    public function getEnvironmentStatus()
    {
        return $this->config->isProduction;
    }
}
