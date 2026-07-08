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

        if ($signatureKey !== $expectedSignature && env('MIDTRANS_SKIP_SIGNATURE_VERIFICATION') !== 'true') {
            \App\Services\AuditLogService::log(
                'midtrans_webhook_error',
                'payment',
                'Midtrans Webhook: Invalid Signature for Order ID ' . $orderId,
                null, null, 'critical',
                $orderId,
                $orderId
            );
            return $this->failUnauthorized('Invalid signature');
        }

        $transactionStatus = $payload->transaction_status ?? '';
        $fraudStatus = $payload->fraud_status ?? '';

        $paymentType = $payload->payment_type ?? '';
        $transactionId = $payload->transaction_id ?? '';

        $newPaymentStatus = 'pending';

        // Determine Payment Status
        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $newPaymentStatus = 'paid';
            }
        } else if ($transactionStatus == 'settlement' || $transactionStatus == 'paid') {
            $newPaymentStatus = 'paid';
        } else if ($transactionStatus == 'cancel' || $transactionStatus == 'deny' || $transactionStatus == 'expire') {
            $newPaymentStatus = 'failed';
            if ($transactionStatus == 'expire') $newPaymentStatus = 'expired';
        } else if ($transactionStatus == 'pending') {
            $newPaymentStatus = 'pending';
        }

        if (strpos($orderId, 'FB-') === 0) {
            // Strip suffix if exists for retry
            $dbOrderNumber = $orderId;
            $parts = explode('-', $orderId);
            if (count($parts) > 3) {
                // e.g. FBO - 20260625 - A1B2 - 1718999999
                $dbOrderNumber = $parts[0] . '-' . $parts[1] . '-' . $parts[2];
            }

            // It's a Food Order
            $foodOrderModel = new \App\Models\FoodOrderModel();
            $order = $foodOrderModel->where('order_number', $dbOrderNumber)->first();

            if (!$order) {
                \App\Services\AuditLogService::log(
                    'midtrans_webhook_error',
                    'payment',
                    'Midtrans Webhook: Food Order not found ' . $dbOrderNumber,
                    null, null, 'error',
                    $dbOrderNumber,
                    $dbOrderNumber
                );
                return $this->failNotFound('Order not found');
            }

            $newOrderStatus = $order->status;
            
            // Separate logic: webhook only dictates payment status, and order status transitions safely
            if ($newPaymentStatus === 'paid' && $order->status === 'pending') {
                $newOrderStatus = 'paid';
            } elseif (in_array($newPaymentStatus, ['failed', 'expired'])) {
                $newOrderStatus = 'cancelled';
                
                // Idempotency check: only return stock if not already cancelled
                if ($order->status !== 'cancelled') {
                    // Return stock
                    $foodOrderItemModel = new \App\Models\FoodOrderItemModel();
                    $items = $foodOrderItemModel->where('food_order_id', $order->id)->findAll();
                    $foodRepo = new \App\Repositories\FoodItemRepository();
                    
                    $db = \Config\Database::connect();
                    $db->transStart();
                    foreach($items as $item) {
                        $foodRepo->addStock($item->food_item_id, $order->cinema_id, $item->quantity);
                    }
                    $db->transComplete();
                }
            }

            $foodOrderModel->update($order->id, [
                'status' => $newOrderStatus,
                'payment_status' => $newPaymentStatus,
                'payment_type' => $paymentType,
                'midtrans_transaction_id' => $transactionId
            ]);

            \App\Services\AuditLogService::log(
                'food_payment_update',
                'payment',
                "Midtrans Webhook: Food Order $dbOrderNumber updated to Payment: $newPaymentStatus",
                ['old_status' => $order->status, 'old_payment' => $order->payment_status],
                ['new_status' => $newOrderStatus, 'new_payment' => $newPaymentStatus, 'transaction_id' => $transactionId],
                'info',
                $dbOrderNumber,
                $order->transaction_uuid ?? $dbOrderNumber
            );
        } else {
            // It's a Ticket Booking
            $bookingModel = new BookingModel();
            $booking = $bookingModel->where('booking_code', $orderId)->first();

            if (!$booking) {
                \App\Services\AuditLogService::log(
                    'midtrans_webhook_error',
                    'payment',
                    'Midtrans Webhook: Booking not found ' . $orderId,
                    null, null, 'error',
                    $orderId,
                    $orderId
                );
                return $this->failNotFound('Booking not found');
            }

            $newBookingStatus = $booking->status;
            if ($newPaymentStatus === 'paid' && $booking->status === 'pending') {
                $newBookingStatus = 'paid';
                
                \CodeIgniter\Events\Events::trigger('App\Events\BookingPaidEvent', new \App\Events\BookingPaidEvent(
                    $booking->id,
                    $booking->booking_code,
                    $booking->transaction_uuid ?? $orderId,
                    $booking->user_id,
                    (float) ($booking->final_amount ?? $booking->total_amount),
                    $paymentType
                ));
            } elseif (in_array($newPaymentStatus, ['failed', 'expired'])) {
                $newBookingStatus = 'cancelled';
            }

            // Note: If ticket payment status was needed, we'd need to add payment_status column to bookings. 
            // Currently it relies on booking status mostly.
            $bookingModel->update($booking->id, [
                'status'         => $newBookingStatus,
                'updated_at'     => date('Y-m-d H:i:s')
            ]);
            
            // Sync Food Orders tied to this booking
            if ($newBookingStatus !== $booking->status) {
                $foodOrderModel = new \App\Models\FoodOrderModel();
                $relatedFoodOrders = $foodOrderModel->where('booking_code', $booking->booking_code)->findAll();
                foreach ($relatedFoodOrders as $fOrder) {
                    $newFOrderStatus = $fOrder->status;
                    if ($newBookingStatus === 'paid') {
                        $newFOrderStatus = 'confirmed';
                    } elseif ($newBookingStatus === 'cancelled') {
                        $newFOrderStatus = 'cancelled';
                        
                        // Idempotency check: only return stock if not already cancelled
                        if ($fOrder->status !== 'cancelled') {
                            $foodOrderItemModel = new \App\Models\FoodOrderItemModel();
                            $items = $foodOrderItemModel->where('food_order_id', $fOrder->id)->findAll();
                            $foodRepo = new \App\Repositories\FoodItemRepository();
                            $db = \Config\Database::connect();
                            $db->transStart();
                            foreach($items as $item) {
                                $foodRepo->addStock($item->food_item_id, $fOrder->cinema_id, $item->quantity);
                            }
                            $db->transComplete();
                        }
                    }
                    
                    if ($newFOrderStatus !== $fOrder->status) {
                        $foodOrderModel->update($fOrder->id, [
                            'status' => $newFOrderStatus,
                            'payment_status' => $newBookingStatus === 'paid' ? 'paid' : ($newBookingStatus === 'cancelled' ? 'failed' : $fOrder->payment_status),
                            'payment_type' => $paymentType,
                            'midtrans_transaction_id' => $transactionId
                        ]);
                    }
                }
            }

            \App\Services\AuditLogService::log(
                'ticket_payment_update',
                'payment',
                "Midtrans Webhook: Ticket Booking $orderId updated to Payment: $newPaymentStatus",
                ['old_status' => $booking->status],
                ['new_status' => $newBookingStatus],
                'info',
                $orderId,
                $booking->transaction_uuid ?? $orderId
            );
        }

        return $this->respond(['status' => 'success', 'message' => 'Webhook processed'], 200);
    }
}
