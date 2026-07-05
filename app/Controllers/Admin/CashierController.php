<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\BookingService;
use App\Services\FoodOrderService;
use App\Services\UnifiedTransactionService;
use App\Services\QrcodeService;

class CashierController extends BaseController
{
    protected UnifiedTransactionService $unifiedTransactionService;

    public function __construct()
    {
        $this->unifiedTransactionService = new UnifiedTransactionService();
    }

    /**
     * Cashier Dashboard
     */
    public function index()
    {
        $cinemaId = \App\Services\CinemaContext::id();
        $cashierService = new \App\Services\CashierService();
        $stats = $cashierService->getDashboardStats($cinemaId);

        $data = [
            'title'         => 'Cashier Dashboard',
            'todayRevenue'  => $stats['todayRevenue'],
            'todayTickets'  => $stats['todayTickets'],
            'todayFood'     => $stats['todayFood'],
            'pendingOrders' => $stats['pendingOrders'],
            'readyOrders'   => $stats['readyOrders'],
        ];
        return view('admin/cashier/dashboard', $data);
    }

    /**
     * POS Interface Entry Point & Session Init
     */
    public function pos()
    {
        // Initialize POS Session if not exists or if guest ID is 0
        if (!session()->has('pos_transaction') || empty(session()->get('pos_transaction')['customer']['id'])) {
            return $this->resetSession();
        }

        $sessionData = session()->get('pos_transaction');

        // We will pass necessary initial data (like cinemas/movies)
        $cinemas = (new \App\Repositories\CinemaRepository())->getActiveCinemas();
        $cinemaId = $this->request->getGet('cinema_id');
        
        // Fallback to active cinema context if not explicitly provided
        if (!$cinemaId && \App\Services\CinemaContext::id()) {
            $cinemaId = \App\Services\CinemaContext::id();
        }
        
        $schedules = [];
        if ($cinemaId) {
            $schedules = (new \App\Services\CashierService())->getTodaySchedules((int)$cinemaId);
        } else {
            $schedules = (new \App\Services\CashierService())->getTodaySchedules();
        }

        return view('admin/cashier/pos', [
            'cinemas'     => $cinemas,
            'cinemaId'    => $cinemaId,
            'schedules'   => $schedules,
            'posSession'  => $sessionData
        ]);
    }

    /**
     * Food Menu (AJAX - returns partial view)
     */
    public function foodMenu()
    {
        $cinemaId = $this->request->getGet('cinema_id');
        if (!$cinemaId) {
            return "Please select a cinema first.";
        }

        $foodItemRepo = new \App\Repositories\FoodItemRepository();
        $foodItems = $foodItemRepo->getActiveItems((int) $cinemaId);

        return view('admin/cashier/food_partial', [
            'foodItems' => $foodItems
        ]);
    }

    /**
     * Seat Selection (AJAX - returns partial view)
     */
    public function seatSelection($scheduleId)
    {
        $bookingService = new BookingService();
        $data = $bookingService->getScheduleWithBookedSeats((int) $scheduleId);
        $schedule = $data['schedule'];
        
        $isPassed = strtotime($schedule->show_date . ' ' . $schedule->start_time) < time();
        if ($isPassed) {
            return "<div class='text-center py-12 text-zinc-500'><i class='fa-solid fa-clock text-4xl mb-3'></i><p>This schedule has already passed and can no longer be booked.</p></div>";
        }

        return view('admin/cashier/seat_partial', [
            'schedule' => $data['schedule'],
            'seatMap'  => $data['seatMap'],
        ]);
    }

    public function resetSession()
    {
        $db = \Config\Database::connect();
        $guestEmail = 'guest@cinemaexpress.id';
        $guestUser = $db->table('users')->where('email', $guestEmail)->get()->getRow();
        
        if (!$guestUser) {
            // Create the guest user on the fly if it doesn't exist
            $db->table('users')->insert([
                'email'      => $guestEmail,
                'name'       => 'Walk In Customer (Guest)',
                'password'   => password_hash('guest123', PASSWORD_BCRYPT),
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $guestId = $db->insertID();
            
            // Assign the 'customer' role
            $roleCustomer = $db->table('roles')->where('name', 'customer')->get()->getRow();
            if ($roleCustomer) {
                $db->table('user_roles')->ignore(true)->insert([
                    'user_id' => $guestId,
                    'role_id' => $roleCustomer->id
                ]);
            }
        } else {
            $guestId = (int)$guestUser->id;
        }

        $initialState = [
            'customer' => [
                'id' => $guestId,
                'type' => 'walk_in',
                'name' => 'Walk In Customer'
            ],
            'ticket_cart' => [
                'schedule_id' => null,
                'seats' => []
            ],
            'food_cart' => [
                'items' => [], // itemId => qty
                'pickup_method' => 'pickup_counter',
                'studio_id' => null,
                'seat_number' => null,
                'notes' => ''
            ],
            'voucher' => [
                'code' => null,
                'discount' => 0
            ],
            'payment' => [
                'method' => 'cash',
                'amount' => 0
            ],
            'totals' => [
                'subtotal' => 0,
                'grand_total' => 0
            ]
        ];

        session()->set('pos_transaction', $initialState);
        
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => true, 'state' => $initialState]);
        }
        
        return redirect()->to('/admin/cashier/pos');
    }

    /**
     * Unified Checkout Processor
     */
    public function processCheckout()
    {
        if (!$this->request->isAJAX()) return $this->response->setStatusCode(403);

        $clientStateJson = $this->request->getPost('client_state');
        if ($clientStateJson) {
            $state = json_decode($clientStateJson, true);
        } else {
            $state = session()->get('pos_transaction');
        }
        
        if (!$state) return $this->response->setJSON(['success' => false, 'message' => 'No active transaction.']);

        $paymentMethod = $this->request->getPost('payment_method') ?? 'cash';
        $amountPaid = (float) $this->request->getPost('amount_paid');
        $cashierId = session()->get('userId');

        // Format data for UnifiedTransactionService
        $ticketData = [];
        if (!empty($state['ticket_cart']['schedule_id']) && !empty($state['ticket_cart']['seats'])) {
            $ticketData = [
                'schedule_id'  => $state['ticket_cart']['schedule_id'],
                'seat_ids'     => $state['ticket_cart']['seats'],
                'voucher_code' => $state['voucher']['code'] ?? null
            ];
        }

        $foodData = [];
        if (!empty($state['food_cart']['items'])) {
            $formattedCart = [];
            foreach ($state['food_cart']['items'] as $itemId => $itemData) {
                if ($itemData === null) continue; // Skip nulls from JS sparse arrays
                $qty = is_array($itemData) ? (int)($itemData['qty'] ?? 1) : (int)$itemData;
                if ($qty > 0) {
                    $formattedCart[$itemId] = $qty;
                }
            }

            $foodData = [
                'cart'            => $formattedCart,
                'pickup_method'   => $state['food_cart']['pickup_method'] ?? 'pickup_counter',
                'studio_id'       => $state['food_cart']['studio_id'] ?? null,
                'seat_number'     => $state['food_cart']['seat_number'] ?? null,
                'notes'           => $state['food_cart']['notes'] ?? null
            ];
        }

        $cinemaId = (int) $this->request->getPost('cinema_id');
        if (!$cinemaId) return $this->response->setJSON(['success' => false, 'message' => 'Cinema ID is missing.']);

        try {
            $result = $this->unifiedTransactionService->processCombinedCheckout(
                (int)$cashierId,
                (int)$state['customer']['id'],
                $cinemaId,
                $ticketData,
                $foodData,
                $paymentMethod,
                $amountPaid
            );

            // Clear session after success
            session()->remove('pos_transaction');

            // Generate receipt url
            // Using the new unified receipt number
            $receiptId = $result['receipt_number'];

            \App\Services\AuditLogService::log(
                'cashier_checkout',
                'cashier',
                'Processed unified checkout receipt ' . $receiptId,
                null, 
                ['receipt_number' => $receiptId, 'amount' => $amountPaid], 
                'info',
                $receiptId,
                $receiptId
            );

            $ticketUrl = null;
            if (!empty($result['booking_code'])) {
                $ticketUrl = base_url('admin/cashier/print-tickets/' . $result['booking_code']);
            }

            return $this->response->setJSON([
                'success' => true,
                'data' => $result,
                'receipt_url' => base_url('admin/cashier/receipt/' . $receiptId),
                'ticket_url'  => $ticketUrl
            ]);

        } catch (\Exception $e) {
            \App\Services\AuditLogService::log(
                'cashier_checkout_error',
                'cashier',
                'Checkout failed: ' . $e->getMessage(),
                null, null, 'error'
            );
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function receipt($receiptNumber)
    {
        $unifiedService = new \App\Services\UnifiedTransactionService();
        $details = $unifiedService->getReceiptDetails($receiptNumber);

        $booking = $details['booking'];
        $bookingSeats = $details['bookingSeats'];
        $foodOrder = $details['foodOrder'];
        $foodItems = $details['foodItems'];

        if (!$booking && !$foodOrder) {
            return redirect()->to('/admin/cashier')->with('error', 'Receipt not found.');
        }

        $qrService = new QrcodeService();
        $qrCode = $qrService->generateBase64QrCode($receiptNumber);

        // Map items
        $mappedItems = [];
        $subtotal = 0;
        
        if ($booking) {
            $ticketCount = count($bookingSeats);
            $mappedItems[] = [
                'name' => 'Tickets - ' . $booking->movie_title,
                'qty' => $ticketCount,
                'price' => $ticketCount > 0 ? $booking->total_amount / $ticketCount : $booking->total_amount,
                'subtotal' => $booking->total_amount
            ];
            $subtotal += $booking->total_amount;
        }

        if ($foodOrder) {
            foreach ($foodItems as $fi) {
                $mappedItems[] = [
                    'name' => $fi->name,
                    'qty' => $fi->quantity,
                    'price' => $fi->price,
                    'subtotal' => $fi->subtotal
                ];
                $subtotal += $fi->subtotal;
            }
        }

        $grandTotal = $subtotal;
        $amountPaid = $booking ? $booking->total_amount : ($foodOrder ? $foodOrder->grand_total : 0); // Simplification, need actual payment table later
        $changeAmount = 0;

        $dto = new \App\Print\DTO\ReceiptPrintDTO(
            $receiptNumber,
            session()->get('userName') ?? 'Cashier',
            date('Y-m-d H:i:s'),
            $mappedItems,
            $subtotal,
            0, // Tax
            $grandTotal,
            'CASH',
            $amountPaid,
            $changeAmount
        );

        $driver = \App\Services\PrintService::getDriver('html');
        $renderer = new \App\Print\Renderer\HtmlReceiptRenderer();
        $html = $driver->print($dto, $renderer);
        
        \App\Services\AuditLogService::log(
            'print_receipt',
            'cashier',
            'Printed receipt ' . $receiptNumber,
            null, null, 'info',
            $receiptNumber,
            $booking ? $booking->transaction_uuid : ($foodOrder ? $foodOrder->transaction_uuid : $receiptNumber)
        );
        
        return $html;
    }

    public function printTickets($bookingCode)
    {
        $bookingRepo = new \App\Repositories\BookingRepository();
        $booking = $bookingRepo->getBookingWithDetails($bookingCode);

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found');
        }

        $bookingSeats = (new \App\Models\BookingSeatModel())
            ->select('booking_seats.*, seats.seat_number')
            ->join('seats', 'seats.id = booking_seats.seat_id')
            ->where('booking_seats.booking_id', $booking->id)
            ->findAll();

        $qrService = new \App\Services\QrcodeService();
        $qrCode = $qrService->generateBase64QrCode($bookingCode);

        $seatNumbers = array_map(function($s) { 
            return is_array($s) ? $s['seat_number'] : $s->seat_number; 
        }, $bookingSeats);

        $dto = new \App\Print\DTO\TicketPrintDTO(
            $bookingCode,
            $booking->movie_title ?? 'Unknown Movie',
            $booking->cinema_name ?? 'Cinema Express',
            $booking->studio_name ?? 'Studio',
            $booking->show_date ?? date('Y-m-d'),
            $booking->start_time ?? '00:00:00',
            $seatNumbers,
            $qrCode
        );

        $driver = \App\Services\PrintService::getDriver('html');
        $renderer = new \App\Print\Renderer\HtmlTicketRenderer();
        $html = $driver->print($dto, $renderer);
        
        \App\Services\AuditLogService::log(
            'print_ticket',
            'cashier',
            'Printed tickets for booking ' . $bookingCode,
            null, null, 'info',
            $bookingCode,
            $booking->transaction_uuid ?? $bookingCode
        );
        
        return $html;
    }
}
