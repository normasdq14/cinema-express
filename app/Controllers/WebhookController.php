<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BookingModel;
use App\Models\BookingSeatModel;
use Config\Midtrans as MidtransConfig;

class WebhookController extends ResourceController
{
    public function midtrans()
    {
        $payload = $this->request->getJSON();

        if (!$payload) {
            return $this->fail('Invalid payload', 400);
        }

        $config = new MidtransConfig();
        $serverKey = $config->serverKey;

        // Verify Signature Key
        $orderId = $payload->order_id ?? '';
        $statusCode = $payload->status_code ?? '';
        $grossAmount = $payload->gross_amount ?? '';
        $signatureKey = $payload->signature_key ?? '';

        $expectedSignature = hash("sha512", $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== $expectedSignature) {
            log_message('error', 'Midtrans Webhook: Invalid Signature for Order ID ' . $orderId);
            return $this->failUnauthorized('Invalid signature');
        }

        $transactionStatus = $payload->transaction_status ?? '';
        $fraudStatus = $payload->fraud_status ?? '';

        $bookingModel = new BookingModel();
        $booking = $bookingModel->where('booking_code', $orderId)->first();

        if (!$booking) {
            log_message('error', 'Midtrans Webhook: Booking not found ' . $orderId);
            return $this->failNotFound('Booking not found');
        }

        $newPaymentStatus = 'pending';
        $newBookingStatus = $booking->status;

        // Determine Payment Status
        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $newPaymentStatus = 'paid';
            }
        } else if ($transactionStatus == 'settlement') {
            $newPaymentStatus = 'paid';
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $newPaymentStatus = 'failed';
            if ($transactionStatus == 'expire') $newPaymentStatus = 'expired';
            $newBookingStatus = 'cancelled';
            
            // Note: If cancelled, seats become available automatically because BookingSeatRepository filters out failed/expired bookings
        } else if ($transactionStatus == 'pending') {
            $newPaymentStatus = 'pending';
        }

        // Update Booking
        $bookingModel->update($booking->id, [
            'status'         => $newBookingStatus,
            'updated_at'     => date('Y-m-d H:i:s')
        ]);

        log_message('info', "Midtrans Webhook: Order $orderId updated to Payment: $newPaymentStatus");

        return $this->respond(['status' => 'success', 'message' => 'Webhook processed'], 200);
    }
}
