<?php

namespace App\Services;

use App\Repositories\SeatRepository;
use App\Repositories\StudioRepository;
use App\Repositories\CinemaRepository;

class SeatService extends BaseService
{
    protected SeatRepository $seatRepo;
    protected StudioRepository $studioRepo;
    protected CinemaRepository $cinemaRepo;

    public function __construct()
    {
        parent::__construct();
        $this->seatRepo   = new SeatRepository();
        $this->studioRepo = new StudioRepository();
        $this->cinemaRepo = new CinemaRepository();
    }

    public function getAllSeats(array $filters = [], int $perPage = 15)
    {
        return $this->seatRepo->getPaginatedSeatsWithDetails($filters, $perPage);
    }

    public function getSeatsByStudio(int $studioId)
    {
        return $this->seatRepo->getSeatsByStudio($studioId);
    }

    public function getAllCinemas()
    {
        return $this->cinemaRepo->getActiveCinemas();
    }

    public function getStudiosByCinema(int $cinemaId)
    {
        return $this->studioRepo->getStudiosByCinema($cinemaId);
    }

    public function getStudio(int $studioId)
    {
        return $this->studioRepo->findById($studioId);
    }

    public function generateSeats(int $studioId, array $rowsConfig): int
    {
        $studio = $this->studioRepo->findById($studioId);
        if (!$studio) {
            throw new \Exception("Studio not found.");
        }

        // Clear existing seats
        $this->seatRepo->clearSeatsByStudio($studioId);

        $seatsToInsert = [];
        $totalCreated = 0;
        
        $now = date('Y-m-d H:i:s');

        // rowsConfig is an array: ['A' => ['cols' => 10, 'type' => 'regular'], ...]
        foreach ($rowsConfig as $row => $config) {
            $cols = (int)$config['cols'];
            $type = $config['type'] ?? 'regular';

            for ($i = 1; $i <= $cols; $i++) {
                $seatsToInsert[] = [
                    'studio_id'   => $studioId,
                    'seat_row'    => $row,
                    'seat_number' => (string)$i,
                    'type'        => $type,
                    'status'      => 'active',
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
                $totalCreated++;
            }
        }

        if (!empty($seatsToInsert)) {
            $this->seatRepo->bulkInsert($seatsToInsert);
        }

        // Update studio capacity to match
        $this->studioRepo->update($studioId, ['capacity' => $totalCreated]);

        return $totalCreated;
    }

    public function toggleSeatStatus(int $seatId, string $status): bool
    {
        return $this->seatRepo->update($seatId, ['status' => $status]);
    }

    public function deleteSeat(int $seatId): bool
    {
        $db = \Config\Database::connect();
        return $db->table('seats')->where('id', $seatId)->delete();
    }

    public function getPager()
    {
        return model(\App\Models\SeatModel::class)->pager;
    }
}
