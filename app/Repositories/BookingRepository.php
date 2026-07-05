<?php

namespace App\Repositories;

use App\Models\BookingModel;

class BookingRepository extends ScopedRepository
{
    public function __construct()
    {
        $this->model = new BookingModel();
    }

    public function findByBookingCode(string $code)
    {
        return $this->model->where('booking_code', $code)->first();
    }

    /**
     * Get booking history for a specific user.
     *
     * FIX 1: Changed INNER JOIN to LEFT JOIN for schedules/movies/studios/cinemas so
     *         that existing tickets are NOT lost from history if an Admin soft-deletes
     *         a schedule or movie after the booking was made.
     * FIX 2: The primary table (bookings) is already guarded by CI4 auto soft-delete.
     *         We don't filter by schedules.deleted_at here intentionally — the booking
     *         record is valid historical data and must remain visible to the user.
     */
    public function getUserBookings(int $userId, int $perPage = 10)
    {
        return $this->model
            ->select('bookings.*, movies.title as movie_title, movies.poster_url as poster, schedules.show_date, schedules.start_time, cinemas.name as cinema_name, studios.name as studio_name')
            ->join('schedules', 'schedules.id = bookings.schedule_id', 'left')
            ->join('movies',    'movies.id = schedules.movie_id',      'left')
            ->join('studios',   'studios.id = schedules.studio_id',    'left')
            ->join('cinemas',   'cinemas.id = studios.cinema_id',      'left')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.created_at', 'DESC')
            ->paginate($perPage, 'default');
    }

    /**
     * Get full booking detail by booking code (used in payment, invoice, receipt).
     *
     * FIX: Changed schedules/movies/studios/cinemas joins to LEFT JOIN so that
     *      the invoice page does not break if Admin later soft-deletes the schedule
     *      or movie. Booking + seat data must always remain accessible.
     */
    public function getBookingWithDetails(string $bookingCode)
    {
        return $this->model
            ->select('bookings.*, users.name as user_name, users.email as user_email, movies.title as movie_title, movies.poster_url as poster, schedules.show_date, schedules.start_time, schedules.end_time, cinemas.name as cinema_name, studios.name as studio_name, vouchers.code as voucher_code')
            ->join('users',     'users.id = bookings.user_id',         'left')
            ->join('schedules', 'schedules.id = bookings.schedule_id', 'left')
            ->join('movies',    'movies.id = schedules.movie_id',      'left')
            ->join('studios',   'studios.id = schedules.studio_id',    'left')
            ->join('cinemas',   'cinemas.id = studios.cinema_id',      'left')
            ->join('vouchers',  'vouchers.id = bookings.voucher_id',   'left')
            ->where('bookings.booking_code', $bookingCode)
            ->first();
    }

    /**
     * Get all bookings for Admin panel with search and filters.
     */
    public function getAllBookingsWithFilters(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model
            ->select('bookings.*, users.name as user_name, users.email as user_email, movies.title as movie_title, schedules.show_date, schedules.start_time, cinemas.name as cinema_name, studios.name as studio_name')
            ->join('users',     'users.id = bookings.user_id',         'left')
            ->join('schedules', 'schedules.id = bookings.schedule_id', 'left')
            ->join('movies',    'movies.id = schedules.movie_id',      'left')
            ->join('studios',   'studios.id = schedules.studio_id',    'left')
            ->join('cinemas',   'cinemas.id = studios.cinema_id',      'left');

        if (!empty($filters['search'])) {
            $builder->groupStart()
                    ->like('bookings.booking_code', $filters['search'])
                    ->orLike('users.name', $filters['search'])
                    ->orLike('users.email', $filters['search'])
                    ->orLike('movies.title', $filters['search'])
                    ->groupEnd();
        }

        if (!empty($filters['status'])) {
            $builder->where('bookings.status', $filters['status']);
        }

        if (!empty($filters['date'])) {
            $builder->where('schedules.show_date', $filters['date']);
        }

        return $builder->orderBy('bookings.created_at', 'DESC')
                       ->paginate($perPage, 'default');
    }

    /**
     * Override base scoped repository filter because bookings don't have cinema_id directly.
     */
    protected function applyScopeFilter($builder, int $cinemaId)
    {
        $builder->join('schedules as scope_schedules', 'scope_schedules.id = bookings.schedule_id', 'inner')
                ->join('studios as scope_studios', 'scope_studios.id = scope_schedules.studio_id', 'inner')
                ->where('scope_studios.cinema_id', $cinemaId);
    }
}
