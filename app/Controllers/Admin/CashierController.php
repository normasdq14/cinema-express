<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\CashierService;
use App\Services\BookingService;
use App\Services\QrcodeService;

class CashierController extends BaseController
{
    protected CashierService $cashierService;

    public function __construct()
    {
        $this->cashierService = new CashierService();
    }

    /**
     * Main POS Screen
     */
    public function index()
    {
        $cinemaId = $this->request->getGet('cinema_id');
        $schedules = $this->cashierService->getTodaySchedules($cinemaId ? (int) $cinemaId : null);

        // Get cinema list for filter
        $cinemas = (new \App\Repositories\CinemaRepository())->getActiveCinemas();

        return view('admin/cashier/index', [
            'title'     => 'Cashier POS',
            'schedules' => $schedules,
            'cinemas'   => $cinemas,
            'cinemaId'  => $cinemaId,
        ]);
    }

    /**
     * Seat Selection (AJAX - returns partial view)
     */
    public function seatSelection($scheduleId)
    {
        $bookingService = new BookingService();
        $data = $bookingService->getScheduleWithBookedSeats((int) $scheduleId);

        return view('admin/cashier/seat_partial', [
            'schedule' => $data['schedule'],
            'seatMap'  => $data['seatMap'],
        ]);
    }

    /**
     * Process Cash Payment (AJAX)
     */
    public function processPayment()
    {
        $scheduleId   = (int) $this->request->getPost('schedule_id');
        $seatIds      = $this->request->getPost('seat_ids'); // array
        $cashReceived = (float) $this->request->getPost('cash_received');
        $cashierId    = session()->get('userId');

        if (!$scheduleId || empty($seatIds)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid data.']);
        }

        try {
            $result = $this->cashierService->createCashBooking($cashierId, $scheduleId, $seatIds, $cashReceived);
            return $this->response->setJSON(['success' => true, 'data' => $result]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Print Receipt / E-Ticket
     */
    public function receipt($bookingCode)
    {
        try {
            $bookingService = new BookingService();
            $booking = $bookingService->getBookingDetailByCode($bookingCode);

            $qrService = new QrcodeService();
            $qrCode = $qrService->generateBase64QrCode($bookingCode);

            return view('admin/cashier/receipt', [
                'title'   => 'Receipt',
                'booking' => $booking,
                'qrCode'  => $qrCode,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/cashier'))->with('error', $e->getMessage());
        }
    }
}
