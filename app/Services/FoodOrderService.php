<?php

namespace App\Services;

use App\Models\FoodOrderModel;
use App\Models\FoodOrderItemModel;
use App\Repositories\FoodItemRepository;
use Config\FoodBeverage;

class FoodOrderService extends BaseService
{
    protected FoodOrderModel $foodOrderModel;
    protected FoodOrderItemModel $foodOrderItemModel;
    protected FoodItemRepository $foodItemRepo;

    public function __construct()
    {
        parent::__construct();
        $this->foodOrderModel = new FoodOrderModel();
        $this->foodOrderItemModel = new FoodOrderItemModel();
        $this->foodItemRepo = new FoodItemRepository();
    }

    /**
     * Get detailed cart items from a session cart array for a specific cinema
     * format: [ itemId => qty ]
     */
    public function getCartDetails(array $cartSession, int $cinemaId): array
    {
        $cartItems = [];
        $total = 0;
        
        foreach ($cartSession as $itemId => $qty) {
            $item = $this->foodItemRepo->findItem($itemId);
            if ($item) {
                $subtotal = $item->price * $qty;
                $total += $subtotal;
                $cartItems[] = [
                    'item'     => $item,
                    'quantity' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        }

        return [
            'items' => $cartItems,
            'total' => $total
        ];
    }

    /**
     * Create Food Order (Used by Customer & Cashier POS)
     */
    public function createOrder(
        int $userId,
        int $cinemaId,
        array $cartSession,
        string $pickupMethod,
        ?int $studioId,
        ?string $seatNumber,
        ?string $notes,
        ?string $specialRequest,
        ?string $paymentMethod = 'midtrans', // default for customer
        string $status = 'pending', // pending for midtrans, preparing/paid for cash
        ?string $transactionUuid = null,
        ?string $bookingCode = null
    ): array {
        if (empty($cartSession)) {
            throw new \Exception('Cart is empty.');
        }

        if (!in_array($pickupMethod, ['pickup_counter', 'deliver_to_seat'])) {
            throw new \Exception('Invalid pickup method.');
        }

        if ($pickupMethod === 'deliver_to_seat') {
            if (empty($studioId) || empty($seatNumber)) {
                throw new \Exception('Studio and Seat Number are required for Deliver To Seat.');
            }
        }

        $configFoodBev = new FoodBeverage();
        $deliveryFee = ($pickupMethod === 'deliver_to_seat') ? $configFoodBev->deliveryFee : 0;

        $db = \Config\Database::connect();
        $db->transException(true);

        try {
            $db->transStart();

            $totalAmount = 0;
            $orderItems = [];

            // 1. Stock Validation with Locking via Repository
            foreach ($cartSession as $itemId => $qty) {
                // Lock row for update
                $item = $this->foodItemRepo->getInventoryForUpdate($itemId, $cinemaId);

                if (!$item || !$item->is_active || !$item->master_active) {
                    throw new \Exception("Item " . ($item->name ?? "Unknown") . " is no longer available at this cinema.");
                }

                if ($item->stock < $qty) {
                    throw new \Exception("Not enough stock for {$item->name}. Available: {$item->stock}");
                }

                $subtotal = $item->price * $qty;
                $totalAmount += $subtotal;

                $orderItems[] = [
                    'food_item_id' => $itemId, // keep original food_item_id
                    'quantity'     => $qty,
                    'price'        => $item->price,
                    'subtotal'     => $subtotal
                ];

                // Deduct stock immediately
                $this->foodItemRepo->reduceStock($itemId, $cinemaId, $qty);
            }

            $grandTotal = $totalAmount + $deliveryFee;
            $orderNumber = 'FB-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
            
            // Payment logic is kept simple here: POS sets status differently than Customer Flow
            $paymentStatus = ($status === 'pending') ? 'pending' : 'paid';

            // 2. Insert Order
            $orderData = [
                'transaction_uuid'=> $transactionUuid,
                'booking_code'    => $bookingCode,
                'order_number'    => $orderNumber,
                'user_id'         => $userId,
                'cinema_id'       => $cinemaId,
                'total_amount'    => $totalAmount,
                'delivery_fee'    => $deliveryFee,
                'status'          => $status,
                'payment_status'  => $paymentStatus,
                'pickup_method'   => $pickupMethod,
                'studio_id'       => $studioId ?: null,
                'seat_number'     => $seatNumber ?: null,
                'notes'           => $notes,
                'special_request' => $specialRequest
            ];

            $orderId = $this->foodOrderModel->insert($orderData);
            if (!$orderId) {
                throw new \Exception("Failed to save order.");
            }

            // 3. Insert Items
            foreach ($orderItems as &$oItem) {
                $oItem['food_order_id'] = $orderId;
            }
            $this->foodOrderItemModel->insertBatch($orderItems);

            $db->transComplete();

            return [
                'order_id'     => $orderId,
                'order_number' => $orderNumber,
                'grand_total'  => $grandTotal
            ];

        } catch (\Exception $e) {
            if ($db->transStatus() === false) {
                $db->transRollback();
            }
            throw $e;
        }
    }
}
