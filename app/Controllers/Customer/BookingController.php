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
            log_message('error', 'Seat Selection Error: ' . $e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function checkout()
    {
        $scheduleId = $this->request->getPost('schedule_id');
        $seatIdsStr = $this->request->getPost('selected_seats'); // e.g. "12,13,14"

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

            return view('customer/booking/checkout', [
                'title'         => 'Checkout',
                'schedule'      => $schedule,
                'selectedSeats' => $selectedSeatsDetail,
                'totalTickets'  => count($selectedSeatsDetail),
                'totalPrice'    => count($selectedSeatsDetail) * $schedule->price,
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

        if (!$scheduleId || empty($seatIds)) {
            return redirect()->back()->with('error', 'Invalid checkout data.');
        }

        try {
            $bookingCode = $this->bookingService->createBooking(
                $userId, 
                (int)$scheduleId, 
                $seatIds, 
                $voucherCode
            );
            
            // Redirect to success/payment page
            return redirect()->to(base_url('customer/booking/payment/' . $bookingCode))->with('success', 'Booking created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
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

            // Generate Snap Token
            $midtransService = new \App\Services\MidtransService();
            $snapToken = null;
            if ($booking->status === 'pending') {
                $snapToken = $midtransService->generateSnapToken($booking);
            }

            return view('customer/booking/payment', [
                'title'       => 'Payment - ' . $bookingCode,
                'booking'     => $booking,
                'snapToken'   => $snapToken,
                'clientKey'   => $midtransService->getClientKey(),
                'isProduction'=> $midtransService->getEnvironmentStatus(),
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('customer/history'))->with('error', $e->getMessage());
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

    // API Endpoint for Voucher Check
    public function apiCheckVoucher()
    {
        $code = $this->request->getPost('code');
        $amount = (float) $this->request->getPost('amount');

        $voucherService = new VoucherService();
        try {
            $result = $voucherService->checkVoucherValidity($code, $amount);
            return $this->response->setJSON([
                'success' => true,
                'data'    => $result
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $e->getMessage()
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
            return view('customer/booking/invoice', [
                'title'   => 'Booking Success - ' . $bookingCode,
                'booking' => $booking,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('customer/history'))->with('error', $e->getMessage());
        }
    }
}
