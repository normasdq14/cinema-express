<?php

namespace App\Services;

class UnifiedTransactionService extends BaseService
{
    protected BookingService $bookingService;
    protected FoodOrderService $foodOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->bookingService = new BookingService();
        $this->foodOrderService = new FoodOrderService();
    }

    /**
     * Process a unified POS checkout that may contain tickets, food, or both.
     * 
     * @param int $cashierId The user ID of the cashier processing the transaction
     * @param int $customerId The customer ID (can be the walk-in guest ID)
     * @param array $ticketData Data for booking tickets
     * @param array $foodData Data for ordering food
     * @param string $paymentMethod e.g. 'cash', 'qris', 'debit'
     * @param float $amountPaid the total amount given by the customer (for change calculation)
     */
    public function processCombinedCheckout(
        int $cashierId,
        int $customerId,
        int $cinemaId,
        array $ticketData,
        array $foodData,
        string $paymentMethod,
        float $amountPaid
    ): array {
        $db = \Config\Database::connect();
        $db->transException(true);

        try {
            // Open global transaction for orchestration
            $db->transStart();

            $bookingResult = null;
            $foodResult = null;
            $totalRequired = 0;

            $transactionUuid = 'TXN-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));

            // 1. Process Tickets if any
            if (!empty($ticketData) && !empty($ticketData['schedule_id']) && !empty($ticketData['seat_ids'])) {
                // BookingService now uses transStart internally so it perfectly nests
                $bookingCode = $this->bookingService->createBooking(
                    $customerId,
                    $ticketData['schedule_id'],
                    $ticketData['seat_ids'],
                    $ticketData['voucher_code'] ?? null,
                    $transactionUuid
                );
                
                // Fetch the created booking to get its amount
                $booking = (new \App\Repositories\BookingRepository())->findByBookingCode($bookingCode);
                if (!$booking) throw new \Exception("Booking failed to process.");
                
                // Update payment method directly for POS
                (new \App\Repositories\BookingRepository())->update($booking->id, [
                    'status' => 'paid',
                    // payment_method could be added to DB later if needed
                ]);
                
                $bookingResult = $booking;
                $totalRequired += $booking->final_amount;
            }

            // 2. Process Food if any
            if (!empty($foodData) && !empty($foodData['cart'])) {
                $fResult = $this->foodOrderService->createOrder(
                    $customerId,
                    $cinemaId,
                    $foodData['cart'],
                    $foodData['pickup_method'] ?? 'pickup_counter',
                    $foodData['studio_id'] ?? null,
                    $foodData['seat_number'] ?? null,
                    $foodData['notes'] ?? null,
                    $foodData['special_request'] ?? null,
                    $paymentMethod,
                    'paid', // Paid immediately at POS
                    $transactionUuid
                );
                
                $foodResult = $fResult;
                $totalRequired += $fResult['grand_total'];
            }

            // 3. Verify Payment Amount
            if ($amountPaid < $totalRequired) {
                throw new \Exception("Insufficient payment amount. Required: Rp " . number_format($totalRequired, 0, ',', '.'));
            }

            $changeAmount = $amountPaid - $totalRequired;

            // Generate Unified Receipt Number
            $receiptNumber = 'RCP-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            if ($bookingResult) {
                $db->table('bookings')->where('id', $bookingResult->id)->update(['receipt_number' => $receiptNumber]);
            }
            if ($foodResult) {
                $db->table('food_orders')->where('id', $foodResult['order_id'])->update(['receipt_number' => $receiptNumber]);
            }

            // Commit the global transaction
            $db->transComplete();

            if ($bookingResult) {
                \CodeIgniter\Events\Events::trigger('App\Events\BookingPaidEvent', new \App\Events\BookingPaidEvent(
                    $bookingResult->id,
                    $bookingResult->booking_code,
                    $transactionUuid,
                    $customerId,
                    $bookingResult->final_amount,
                    $paymentMethod
                ));
            }

            if ($foodResult) {
                \CodeIgniter\Events\Events::trigger('App\Events\FoodOrderCreatedEvent', new \App\Events\FoodOrderCreatedEvent(
                    $foodResult['order_id'],
                    $foodResult['order_number'],
                    $transactionUuid,
                    $customerId,
                    $foodResult['grand_total'],
                    $paymentMethod,
                    $cinemaId
                ));
            }

            return [
                'success'        => true,
                'transaction_uuid' => $transactionUuid,
                'booking_id'     => $bookingResult ? $bookingResult->id : null,
                'booking_code'   => $bookingResult ? $bookingResult->booking_code : null,
                'food_order_id'  => $foodResult ? $foodResult['order_id'] : null,
                'receipt_number' => $receiptNumber,
                'payment_status' => 'paid',
                'order_status'   => 'completed',
                'total_amount'   => $totalRequired,
                'amount_paid'    => $amountPaid,
                'change_amount'  => $changeAmount,
                'payment_method' => $paymentMethod
            ];

        } catch (\Exception $e) {
            if ($db->transStatus() === false) {
                $db->transRollback();
            }
            throw $e;
        }
    }

    public function getReceiptDetails(string $receiptNumber): array
    {
        $db = \Config\Database::connect();
        
        $booking = $db->table('bookings')
            ->select('bookings.*, schedules.show_date, schedules.start_time, schedules.end_time, movies.title as movie_title, studios.name as studio_name, cinemas.name as cinema_name')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('studios', 'studios.id = schedules.studio_id')
            ->join('cinemas', 'cinemas.id = studios.cinema_id')
            ->where('receipt_number', $receiptNumber)
            ->get()->getRow();

        $bookingSeats = [];
        if ($booking) {
            $bookingSeats = $db->table('booking_seats')
                ->select('seats.seat_number')
                ->join('seats', 'seats.id = booking_seats.seat_id')
                ->where('booking_id', $booking->id)
                ->get()->getResult();
        }

        $foodOrder = $db->table('food_orders')
            ->where('receipt_number', $receiptNumber)
            ->get()->getRow();

        $foodItems = [];
        if ($foodOrder) {
            $foodItems = $db->table('food_order_items')
                ->select('food_order_items.*, food_items.name')
                ->join('food_items', 'food_items.id = food_order_items.food_item_id')
                ->where('food_order_id', $foodOrder->id)
                ->get()->getResult();
        }

        return [
            'booking' => $booking,
            'bookingSeats' => $bookingSeats,
            'foodOrder' => $foodOrder,
            'foodItems' => $foodItems
        ];
    }
}
