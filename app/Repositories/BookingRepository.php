<?php

namespace App\Repositories;

use App\Models\BookingModel;

class BookingRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new BookingModel();
    }

    public function findByBookingCode(string $code)
    {
        return $this->model->where('booking_code', $code)->first();
    }

    public function getUserBookings(int $userId, int $perPage = 10)
    {
        return $this->model->select('bookings.*, movies.title as movie_title, movies.poster, schedules.show_date, schedules.start_time, cinemas.name as cinema_name, studios.name as studio_name')
                           ->join('schedules', 'schedules.id = bookings.schedule_id')
                           ->join('movies', 'movies.id = schedules.movie_id')
                           ->join('studios', 'studios.id = schedules.studio_id')
                           ->join('cinemas', 'cinemas.id = studios.cinema_id')
                           ->where('bookings.user_id', $userId)
                           ->orderBy('bookings.created_at', 'DESC')
                           ->paginate($perPage, 'default');
    }

    public function getBookingWithDetails(string $bookingCode)
    {
        return $this->model->select('bookings.*, users.name as user_name, users.email as user_email, movies.title as movie_title, movies.poster, schedules.show_date, schedules.start_time, schedules.end_time, cinemas.name as cinema_name, studios.name as studio_name, vouchers.code as voucher_code')
                           ->join('users', 'users.id = bookings.user_id')
                           ->join('schedules', 'schedules.id = bookings.schedule_id')
                           ->join('movies', 'movies.id = schedules.movie_id')
                           ->join('studios', 'studios.id = schedules.studio_id')
                           ->join('cinemas', 'cinemas.id = studios.cinema_id')
                           ->join('vouchers', 'vouchers.id = bookings.voucher_id', 'left')
                           ->where('bookings.booking_code', $bookingCode)
                           ->first();
    }
}
