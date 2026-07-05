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
     * Get today's active schedules for POS display.
     *
     * FIX: This method uses $db->table() (raw query builder), so CI4 model
     *      soft-delete auto-injection does NOT apply. Explicit soft-delete guards
     *      added on ALL joined tables (schedules, movies, studios, cinemas).
     */
    public function getTodaySchedules(?int $cinemaId = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('schedules')
            ->select('schedules.*, movies.title as movie_title, movies.poster_url as poster, studios.name as studio_name, cinemas.name as cinema_name, cinemas.id as cinema_id')
            ->join('movies',  'movies.id = schedules.movie_id   AND movies.deleted_at  IS NULL')
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL')
            ->where('schedules.show_date',    date('Y-m-d'))
            ->where('schedules.status',       'active')
            ->where('schedules.deleted_at', null); // EXPLICIT guard on primary table

        if ($cinemaId) {
            $builder->where('cinemas.id', $cinemaId);
        }

        return $builder
            ->orderBy('schedules.start_time', 'ASC')
            ->get()->getResult();
    }

    /**
     * Create a walk-in cash booking directly (no online payment).
     */
    public function createCashBooking(int $cashierId, int $scheduleId, array $seatIds, float $cashReceived): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // 1. Verify Schedule - uses ScheduleRepository which enforces soft-delete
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
                'user_id'         => $cashierId,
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

    /**
     * Get dashboard statistics for POS
     */
    public function getDashboardStats(?int $cinemaId = null): array
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        
        // 1. Today Revenue & Tickets from Bookings
        $builder = $db->table('bookings b')
            ->select('COALESCE(SUM(b.final_amount), 0) as revenue, COALESCE(SUM(b.total_tickets), 0) as tickets')
            ->join('schedules s', 's.id = b.schedule_id')
            ->join('studios st', 'st.id = s.studio_id')
            ->where('b.status', 'paid')
            ->where('DATE(b.created_at)', $today);
            
        if ($cinemaId) {
            $builder->where('st.cinema_id', $cinemaId);
        }
        $bookingStats = $builder->get()->getRow();
        
        // 2. Today Revenue & Orders from Food
        $fBuilder = $db->table('food_orders')
            ->select('COALESCE(SUM(total_amount + delivery_fee), 0) as revenue, COUNT(id) as orders')
            ->whereIn('status', ['paid', 'preparing', 'ready', 'completed'])
            ->where('DATE(created_at)', $today);
            
        if ($cinemaId) {
            $fBuilder->where('cinema_id', $cinemaId);
        }
        $foodStats = $fBuilder->get()->getRow();
        
        // 3. Pending/Preparing Orders
        $pBuilder = $db->table('food_orders')
            ->whereIn('status', ['paid', 'preparing'])
            ->where('DATE(created_at)', $today);
        if ($cinemaId) {
            $pBuilder->where('cinema_id', $cinemaId);
        }
        $pendingOrders = $pBuilder->countAllResults();
        
        // 4. Ready Orders
        $rBuilder = $db->table('food_orders')
            ->where('status', 'ready')
            ->where('DATE(created_at)', $today);
        if ($cinemaId) {
            $rBuilder->where('cinema_id', $cinemaId);
        }
        $readyOrders = $rBuilder->countAllResults();
        
        return [
            'todayRevenue'  => (float)($bookingStats->revenue + $foodStats->revenue),
            'todayTickets'  => (int)$bookingStats->tickets,
            'todayFood'     => (int)$foodStats->orders,
            'pendingOrders' => $pendingOrders,
            'readyOrders'   => $readyOrders,
        ];
    }
}
