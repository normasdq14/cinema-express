<?php

namespace App\Repositories;

use App\Models\BookingSeatModel;

class BookingSeatRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new BookingSeatModel();
    }

    public function getBookedSeatIdsForSchedule(int $scheduleId): array
    {
        // Find all active/paid bookings for a specific schedule
        $db = \Config\Database::connect();
        $builder = $db->table('booking_seats');
        $builder->select('booking_seats.seat_id');
        $builder->join('bookings', 'bookings.id = booking_seats.booking_id');
        $builder->where('bookings.schedule_id', $scheduleId);
        // Exclude cancelled, expired, or rejected bookings
        $builder->whereNotIn('bookings.status', ['cancelled', 'expired', 'rejected']);
        $builder->where('bookings.deleted_at', null);
        
        $results = $builder->get()->getResult();
        return array_column($results, 'seat_id');
    }

    public function getSeatsForBooking(int $bookingId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('booking_seats');
        $builder->select('booking_seats.*, seats.seat_row, seats.seat_number, seats.type');
        $builder->join('seats', 'seats.id = booking_seats.seat_id');
        $builder->where('booking_seats.booking_id', $bookingId);
        
        return $builder->get()->getResult();
    }

    public function bulkInsert(array $data): bool
    {
        if (empty($data)) return false;
        $db = \Config\Database::connect();
        return (bool) $db->table($this->model->getTable())->insertBatch($data);
    }
}
