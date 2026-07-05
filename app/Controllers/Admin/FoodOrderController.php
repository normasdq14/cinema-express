<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\FoodOrderModel;
use App\Models\FoodOrderItemModel;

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
        $this->foodOrderModel->select('food_orders.*, users.name, users.email');
        $this->foodOrderModel->join('users', 'users.id = food_orders.user_id');
        $this->foodOrderModel->orderBy('created_at', 'DESC');
        
        $data = [
            'title' => 'Food Orders',
            'breadcrumbs' => ['Food Orders' => '#'],
            'orders' => $this->foodOrderModel->findAll()
        ];
        return view('admin/food_orders/index', $data);
    }

    public function show($id)
    {
        $this->foodOrderModel->select('food_orders.*, users.name, users.email, users.phone');
        $this->foodOrderModel->join('users', 'users.id = food_orders.user_id');
        $order = $this->foodOrderModel->find($id);

        if (!$order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->foodOrderItemModel->select('food_order_items.*, food_items.name as item_name, food_items.image as item_image');
        $this->foodOrderItemModel->join('food_items', 'food_items.id = food_order_items.food_item_id');
        $items = $this->foodOrderItemModel->where('food_order_id', $id)->findAll();

        $headerActions = '
        <a href="'.base_url('admin/food-orders').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        ';

        $data = [
            'title'          => 'Food Order Details',
            'breadcrumbs'    => ['Food Orders' => base_url('admin/food-orders'), 'Details' => '#'],
            'header_actions' => $headerActions,
            'order'          => $order,
            'items'          => $items
        ];
        return view('admin/food_orders/show', $data);
    }

    public function updateStatus($id)
    {
        $order = $this->foodOrderModel->find($id);
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        $status = $this->request->getPost('status');
        $validStatuses = [
            'pending', 'paid', 'preparing', 'ready', 'picked_up', 
            'out_for_delivery', 'delivered', 'completed', 'cancelled'
        ];
        
        if (!in_array($status, $validStatuses)) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $currentStatus = $order->status;
        $allowedTransitions = [
            'pending' => ['cancelled'],
            'paid' => ['preparing', 'cancelled'],
            'preparing' => ['ready', 'out_for_delivery'],
            'ready' => ['picked_up'],
            'out_for_delivery' => ['delivered'],
            'picked_up' => ['completed'],
            'delivered' => ['completed'],
            'completed' => [],
            'cancelled' => []
        ];

        if (!isset($allowedTransitions[$currentStatus]) || !in_array($status, $allowedTransitions[$currentStatus])) {
            return redirect()->back()->with('error', "Invalid status transition from {$currentStatus} to {$status}.");
        }

        $this->foodOrderModel->update($id, ['status' => $status]);

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    public function validateQr()
    {
        $token = $this->request->getPost('qr_token');
        if (!$token) {
            return redirect()->back()->with('error', 'QR Token is missing.');
        }

        // Format is: order_number|signature
        $parts = explode('|', $token);
        if (count($parts) !== 2) {
            return redirect()->back()->with('error', 'Invalid QR Token format.');
        }

        list($orderNumber, $signature) = $parts;

        // Verify signature
        $secretKey = getenv('encryption.key') ?: 'default_fallback_key';
        $expectedSignature = hash_hmac('sha256', $orderNumber, $secretKey);

        if (!hash_equals($expectedSignature, $signature)) {
            return redirect()->back()->with('error', 'Invalid QR signature. Potential forgery.');
        }

        $order = $this->foodOrderModel->where('order_number', $orderNumber)->first();
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        if ($order->payment_status !== 'paid') {
            return redirect()->back()->with('error', 'This order has not been paid.');
        }

        if ($order->pickup_method !== 'pickup_counter') {
            return redirect()->back()->with('error', 'This order is not for pickup counter.');
        }

        if ($order->status === 'picked_up' || $order->status === 'completed') {
            return redirect()->back()->with('error', 'Order has already been picked up or completed.');
        }

        // Update status
        $this->foodOrderModel->update($order->id, ['status' => 'completed']);

        return redirect()->back()->with('success', 'QR Validated successfully. Order marked as completed.');
    }
}
