<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Repositories\BookingSeatRepository;
use App\Repositories\ScheduleRepository;
use App\Repositories\SeatRepository;
use App\Repositories\VoucherRepository;

class BookingService extends BaseService
{
    protected BookingRepository $bookingRepo;
    protected BookingSeatRepository $bookingSeatRepo;
    protected ScheduleRepository $scheduleRepo;
    protected SeatRepository $seatRepo;
    protected VoucherRepository $voucherRepo;

    public function __construct()
    {
        parent::__construct();
        $this->bookingRepo     = new BookingRepository();
        $this->bookingSeatRepo = new BookingSeatRepository();
        $this->scheduleRepo    = new ScheduleRepository();
        $this->seatRepo        = new SeatRepository();
        $this->voucherRepo     = new VoucherRepository();
    }

    public function getScheduleWithBookedSeats(int $scheduleId)
    {
        $schedule = $this->scheduleRepo->findById($scheduleId);
        if (!$schedule) {
            throw new \Exception("Schedule not found.");
        }

        // Get all seats for the studio
        $allSeats = $this->seatRepo->getSeatsByStudio($schedule->studio_id);
        
        // Get booked seat IDs
        $bookedSeatIds = $this->bookingSeatRepo->getBookedSeatIdsForSchedule($scheduleId);

        // Map seats to a structure easy for frontend rendering
        $seatMap = [];
        foreach ($allSeats as $seat) {
            $seat->is_booked = in_array($seat->id, $bookedSeatIds);
            $seatMap[$seat->seat_row][] = $seat;
        }

        $schedule->movie = (new \App\Repositories\MovieRepository())->findById($schedule->movie_id);
        $schedule->studio = (new \App\Repositories\StudioRepository())->findById($schedule->studio_id);
        if($schedule->studio) {
             $schedule->cinema = (new \App\Repositories\CinemaRepository())->findById($schedule->studio->cinema_id);
        }

        return [
            'schedule' => $schedule,
            'seatMap'  => $seatMap,
        ];
    }

    public function getSelectedSeatsDetail(array $seatIds)
    {
        if (empty($seatIds)) return [];
        
        $db = \Config\Database::connect();
        return $db->table('seats')->whereIn('id', $seatIds)->get()->getResult();
    }

    public function createBooking(int $userId, int $scheduleId, array $seatIds, ?string $voucherCode = null): string
    {
        $db = \Config\Database::connect();
        
        // Start Transaction to ensure atomicity
        $db->transBegin();

        try {
            // 1. Verify Schedule
            $schedule = $this->scheduleRepo->findById($scheduleId);
            if (!$schedule || $schedule->status !== 'active') {
                throw new \Exception("Schedule is not available.");
            }

            // 2. Verify Seats availability
            $bookedSeatIds = $this->bookingSeatRepo->getBookedSeatIdsForSchedule($scheduleId);
            foreach ($seatIds as $sId) {
                if (in_array($sId, $bookedSeatIds)) {
                    throw new \Exception("One or more selected seats are already booked.");
                }
            }

            // 3. Calculate Prices
            $totalTickets = count($seatIds);
            $ticketPrice  = $schedule->price;
            $totalPrice   = $totalTickets * $ticketPrice;
            $discount     = 0;
            $voucherId    = null;

            // 4. Apply Voucher if provided
            if (!empty($voucherCode)) {
                $voucherService = new VoucherService(); // reuse logic
                $validity = $voucherService->checkVoucherValidity($voucherCode, $totalPrice);
                
                $discount  = $validity['discount_amount'];
                $voucherId = $validity['voucher']->id;

                // Increment voucher usage
                $this->voucherRepo->incrementUsage($voucherId);
            }

            $finalAmount = max(0, $totalPrice - $discount);

            // 5. Generate Booking Code
            $bookingCode = 'BKS-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

            // 6. Insert Booking
            $bookingId = $this->bookingRepo->create([
                'user_id'         => $userId,
                'schedule_id'     => $scheduleId,
                'voucher_id'      => $voucherId,
                'booking_code'    => $bookingCode,
                'total_tickets'   => $totalTickets,
                'total_price'     => $totalPrice,
                'discount_amount' => $discount,
                'final_amount'    => $finalAmount,
                'total_amount'    => $finalAmount,
                'status'          => 'pending',
            ]);

            // 7. Insert Booking Seats
            $bookingSeatsData = [];
            $now = date('Y-m-d H:i:s');
            foreach ($seatIds as $sId) {
                $bookingSeatsData[] = [
                    'booking_id' => $bookingId,
                    'seat_id'    => $sId,
                    'price'      => $ticketPrice,
                    'created_at' => $now
                ];
            }
            $this->bookingSeatRepo->bulkInsert($bookingSeatsData);

            // Commit Transaction
            if ($db->transStatus() === false) {
                $db->transRollback();
                throw new \Exception("Failed to save booking data.");
            } else {
                $db->transCommit();
                return $bookingCode;
            }

        } catch (\Exception $e) {
            $db->transRollback();
            throw $e;
        }
    }

    public function getBookingDetailByCode(string $code)
    {
        $booking = $this->bookingRepo->getBookingWithDetails($code);
        if (!$booking) throw new \Exception("Booking not found.");
        
        $booking->seats = $this->bookingSeatRepo->getSeatsForBooking($booking->id);
        
        return $booking;
    }

    public function getUserHistory(int $userId, int $perPage = 10)
    {
        return $this->bookingRepo->getUserBookings($userId, $perPage);
    }
    
    public function getPager()
    {
        return model(\App\Models\BookingModel::class)->pager;
    }
}
