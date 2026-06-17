<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Repositories\BookingSeatRepository;
use App\Repositories\ScheduleRepository;
use App\Repositories\SeatRepository;

class CashierService extends BaseService
{
    protected BookingRepository $bookingRepo;
    protected BookingSeatRepository $bookingSeatRepo;
    protected ScheduleRepository $scheduleRepo;
    protected SeatRepository $seatRepo;

    public function __construct()
    {
        parent::__construct();
        $this->bookingRepo     = new BookingRepository();
        $this->bookingSeatRepo = new BookingSeatRepository();
        $this->scheduleRepo    = new ScheduleRepository();
        $this->seatRepo        = new SeatRepository();
    }

    /**
     * Get today's active schedules for POS display
     */
    public function getTodaySchedules(?int $cinemaId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('schedules')
            ->select('schedules.*, movies.title as movie_title, movies.poster_url as poster, studios.name as studio_name, cinemas.name as cinema_name, cinemas.id as cinema_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('studios', 'studios.id = schedules.studio_id')
            ->join('cinemas', 'cinemas.id = studios.cinema_id')
            ->where('schedules.show_date', date('Y-m-d'))
            ->where('schedules.deleted_at IS NULL');

        if ($cinemaId) {
            $builder->where('cinemas.id', $cinemaId);
        }

        return $builder->orderBy('schedules.start_time', 'ASC')
                       ->get()->getResult();
    }

    /**
     * Create a walk-in cash booking directly (no online payment)
     */
    public function createCashBooking(int $cashierId, int $scheduleId, array $seatIds, float $cashReceived): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // 1. Verify Schedule
            $schedule = $this->scheduleRepo->findById($scheduleId);
            if (!$schedule) {
                throw new \Exception("Schedule is not available.");
            }

            // 2. Verify Seats are available
            $bookedSeatIds = $this->bookingSeatRepo->getBookedSeatIdsForSchedule($scheduleId);
            foreach ($seatIds as $sId) {
                if (in_array($sId, $bookedSeatIds)) {
                    throw new \Exception("Seat already booked. Please refresh and try again.");
                }
            }

            // 3. Calculate
            $totalTickets = count($seatIds);
            $ticketPrice  = $schedule->price;
            $totalPrice   = $totalTickets * $ticketPrice;

            if ($cashReceived < $totalPrice) {
                throw new \Exception("Insufficient cash. Required: Rp " . number_format($totalPrice, 0, ',', '.'));
            }

            $change = $cashReceived - $totalPrice;

            // 4. Generate Booking Code (POS prefix)
            $bookingCode = 'POS-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

            // 5. Insert Booking (immediately paid)
            $bookingId = $this->bookingRepo->create([
                'user_id'         => $cashierId, // linked to cashier user
                'schedule_id'     => $scheduleId,
                'voucher_id'      => null,
                'booking_code'    => $bookingCode,
                'total_tickets'   => $totalTickets,
                'total_price'     => $totalPrice,
                'discount_amount' => 0,
                'final_amount'    => $totalPrice,
                'total_amount'    => $totalPrice,
                'status'          => 'paid',
            ]);

            // 6. Insert Booking Seats
            $bookingSeatsData = [];
            $now = date('Y-m-d H:i:s');
            foreach ($seatIds as $sId) {
                $bookingSeatsData[] = [
                    'booking_id' => $bookingId,
                    'seat_id'    => $sId,
                    'price'      => $ticketPrice,
                    'created_at' => $now,
                ];
            }
            $this->bookingSeatRepo->bulkInsert($bookingSeatsData);

            if ($db->transStatus() === false) {
                $db->transRollback();
                throw new \Exception("Failed to save booking.");
            }

            $db->transCommit();

            return [
                'booking_code'  => $bookingCode,
                'total_price'   => $totalPrice,
                'cash_received' => $cashReceived,
                'change'        => $change,
            ];

        } catch (\Exception $e) {
            $db->transRollback();
            throw $e;
        }
    }
}
