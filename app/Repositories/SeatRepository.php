<?php

namespace App\Repositories;

use App\Models\SeatModel;

class SeatRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new SeatModel();
    }

    public function getSeatsByStudio(int $studioId)
    {
        return $this->model->where('studio_id', $studioId)
                           ->orderBy('seat_row', 'ASC')
                           ->orderBy('LENGTH(seat_number)', 'ASC')
                           ->orderBy('seat_number', 'ASC')
                           ->findAll();
    }

    public function countSeatsByStudio(int $studioId): int
    {
        return $this->model->where('studio_id', $studioId)->countAllResults();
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

    public function getPaginatedSeatsWithDetails(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model->select('seats.*, studios.name as studio_name, cinemas.name as cinema_name')
                               ->join('studios', 'studios.id = seats.studio_id')
                               ->join('cinemas', 'cinemas.id = studios.cinema_id');

        if (!empty($filters['cinema_id'])) {
            $builder = $builder->where('cinemas.id', $filters['cinema_id']);
        }
        if (!empty($filters['studio_id'])) {
            $builder = $builder->where('seats.studio_id', $filters['studio_id']);
        }

        return $builder->orderBy('cinemas.name', 'ASC')
                       ->orderBy('studios.name', 'ASC')
                       ->orderBy('seats.seat_row', 'ASC')
                       ->orderBy('LENGTH(seats.seat_number)', 'ASC')
                       ->orderBy('seats.seat_number', 'ASC')
                       ->paginate($perPage, 'default');
    }
}
