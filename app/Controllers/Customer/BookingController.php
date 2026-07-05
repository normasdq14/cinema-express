<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\BookingService;
use App\Services\ScheduleService;
use App\Services\VoucherService;

class BookingController extends BaseController
{
    protected BookingService $bookingService;

    public function __construct()
    {
        $this->bookingService = new BookingService();
    }

    public function seatSelection($scheduleId)
    {
        try {
            $data = $this->bookingService->getScheduleWithBookedSeats((int)$scheduleId);
            
            return view('customer/booking/seat_selection', [
                'title'    => 'Select Seats - ' . $data['schedule']->movie->title,
                'schedule' => $data['schedule'],
                'seatMap'  => $data['seatMap'],
            ]);
        } catch (\Exception $e) {
            \App\Services\AuditLogService::log(
                'seat_selection_error',
                'booking',
                'Seat Selection Error: ' . $e->getMessage(),
                null, null, 'warning'
            );
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function checkout()
    {
        $scheduleId = $this->request->getPost('schedule_id');
        $seatIdsStr = $this->request->getPost('selected_seats'); // e.g. "12,13,14"

        log_message('error', 'Checkout Method: ' . $this->request->getMethod() . ' | Schedule ID: ' . ($scheduleId ?? 'null') . ' | Seats: ' . ($seatIdsStr ?? 'null'));

        if (!$scheduleId || empty($seatIdsStr)) {
            return redirect()->to(base_url('/'))->with('error', 'Please select at least one seat.');
        }

        $seatIds = explode(',', $seatIdsStr);
        
        try {
            // Re-fetch schedule to display summary
            $data = $this->bookingService->getScheduleWithBookedSeats((int)$scheduleId);
            $schedule = $data['schedule'];
            
            $selectedSeatsDetail = $this->bookingService->getSelectedSeatsDetail($seatIds);
            
            if(count($selectedSeatsDetail) !== count($seatIds)){
                throw new \Exception("Invalid seats selected.");
            }

            $userId = session()->get('userId');
            $voucherService = new \App\Services\VoucherService();
            $myVouchers = $voucherService->getUserClaimedVouchers($userId);
            $availableVouchers = [];
            $today = date('Y-m-d');
            foreach ($myVouchers as $v) {
                if ($v->is_used == 0 && $today <= $v->end_date && ($v->movie_id == null || $v->movie_id == $schedule->movie_id)) {
                    $availableVouchers[] = $v;
                }
            }

            // Fetch F&B Items for Upsell
            $foodRepo = new \App\Repositories\FoodItemRepository();
            // Get cinema ID from schedule relation
            $cinemaId = isset($schedule->cinema) ? $schedule->cinema->id : \App\Services\CinemaContext::id();
            $foodItems = $foodRepo->getActiveItems($cinemaId);

            return view('customer/booking/checkout', [
                'title'             => 'Checkout',
                'schedule'          => $schedule,
                'selectedSeats'     => $selectedSeatsDetail,
                'totalTickets'      => count($selectedSeatsDetail),
                'totalPrice'        => count($selectedSeatsDetail) * $schedule->price,
                'availableVouchers' => $availableVouchers,
                'foodItems'         => $foodItems
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function processCheckout()
    {
        $scheduleId  = $this->request->getPost('schedule_id');
        $seatIds     = $this->request->getPost('seat_ids'); // Array of seat IDs
        $voucherCode = $this->request->getPost('voucher_code');
        $userId      = session()->get('userId');
        $foodItemsInput = $this->request->getPost('food_items'); // array of item_id => quantity
        $pickupMethod = 'deliver_to_seat'; // As agreed in the implementation plan
        
        if (!$scheduleId || empty($seatIds)) {
            return redirect()->back()->with('error', 'Invalid checkout data.');
        }

        $db = \Config\Database::connect();
        $db->transException(true);

        try {
            $db->transStart();

            $transactionUuid = 'TXN-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $bookingCode = $this->bookingService->createBooking(
                $userId, 
                (int)$scheduleId, 
                $seatIds, 
                $voucherCode,
                $transactionUuid
            );
            
            // Process F&B if any
            if (!empty($foodItemsInput) && is_array($foodItemsInput)) {
                // Filter out zero/empty quantities
                $cartSession = [];
                foreach ($foodItemsInput as $fId => $fQty) {
                    if ((int)$fQty > 0) {
                        $cartSession[$fId] = (int)$fQty;
                    }
                }

                if (!empty($cartSession)) {
                    // Get schedule to get cinema ID and studio ID
                    $schedule = $this->bookingService->getScheduleWithBookedSeats((int)$scheduleId)['schedule'];
                    $cinemaId = isset($schedule->cinema) ? $schedule->cinema->id : \App\Services\CinemaContext::id();
                    
                    // We need a single seat number for delivery
                    $seatRepo = new \App\Repositories\SeatRepository();
                    $firstSeatId = $seatIds[0];
                    $seat = $seatRepo->findById($firstSeatId);
                    $seatNumber = $seat ? $seat->seat_number : null;
                    
                    $foodOrderService = new \App\Services\FoodOrderService();
                    $result = $foodOrderService->createOrder(
                        $userId,
                        $cinemaId,
                        $cartSession,
                        $pickupMethod,
                        $schedule->studio_id,
                        $seatNumber,
                        'Ordered with tickets',
                        null,
                        'midtrans',
                        'pending',
                        $transactionUuid,
                        $bookingCode
                    );
                    
                    // Add food grand_total to booking final_amount to ensure Midtrans gets the sum
                    // Wait! Midtrans Snap token generation uses $booking->final_amount.
                    // If we just add it to $booking->final_amount, it will create a discrepancy unless we update the DB.
                    // Let's update the booking final_amount and total_amount.
                    $bookingModel = new \App\Models\BookingModel();
                    $currentBooking = $bookingModel->where('booking_code', $bookingCode)->first();
                    $newTotal = $currentBooking->total_amount + $result['grand_total'];
                    $newFinal = $currentBooking->final_amount + $result['grand_total'];
                    
                    $bookingModel->update($currentBooking->id, [
                        'total_amount' => $newTotal,
                        'final_amount' => $newFinal
                    ]);
                }
            }
            
            $db->transComplete();

            \App\Services\AuditLogService::log(
                'customer_checkout',
                'booking',
                'Customer created booking ' . $bookingCode,
                null, null, 'info',
                $bookingCode,
                $transactionUuid
            );
            // Redirect to success/payment page
            return redirect()->to(base_url('customer/booking/payment/' . $bookingCode))->with('success', 'Booking created successfully!');
        } catch (\Exception $e) {
            log_message('error', 'Booking Process Exception: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()->to(base_url('customer/booking/seat-selection/' . $scheduleId))->with('error', $e->getMessage());
        }
    }

    public function payment($bookingCode)
    {
        try {
            $booking = $this->bookingService->getBookingDetailByCode($bookingCode);
            
            // Security check
            if ($booking->user_id != session()->get('userId')) {
                throw new \Exception("Unauthorized access.");
            }

            // Sync status with Midtrans if still pending
            if ($booking->status === 'pending') {
                try {
                    $midtransService = new \App\Services\MidtransService(); // Initializes config
                    $statusResp = \Midtrans\Transaction::status($bookingCode);
                    $transactionStatus = $statusResp->transaction_status ?? 'pending';
                    $transactionId = $statusResp->transaction_id ?? '';
                    $fraudStatus = $statusResp->fraud_status ?? '';
                    $paymentType = $statusResp->payment_type ?? 'midtrans';
                    
                    $newStatus = 'pending';
                    if ($transactionStatus == 'capture') {
                        if ($fraudStatus == 'accept') {
                            $newStatus = 'paid';
                        }
                    } else if ($transactionStatus == 'settlement' || $transactionStatus == 'paid') {
                        $newStatus = 'paid';
                    } else if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                        $newStatus = 'cancelled';
                    }

                    if ($newStatus !== 'pending') {
                        $bookingModel = new \App\Models\BookingModel();
                        $bookingModel->update($booking->id, [
                            'status' => $newStatus,
                            'midtrans_transaction_id' => $transactionId,
                        ]);
                        
                        if ($newStatus === 'paid') {
                            \CodeIgniter\Events\Events::trigger('App\Events\BookingPaidEvent', new \App\Events\BookingPaidEvent(
                                $booking->id,
                                $booking->booking_code,
                                $booking->transaction_uuid ?? $bookingCode,
                                $booking->user_id,
                                (float) ($booking->final_amount ?? $booking->total_amount),
                                $paymentType
                            ));
                        }
                        
                        $booking->status = $newStatus;
                    }
                } catch (\Exception $e) {
                    // Ignore error if transaction doesn't exist yet on Midtrans
                }
            }

            // Generate Snap Token if still pending
            $midtransService = new \App\Services\MidtransService();
            $snapToken = $booking->snap_token ?? null;
            if ($booking->status === 'pending' && !$snapToken) {
                $snapToken = $midtransService->generateSnapToken($booking);
                if ($snapToken) {
                    $bookingModel = new \App\Models\BookingModel();
                    $bookingModel->update($booking->id, ['snap_token' => $snapToken]);
                }
            }

            // Fetch associated F&B order if exists
            $foodOrderModel = new \App\Models\FoodOrderModel();
            // Try fetching by transaction_uuid first, fallback to booking_code if needed
            $foodOrder = $foodOrderModel->where('transaction_uuid', $booking->transaction_uuid ?? $bookingCode)
                                        ->orWhere('booking_code', $bookingCode)
                                        ->first();

            return view('customer/booking/payment', [
                'title'       => 'Payment - ' . $bookingCode,
                'booking'     => $booking,
                'snapToken'   => $snapToken,
                'clientKey'   => $midtransService->getClientKey(),
                'isProduction'=> $midtransService->getEnvironmentStatus(),
                'foodOrder'   => $foodOrder
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('customer/history'))->with('error', $e->getMessage());
        }
    }

    /**
     * AJAX endpoint: confirm payment after Midtrans Snap returns onSuccess/onPending.
     * This is needed because Midtrans webhook cannot reach localhost.
     */
    public function confirmPayment()
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }

        $bookingCode = $this->request->getPost('booking_code');

        if (!$bookingCode) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Missing booking_code']);
        }

        $bookingModel = new \App\Models\BookingModel();
        $booking = $bookingModel->where('booking_code', $bookingCode)->first();

        if (!$booking) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Booking not found']);
        }

        // Security check
        if ($booking->user_id != session()->get('userId')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Unauthorized']);
        }

        // Only update if still pending
        if ($booking->status === 'pending') {
            
            // Query Midtrans API directly to get the REAL status (this handles QRIS async delays securely)
            try {
                $midtransService = new \App\Services\MidtransService(); // Initializes config
                $statusResp = \Midtrans\Transaction::status($bookingCode);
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
                    $newStatus = 'cancelled';
                }

                $paymentType = $statusResp->payment_type ?? 'midtrans';

                $bookingModel->update($booking->id, [
                    'status' => $newStatus,
                    'midtrans_transaction_id' => $transactionId,
                ]);

                // Sync Food Orders tied to this booking
                if ($newStatus !== $booking->status) {
                    $foodOrderModel = new \App\Models\FoodOrderModel();
                    $relatedFoodOrders = $foodOrderModel->where('booking_code', $booking->booking_code)->findAll();
                    foreach ($relatedFoodOrders as $fOrder) {
                        $newFOrderStatus = $fOrder->status;
                        if ($newStatus === 'paid') {
                            $newFOrderStatus = 'paid';
                        } elseif ($newStatus === 'cancelled') {
                            $newFOrderStatus = 'cancelled';
                            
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
                                'payment_status' => $newStatus === 'paid' ? 'paid' : ($newStatus === 'cancelled' ? 'failed' : $fOrder->payment_status),
                                'payment_type' => $paymentType,
                                'midtrans_transaction_id' => $transactionId
                            ]);
                        }
                    }
                }

                if ($newStatus === 'paid') {
                    \CodeIgniter\Events\Events::trigger('App\Events\BookingPaidEvent', new \App\Events\BookingPaidEvent(
                        $booking->id,
                        $booking->booking_code,
                        $booking->transaction_uuid ?? $bookingCode,
                        $booking->user_id,
                        (float) ($booking->final_amount ?? $booking->total_amount),
                        $paymentType
                    ));
                }

                \App\Services\AuditLogService::log(
                    'ticket_payment_confirmed',
                    'payment',
                    "Payment confirmed for booking $bookingCode via client callback (status: $newStatus)",
                    ['old_status' => $booking->status],
                    ['new_status' => $newStatus, 'transaction_id' => $transactionId],
                    'info',
                    $bookingCode,
                    $booking->transaction_uuid ?? $bookingCode
                );
            } catch (\Exception $e) {
                return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to query Midtrans: ' . $e->getMessage()]);
            }
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Payment confirmed']);
    }

    public function mockPayment()
    {
        if (ENVIRONMENT !== 'development') {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Not available in production']);
        }
        
        if (strtolower($this->request->getMethod()) !== 'post') {
            return $this->response->setStatusCode(405)->setJSON(['error' => 'Method not allowed']);
        }

        $bookingCode = $this->request->getPost('booking_code');
        if (!$bookingCode) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Missing booking_code']);
        }

        $bookingModel = new \App\Models\BookingModel();
        $booking = $bookingModel->where('booking_code', $bookingCode)->first();

        if (!$booking || $booking->user_id != session()->get('userId')) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Booking not found or unauthorized']);
        }

        if ($booking->status === 'pending') {
            $transactionId = 'MOCK-' . time();
            $bookingModel->update($booking->id, [
                'status' => 'paid',
                'midtrans_transaction_id' => $transactionId,
            ]);

            // Sync Food Orders tied to this booking
            $foodOrderModel = new \App\Models\FoodOrderModel();
            $relatedFoodOrders = $foodOrderModel->where('booking_code', $booking->booking_code)->findAll();
            foreach ($relatedFoodOrders as $fOrder) {
                if ($fOrder->status !== 'paid') {
                    $foodOrderModel->update($fOrder->id, [
                        'status' => 'paid',
                        'payment_status' => 'paid',
                        'payment_type' => 'mock_payment',
                        'midtrans_transaction_id' => $transactionId
                    ]);
                }
            }

            \CodeIgniter\Events\Events::trigger('App\Events\BookingPaidEvent', new \App\Events\BookingPaidEvent(
                $booking->id,
                $booking->booking_code,
                $booking->transaction_uuid ?? $bookingCode,
                $booking->user_id,
                (float) ($booking->final_amount ?? $booking->total_amount),
                'mock_payment'
            ));
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Mock payment successful']);
    }

    public function cancel($id)
    {
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to(base_url('customer/history'))->with('error', 'Method not allowed.');
        }

        try {
            $bookingModel = new \App\Models\BookingModel();
            $booking = $bookingModel->find($id);

            if (!$booking) {
                return redirect()->to(base_url('customer/history'))->with('error', 'Pesanan tidak ditemukan.');
            }

            // Verify ownership
            if ($booking->user_id != session()->get('userId')) {
                return redirect()->to(base_url('customer/history'))->with('error', 'Akses tidak sah.');
            }

            // Verify status (Only 'pending' bookings can be cancelled by customer)
            if ($booking->status !== 'pending') {
                return redirect()->to(base_url('customer/history'))->with('error', 'Hanya pesanan yang belum dibayar (pending) yang dapat dibatalkan.');
            }

            // Proceed with cancellation
            $bookingModel->update($id, [
                'status' => 'cancelled'
            ]);

            // Sync Food Orders tied to this booking
            $foodOrderModel = new \App\Models\FoodOrderModel();
            $relatedFoodOrders = $foodOrderModel->where('booking_code', $booking->booking_code)->findAll();
            foreach ($relatedFoodOrders as $fOrder) {
                if ($fOrder->status !== 'cancelled') {
                    $foodOrderModel->update($fOrder->id, [
                        'status' => 'cancelled',
                        'payment_status' => 'failed'
                    ]);
                    
                    // Return stock for cancelled items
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

            \App\Services\AuditLogService::log(
                'customer_cancel_booking',
                'booking',
                'Customer cancelled booking ' . $booking->booking_code,
                ['old_status' => 'pending'],
                ['new_status' => 'cancelled'],
                'info',
                $booking->booking_code,
                $booking->transaction_uuid ?? $booking->booking_code
            );

            return redirect()->to(base_url('customer/history'))->with('success', 'Pesanan berhasil dibatalkan. Kursi telah dilepaskan kembali.');
            
        } catch (\Exception $e) {
            return redirect()->to(base_url('customer/history'))->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function history()
    {
        $userId = (int) session()->get('userId');
        $bookings = $this->bookingService->getUserHistory($userId);

        return view('customer/booking/history', [
            'title'    => 'My Tickets',
            'bookings' => $bookings,
            'pager'    => $this->bookingService->getPager(),
        ]);
    }
    
    public function invoice($bookingCode)
    {
        try {
            $booking = $this->bookingService->getBookingDetailByCode($bookingCode);
            
            // Security check
            if ($booking->user_id != session()->get('userId') && !can('bookings.view_all')) {
                throw new \Exception("Unauthorized access.");
            }

            return view('customer/booking/invoice', [
                'title'   => 'E-Ticket - ' . $bookingCode,
                'booking' => $booking,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('customer/history'))->with('error', $e->getMessage());
        }
    }



    // API Endpoint for Voucher Check (also validates per-user, movie, days)
    public function apiCheckVoucher()
    {
        // Always return JSON, even on uncaught errors
        $this->response->setContentType('application/json');

        $code       = trim($this->request->getPost('code') ?? '');
        $amount     = (float) $this->request->getPost('amount');
        $scheduleId = (int) $this->request->getPost('schedule_id');
        $rawUserId  = session()->get('userId');
        $userId     = ($rawUserId !== null && $rawUserId !== '' && (int)$rawUserId > 0) ? (int)$rawUserId : null;

        if (empty($code)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Kode voucher tidak boleh kosong.']);
        }

        // Resolve movieId from schedule for movie-restriction validation
        $movieId = null;
        if ($scheduleId > 0) {
            try {
                $scheduleRepo = new \App\Repositories\ScheduleRepository();
                $schedule = $scheduleRepo->findById($scheduleId);
                if ($schedule) {
                    $movieId = (int) $schedule->movie_id;
                }
            } catch (\Throwable $e) {
                // Non-critical: movie restriction will be skipped if schedule unresolvable
            }
        }

        $voucherService = new VoucherService();
        try {
            $result = $voucherService->checkVoucherValidity($code, $amount, $userId, $movieId);
            return $this->response->setJSON([
                'success' => true,
                'data'    => [
                    'voucher_id'      => $result['voucher']->id,
                    'code'            => $result['voucher']->code,
                    'discount_amount' => $result['discount_amount'],
                    'final_price'     => $result['final_price'],
                ],
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
    public function success($bookingCode)
    {
        try {
            $booking = $this->bookingService->getBookingDetailByCode($bookingCode);
            if ($booking->user_id != session()->get('userId')) {
                throw new \Exception("Unauthorized access.");
            }

            // Manually trigger the status update logic since Snap JS onSuccess didn't fire
            if ($booking->status === 'pending') {
                try {
                    $midtransService = new \App\Services\MidtransService();
                    $statusResp = \Midtrans\Transaction::status($bookingCode);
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
                        $newStatus = 'cancelled';
                    }

                    $bookingModel = new \App\Models\BookingModel();
                    $bookingModel->update($booking->id, [
                        'status' => $newStatus,
                        'midtrans_transaction_id' => $transactionId,
                    ]);
                    
                    // Refresh booking data
                    $booking->status = $newStatus;
                } catch (\Exception $e) {
                    // Ignore Midtrans error and let the user see the current DB status
                }
            }

            return view('customer/booking/invoice', [
                'title'   => 'Booking Success - ' . $bookingCode,
                'booking' => $booking,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('customer/history'))->with('error', $e->getMessage());
        }
    }
    public function printTickets($bookingCode)
    {
        $format = $this->request->getGet('format') ?? 'html';
        $this->pdfEndpointLog('info', 'Ticket print endpoint triggered.', [
            'booking_code' => $bookingCode,
            'format' => $format,
            'uri' => (string) $this->request->getUri(),
            'host' => $this->request->getUri()->getHost(),
            'base_url' => config('App')->baseURL,
            'session_user_id' => session()->get('userId'),
            'session_is_logged_in' => session()->get('isLoggedIn'),
            'has_ci_session_cookie' => $this->request->getCookie(config('Session')->cookieName) !== null,
            'referer' => $this->request->getHeaderLine('Referer'),
        ]);

        try {
            $booking = $this->bookingService->getBookingDetailByCode($bookingCode);

            $this->pdfEndpointLog('info', 'Booking detail loaded.', [
                'booking_code' => $bookingCode,
                'booking_id' => $booking->id ?? null,
                'booking_user_id' => $booking->user_id ?? null,
                'session_user_id' => session()->get('userId'),
                'status' => $booking->status ?? null,
            ]);
            
            // Security check
            if ($booking->user_id != session()->get('userId') && !can('bookings.view_all')) {
                $this->pdfEndpointLog('warn', 'Unauthorized ticket PDF request.', [
                    'booking_code' => $bookingCode,
                    'booking_user_id' => $booking->user_id ?? null,
                    'session_user_id' => session()->get('userId'),
                    'can_view_all' => can('bookings.view_all'),
                ]);

                throw new \Exception("Unauthorized access.");
            }

            $bookingSeats = (new \App\Models\BookingSeatModel())
                ->select('booking_seats.*, seats.seat_number')
                ->join('seats', 'seats.id = booking_seats.seat_id')
                ->where('booking_seats.booking_id', $booking->id)
                ->findAll();

            if (empty($bookingSeats)) {
                $this->pdfEndpointLog('warn', 'No seats found for booking while generating ticket.', [
                    'booking_code' => $bookingCode,
                    'booking_id' => $booking->id ?? null,
                ]);
            }

            $qrService = new \App\Services\QrcodeService();
            $qrCode = $qrService->generateBase64QrCode($bookingCode);

            $seatNumbers = array_map(function($s) { return $s->seat_number; }, $bookingSeats);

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
            
            if ($format === 'pdf') {
                $this->pdfEndpointLog('info', 'Starting PDF render.', [
                    'booking_code' => $bookingCode,
                    'seat_count' => count($seatNumbers),
                    'movie_title' => $booking->movie_title ?? null,
                ]);

                $driver = \App\Services\PrintService::getDriver('pdf');
                $renderer = new \App\Print\Renderer\HtmlTicketRenderer();
                $pdfBytes = $driver->print($dto, $renderer);

                $this->pdfEndpointLog('success', 'PDF rendered successfully.', [
                    'booking_code' => $bookingCode,
                    'pdf_size_bytes' => strlen($pdfBytes),
                ]);
                
                \App\Services\AuditLogService::log(
                    'print_ticket_pdf',
                    'booking',
                    'Downloaded PDF ticket for booking ' . $bookingCode,
                    null, null, 'info',
                    $bookingCode,
                    $booking->transaction_uuid ?? $bookingCode
                );
                
                $this->response->setHeader('Content-Type', 'application/pdf');
                $this->response->setHeader('Content-Disposition', 'attachment; filename="Ticket_' . $bookingCode . '.pdf"');
                $this->response->setHeader('Cache-Control', 'private, max-age=0, must-revalidate');
                $this->response->setBody($pdfBytes);

                $this->pdfEndpointLog('success', 'PDF response headers and body prepared; sending attachment.', [
                    'booking_code' => $bookingCode,
                    'content_type' => 'application/pdf',
                    'filename' => 'Ticket_' . $bookingCode . '.pdf',
                    'pdf_size_bytes' => strlen($pdfBytes),
                ]);

                $this->response->send();
                exit;
            } else {
                $this->pdfEndpointLog('info', 'Rendering HTML ticket preview.', [
                    'booking_code' => $bookingCode,
                    'seat_count' => count($seatNumbers),
                ]);

                $driver = \App\Services\PrintService::getDriver('html');
                $renderer = new \App\Print\Renderer\HtmlTicketRenderer();
                $html = $driver->print($dto, $renderer);
                
                \App\Services\AuditLogService::log(
                    'print_ticket',
                    'booking',
                    'Printed tickets for booking ' . $bookingCode,
                    null, null, 'info',
                    $bookingCode,
                    $booking->transaction_uuid ?? $bookingCode
                );
                
                return $html;
            }
        } catch (\Throwable $e) {
            $this->pdfEndpointLog('error', 'Ticket PDF endpoint failed.', [
                'booking_code' => $bookingCode,
                'format' => $format,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            log_message('error', '[PDF Generation Error] ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()->to(base_url('customer/history'))->with('error', 'Terjadi kesalahan sistem saat memproses tiket Anda. Pastikan ekstensi GD aktif jika Anda mencetak PDF. ' . $e->getMessage());
        }
    }

    private function pdfEndpointLog(string $level, string $message, array $context = []): void
    {
        $context += [
            'raw_http_host' => $_SERVER['HTTP_HOST'] ?? null,
            'raw_request_uri' => $_SERVER['REQUEST_URI'] ?? null,
            'x_forwarded_host' => $_SERVER['HTTP_X_FORWARDED_HOST'] ?? null,
            'x_forwarded_proto' => $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? null,
        ];

        $label = strtoupper($level);
        $line = '[PDF_ENDPOINT][' . $label . '] ' . $message;

        if (!empty($context)) {
            $line .= ' ' . json_encode($context, JSON_UNESCAPED_SLASHES);
        }

        error_log($line);
        @file_put_contents(
            WRITEPATH . 'logs/pdf-endpoint-' . date('Y-m-d') . '.log',
            date('Y-m-d H:i:s') . ' ' . $line . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        $ciLevel = $level === 'warn' ? 'warning' : ($level === 'success' ? 'info' : $level);
        log_message($ciLevel, $line);
    }
}
