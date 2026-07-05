<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\FoodOrderModel;
use App\Models\FoodOrderItemModel;
use App\Services\MidtransService;

class FoodOrderController extends BaseController
{
    protected $foodOrderModel;
    protected $foodOrderItemModel;

    public function __construct()
    {
        $this->foodOrderModel = new FoodOrderModel();
        $this->foodOrderItemModel = new FoodOrderItemModel();
    }

    public function index()
    {
        $userId = session()->get('userId');
        
        $orders = $this->foodOrderModel->where('user_id', $userId)
                                       ->orderBy('created_at', 'DESC')
                                       ->findAll();

        $data = [
            'title' => 'My Food Orders',
            'orders' => $orders
        ];

        return view('customer/food/history', $data);
    }

    public function show($orderNumber)
    {
        $userId = session()->get('userId');
        $order = $this->foodOrderModel->where('order_number', $orderNumber)->first();

        if (!$order || $order->user_id != $userId) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->foodOrderItemModel->select('food_order_items.*, food_items.name as item_name, food_items.image as item_image');
        $this->foodOrderItemModel->join('food_items', 'food_items.id = food_order_items.food_item_id');
        $items = $this->foodOrderItemModel->where('food_order_id', $order->id)->findAll();

        $data = [
            'title' => 'Order Details - ' . $order->order_number,
            'order' => $order,
            'items' => $items
        ];

        return view('customer/food/show', $data);
    }

    public function payment($orderNumber)
    {
        $userId = session()->get('userId');
        
        // Fetch order and user details
        $this->foodOrderModel->select('food_orders.*, users.name, users.email');
        $this->foodOrderModel->join('users', 'users.id = food_orders.user_id');
        $order = $this->foodOrderModel->where('order_number', $orderNumber)->first();

        if (!$order || $order->user_id != $userId) {
            return redirect()->to(base_url('food-orders'))->with('error', 'Order not found.');
        }

        $midtransService = new MidtransService();
        $snapToken = null;

        if (in_array($order->payment_status, ['pending', 'failed', 'expired'])) {
            if ($order->payment_status === 'pending' && $order->snap_token) {
                $snapToken = $order->snap_token;
            } else {
                // Create unique order ID for Midtrans to bypass 'already exists' error on retry
                $orderForMidtrans = clone $order;
                $orderForMidtrans->order_number .= '-' . time();

                // Build item_details for Midtrans (Required for GoPay/QRIS)
                $this->foodOrderItemModel->select('food_order_items.*, food_items.name as item_name');
                $this->foodOrderItemModel->join('food_items', 'food_items.id = food_order_items.food_item_id');
                $items = $this->foodOrderItemModel->where('food_order_id', $order->id)->findAll();

                $itemDetails = [];
                foreach ($items as $item) {
                    $itemDetails[] = [
                        'id'       => (string)$item->food_item_id,
                        'price'    => (int)$item->price,
                        'quantity' => (int)$item->quantity,
                        'name'     => substr($item->item_name, 0, 50)
                    ];
                }

                if ($order->delivery_fee > 0) {
                    $itemDetails[] = [
                        'id'       => 'FEE-DELIVERY',
                        'price'    => (int)$order->delivery_fee,
                        'quantity' => 1,
                        'name'     => 'Delivery to Seat Fee'
                    ];
                }

                $orderForMidtrans->item_details = $itemDetails;
                $orderForMidtrans->total_amount = ($order->grand_total ?? null) ?: ($order->total_amount + $order->delivery_fee);

                $snapToken = $midtransService->generateSnapTokenForFood($orderForMidtrans);
                if ($snapToken) {
                    $this->foodOrderModel->update($order->id, [
                        'snap_token' => $snapToken,
                        'payment_status' => 'pending' // Reset back to pending for retry
                    ]);
                    $order->payment_status = 'pending';
                }
            }
        }

        $data = [
            'title' => 'Payment - ' . $order->order_number,
            'order' => $order,
            'snapToken' => $snapToken,
            'clientKey' => $midtransService->getClientKey(),
            'isProduction' => $midtransService->getEnvironmentStatus()
        ];

        return view('customer/food/payment', $data);
    }

    public function confirmPayment()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }

        $orderNumber = $this->request->getPost('order_number');
        if (!$orderNumber) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Missing order_number']);
        }

        $order = $this->foodOrderModel->where('order_number', $orderNumber)->first();
        if (!$order || $order->user_id != session()->get('userId')) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Order not found or unauthorized']);
        }

        if ($order->payment_status === 'pending') {
            try {
                $midtransService = new \App\Services\MidtransService(); // Initializes config
                $statusResp = \Midtrans\Transaction::status($orderNumber);
                $transactionStatus = $statusResp->transaction_status ?? 'pending';
                $transactionId = $statusResp->transaction_id ?? '';
                $fraudStatus = $statusResp->fraud_status ?? '';
                
                $newStatus = 'pending';
                if ($transactionStatus == 'capture') {
                    if ($fraudStatus == 'accept') {
                        $newStatus = 'paid';
                    }
                } else if ($transactionStatus == 'settlement' || $transactionStatus == 'paid') {
                    $newStatus = 'paid';
                } else if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                    $newStatus = 'failed';
                }

                if ($newStatus !== 'pending') {
                    $this->foodOrderModel->update($order->id, [
                        'payment_status' => $newStatus,
                        'midtrans_transaction_id' => $transactionId
                    ]);

                    if ($newStatus === 'paid' && $order->status === 'pending') {
                        $this->foodOrderModel->update($order->id, ['status' => 'preparing']);
                    }

                    \App\Services\AuditLogService::log(
                        'food_payment_confirmed',
                        'payment',
                        "Payment confirmed for F&B order $orderNumber via client callback (status: $newStatus)",
                        ['old_status' => $order->payment_status],
                        ['new_status' => $newStatus, 'transaction_id' => $transactionId],
                        'info',
                        $orderNumber,
                        $order->transaction_uuid ?? $orderNumber
                    );
                }
            } catch (\Exception $e) {
                // Ignore if not found on Midtrans yet
            }
        }

        return $this->response->setJSON(['status' => 'success']);
    }

    public function mockPayment()
    {
        if (ENVIRONMENT !== 'development') {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Not available in production']);
        }
        
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }

        $orderNumber = $this->request->getPost('order_number');
        if (!$orderNumber) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Missing order_number']);
        }

        $userId = session()->get('userId');
        $order = $this->foodOrderModel->where('order_number', $orderNumber)->first();

        if (!$order || $order->user_id != $userId) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Order not found or unauthorized']);
        }

        if (in_array($order->payment_status, ['pending', 'failed'])) {
            $this->foodOrderModel->update($order->id, [
                'payment_status' => 'paid',
                'status'         => 'preparing' // Usually F&B goes to preparing after paid
            ]);
            
            \App\Services\AuditLogService::log(
                'customer_food_payment_mock',
                'food',
                'Customer mock paid food order ' . $order->order_number,
                null, null, 'info',
                $order->order_number
            );
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Mock payment successful']);
    }

    public function success($orderNumber)
    {
        $userId = session()->get('userId');
        $order = $this->foodOrderModel->where('order_number', $orderNumber)->first();

        if (!$order || $order->user_id != $userId) {
            return redirect()->to(base_url('food-orders'))->with('error', 'Order not found.');
        }

        // Manually sync with Midtrans if still pending, to handle native redirect race conditions
        if ($order->payment_status === 'pending') {
            try {
                $midtransService = new \App\Services\MidtransService();
                $statusResp = \Midtrans\Transaction::status($orderNumber);
                $transactionStatus = $statusResp->transaction_status ?? 'pending';
                $transactionId = $statusResp->transaction_id ?? '';
                $fraudStatus = $statusResp->fraud_status ?? '';
                
                $newStatus = 'pending';
                if ($transactionStatus == 'capture') {
                    if ($fraudStatus == 'accept') {
                        $newStatus = 'paid';
                    }
                } else if ($transactionStatus == 'settlement' || $transactionStatus == 'paid') {
                    $newStatus = 'paid';
                } else if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                    $newStatus = 'failed';
                }

                if ($newStatus !== 'pending') {
                    $this->foodOrderModel->update($order->id, [
                        'payment_status' => $newStatus,
                        'midtrans_transaction_id' => $transactionId
                    ]);

                    if ($newStatus === 'paid' && $order->status === 'pending') {
                        $this->foodOrderModel->update($order->id, ['status' => 'preparing']);
                    }

                    $order->payment_status = $newStatus;
                    $order->status = ($newStatus === 'paid' && $order->status === 'pending') ? 'preparing' : $order->status;
                }
            } catch (\Exception $e) {
                // Ignore if not found on Midtrans
            }
        }

        if ($order->payment_status !== 'paid') {
            $transactionStatus = $this->request->getGet('transaction_status');
            if (in_array($transactionStatus, ['settlement', 'capture', 'pending'])) {
                return view('customer/food/waiting', ['order' => $order]);
            }
            return redirect()->to(base_url('food/payment/' . $orderNumber))->with('error', 'Please complete your payment first.');
        }

        $this->foodOrderItemModel->select('food_order_items.*, food_items.name as item_name, food_items.image as item_image');
        $this->foodOrderItemModel->join('food_items', 'food_items.id = food_order_items.food_item_id');
        $items = $this->foodOrderItemModel->where('food_order_id', $order->id)->findAll();

        // Generate secure token for QR Code
        $secretKey = getenv('encryption.key') ?: 'default_fallback_key';
        $signature = hash_hmac('sha256', $order->order_number, $secretKey);
        $qrPayload = $order->order_number . '|' . $signature;

        $data = [
            'title' => 'Payment Success - ' . $order->order_number,
            'order' => $order,
            'items' => $items,
            'qrPayload' => $qrPayload
        ];

        return view('customer/food/success', $data);
    }
}
