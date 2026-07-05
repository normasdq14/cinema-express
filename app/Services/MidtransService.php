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
            'callbacks' => [
                'finish' => base_url('customer/booking/receipt/' . $booking->booking_code)
            ]
        ];

        try {
            return \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            log_message('error', 'Midtrans Error: ' . $e->getMessage());
            return null;
        }
    }

    public function generateSnapTokenForFood($order)
    {
        if (!class_exists('\Midtrans\Snap')) {
            return null;
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->name ?? 'Customer',
                'email'      => $order->email ?? 'customer@example.com',
            ],
            'callbacks' => [
                'finish' => base_url('food/success/' . $order->order_number)
            ]
        ];

        // Midtrans Sandbox QRIS Simulator often throws 'QR inputted unparsable' if item_details are provided.
        // Since item_details are optional for QRIS/GoPay, we omit them to ensure the simulator works flawlessly.
        /*
        if (isset($order->item_details) && is_array($order->item_details)) {
            $params['item_details'] = $order->item_details;
        }
        */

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
