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

    public function createBooking(int $userId, int $scheduleId, array $seatIds, ?string $voucherCode = null, ?string $transactionUuid = null): string
    {
        $db = \Config\Database::connect();
        
        $db->transException(true);
        $db->transStart();

        try {
            // 1. Verify Schedule with Pessimistic Locking (FOR UPDATE)
            // This ensures no other transaction can book seats for this schedule simultaneously
            $query = $db->query("SELECT id, status, price, movie_id, show_date, start_time, end_time FROM schedules WHERE id = ? FOR UPDATE", [$scheduleId]);
            $schedule = $query->getRow();
            
            if (!$schedule || $schedule->status !== 'active') {
                throw new \Exception("Schedule is not available.");
            }

            // Prevent booking schedules that have already passed their end time
            $scheduleEndDateTime = $schedule->show_date . ' ' . $schedule->end_time;
            if (strtotime($schedule->end_time) < strtotime($schedule->start_time)) {
                // Crosses midnight, so end time is on the next day
                $scheduleEndDateTime = date('Y-m-d', strtotime($schedule->show_date . ' +1 day')) . ' ' . $schedule->end_time;
            }
            
            if (strtotime($scheduleEndDateTime) <= time()) {
                throw new \Exception("This schedule has already finished.");
            }

            // 2. Verify Seats availability & Apply Pessimistic Locking
            $seatIdsStr = implode(',', array_map('intval', $seatIds));
            $lockedSeats = $db->query("SELECT id FROM seats WHERE id IN ($seatIdsStr) FOR UPDATE")->getResult();
            
            if (count($lockedSeats) !== count($seatIds)) {
                throw new \Exception("One or more selected seats are invalid.");
            }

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

            // 4. Apply Voucher if provided (full server-side validation — cannot be bypassed)
            if (!empty($voucherCode)) {
                $voucherService = new VoucherService();
                
                // Resolve movieId for movie-restriction validation
                $movie = (new \App\Repositories\MovieRepository())->findById($schedule->movie_id);
                $movieId = $movie ? (int)$movie->id : null;

                // This runs ALL validations: date, global quota, per-user, first booking, valid days, movie
                $validity = $voucherService->checkVoucherValidity($voucherCode, $totalPrice, $userId, $movieId);
                
                $discount  = $validity['discount_amount'];
                $voucherId = $validity['voucher']->id;
            }

            $finalAmount = max(0, $totalPrice - $discount);

            // 5. Generate Booking Code
            $bookingCode = 'BKS-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));

            // 6. Insert Booking
            $bookingData = [
                'transaction_uuid'=> $transactionUuid,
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
            ];
            $bookingId = $this->bookingRepo->create($bookingData);

            // 7. Record Voucher Usage in voucher_usages table
            if ($voucherId !== null) {
                $this->voucherRepo->recordUsage(
                    (int) $voucherId,
                    (int) $userId,
                    (int) $bookingId,
                    (float) $discount
                );
            }

            // 8. Insert Booking Seats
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

            // 9. Dispatch Notification
            $notifService = new \App\Services\NotificationService();
            $movie = (new \App\Repositories\MovieRepository())->findById($schedule->movie_id);
            $movieTitle = $movie ? $movie->title : 'Film';
            $notifService->dispatch(
                'database',
                'Pesanan Berhasil Dibuat',
                "Pesanan tiket $bookingCode untuk film $movieTitle berhasil dibuat. Silakan lakukan pembayaran sebelum waktu habis.",
                'info',
                'normal',
                $userId,
                null, null, null,
                $transactionUuid
            );

            $db->transComplete();

            return $bookingCode;

        } catch (\Exception $e) {
            if ($db->transStatus() === false) {
                $db->transRollback();
            }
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
        $bookings = $this->bookingRepo->getUserBookings($userId, $perPage);
        
        // Fetch seats for each booking to display in history
        foreach ($bookings as $booking) {
            $booking->seats = $this->bookingSeatRepo->getSeatsForBooking($booking->id);
        }
        
        return $bookings;
    }

    public function getAllBookings(array $filters = [], int $perPage = 15)
    {
        return $this->bookingRepo->getAllBookingsWithFilters($filters, $perPage);
    }

    public function getBookingDetailById(int $id)
    {
        $booking = $this->bookingRepo->findById($id);
        if (!$booking) throw new \Exception("Booking not found.");
        return $this->getBookingDetailByCode($booking->booking_code);
    }

    public function updateStatus(int $id, string $newStatus, int $adminId): bool
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $booking = $this->bookingRepo->findById($id);
            if (!$booking) {
                throw new \Exception("Booking not found.");
            }

            $oldStatus = $booking->status;
            if ($oldStatus === $newStatus) {
                $db->transRollback();
                return true;
            }

            $this->bookingRepo->update($id, ['status' => $newStatus]);

            // Add Audit Log
            $db->table('audit_logs')->insert([
                'user_id'    => $adminId,
                'action'     => 'update_status',
                'module'     => 'bookings',
                'record_id'  => $id,
                'old_values' => json_encode(['status' => $oldStatus]),
                'new_values' => json_encode(['status' => $newStatus]),
                'ip_address' => request()->getIPAddress(),
                'user_agent' => request()->getUserAgent()->getAgentString(),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($db->transStatus() === false) {
                $db->transRollback();
                throw new \Exception("Failed to update status.");
            }

            // Dispatch Notification for Status Update
            $notifService = new \App\Services\NotificationService();
            $notifTitle = 'Status Pesanan Diperbarui';
            $notifMessage = "Status pesanan tiket Anda ({$booking->booking_code}) telah berubah menjadi " . strtoupper($newStatus) . ".";
            $notifType = 'info';

            if ($newStatus === 'paid') {
                $notifTitle = 'Pembayaran Berhasil! 🎉';
                $notifMessage = "Hore! Pembayaran tiket {$booking->booking_code} berhasil dikonfirmasi. Tiket siap digunakan.";
                $notifType = 'success';
            } elseif (in_array($newStatus, ['cancelled', 'rejected', 'expired'])) {
                $notifTitle = 'Pesanan Dibatalkan';
                $notifType = 'danger';
            }

            $notifService->dispatch(
                'database',
                $notifTitle,
                $notifMessage,
                $notifType,
                'normal',
                $booking->user_id
            );

            $db->transCommit();
            return true;

        } catch (\Exception $e) {
            $db->transRollback();
            throw $e;
        }
    }
    
    public function getPager()
    {
        return model(\App\Models\BookingModel::class)->pager;
    }
}
