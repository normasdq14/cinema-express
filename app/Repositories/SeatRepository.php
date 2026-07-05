<?php

namespace App\Repositories;

use App\Models\SeatModel;

class SeatRepository extends ScopedRepository
{
    public function __construct()
    {
        $this->model = new SeatModel();
    }

    public function getSeatsByStudio(int $studioId)
    {
        return $this->model
            ->where('studio_id', $studioId)
            ->orderBy('seat_row', 'ASC')
            ->orderBy('LENGTH(seat_number)', 'ASC')
            ->orderBy('seat_number', 'ASC')
            ->findAll();
    }

    public function countSeatsByStudio(int $studioId): int
    {
        return $this->model->where('studio_id', $studioId)->countAllResults();
    }

    public function generateSeats(int $studioId, int $rows, int $cols)
    {
        $seats = [];
        $alphabet = range('A', 'Z');

        for ($r = 0; $r < $rows; $r++) {
            $rowLetter = $alphabet[$r];
            for ($c = 1; $c <= $cols; $c++) {
                $seats[] = [
                    'studio_id' => $studioId,
                    'seat_row' => $rowLetter,
                    'seat_number' => $rowLetter . $c,
                    'status' => 'available'
                ];
            }
        }

        if (!empty($seats)) {
            $this->model->insertBatch($seats);
        }
    }

    public function getSeatsByIds(array $seatIds)
    {
        if (empty($seatIds)) {
            return [];
        }
        return $this->model->whereIn('id', $seatIds)->findAll();
    }

    public function getSeatsWithScheduleAvailability(int $studioId, int $scheduleId)
    {
        return $this->model->select('seats.*, bs.status as booking_status, bs.booking_id')
            ->join('booking_seats bs', "bs.seat_id = seats.id AND bs.schedule_id = $scheduleId", 'left')
            ->where('seats.studio_id', $studioId)
            ->orderBy('seats.seat_row', 'ASC')
            ->orderBy('LENGTH(seats.seat_number)', 'ASC')
            ->orderBy('seats.seat_number', 'ASC')
            ->findAll();
    }

    protected function applyScopeFilter($builder, int $cinemaId)
    {
        $builder->join('studios as scope_studios', 'scope_studios.id = seats.studio_id', 'inner')
                ->where('scope_studios.cinema_id', $cinemaId);
    }

    public function bulkInsert(array $seatsData): bool
    {
        if (empty($seatsData)) return false;

        $db = \Config\Database::connect();
        return (bool) $db->table($this->model->getTable())->insertBatch($seatsData);
    }

    public function clearSeatsByStudio(int $studioId): bool
    {
        $db = \Config\Database::connect();
        return $db->table($this->model->getTable())->where('studio_id', $studioId)->delete();
    }

    /**
     * Get paginated seats with studio/cinema details for Admin.
     *
     * FIX: Added soft-delete guards on JOINed tables (studios, cinemas) so that
     *      seats linked to soft-deleted studios or cinemas are not shown as if
     *      the parent still exists.
     */
    public function getPaginatedSeatsWithDetails(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model
            ->select('seats.*, studios.name as studio_name, cinemas.name as cinema_name')
            ->join('studios', 'studios.id = seats.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id AND cinemas.deleted_at IS NULL');

        if (!empty($filters['cinema_id'])) {
            $builder = $builder->where('cinemas.id', $filters['cinema_id']);
        }
        if (!empty($filters['studio_id'])) {
            $builder = $builder->where('seats.studio_id', $filters['studio_id']);
        }

        return $builder
            ->orderBy('cinemas.name', 'ASC')
            ->orderBy('studios.name', 'ASC')
            ->orderBy('seats.seat_row', 'ASC')
            ->orderBy('LENGTH(seats.seat_number)', 'ASC')
            ->orderBy('seats.seat_number', 'ASC')
            ->paginate($perPage, 'default');
    }
}
