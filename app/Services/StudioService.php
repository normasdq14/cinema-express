<?php

namespace App\Services;

use App\Repositories\StudioRepository;
use App\Repositories\CinemaRepository;

class StudioService extends BaseService
{
    protected StudioRepository $studioRepo;
    protected CinemaRepository $cinemaRepo;

    public function __construct()
    {
        parent::__construct();
        $this->studioRepo = new StudioRepository();
        $this->cinemaRepo = new CinemaRepository();
    }

    public function getAllStudios(array $filters = [], int $perPage = 15)
    {
        return $this->studioRepo->getAllStudiosWithCinema($filters, $perPage);
    }

    public function getStudioDetail(int $id)
    {
        $studio = $this->studioRepo->findById($id);
        if (!$studio) {
            throw new \Exception('Studio not found.');
        }
        return $studio;
    }

    public function getAllCinemas()
    {
        return $this->cinemaRepo->getActiveCinemas();
    }

    public function createStudio(array $data): int
    {
        $studioId = $this->studioRepo->create([
            'cinema_id' => $data['cinema_id'],
            'name'      => $data['name'],
            'type'      => $data['type'],
            'capacity'  => $data['capacity'],
        ]);

        // Auto-Generate Seats Layout (Default: 10 per row)
        $capacity = (int) $data['capacity'];
        $seatsPerRow = 10;
        
        $fullRows = floor($capacity / $seatsPerRow);
        $remainder = $capacity % $seatsPerRow;
        
        $rowsConfig = [];
        $currentRowChar = 'A';
        
        for ($i = 0; $i < $fullRows; $i++) {
            $rowsConfig[$currentRowChar] = [
                'cols' => $seatsPerRow,
                'type' => 'regular'
            ];
            $currentRowChar++;
        }
        
        if ($remainder > 0) {
            $rowsConfig[$currentRowChar] = [
                'cols' => $remainder,
                'type' => 'regular'
            ];
        }
        
        if (!empty($rowsConfig)) {
            $seatService = new SeatService();
            $seatService->generateSeats($studioId, $rowsConfig);
        }

        return $studioId;
    }

    public function updateStudio(int $id, array $data): bool
    {
        return $this->studioRepo->update($id, [
            'cinema_id' => $data['cinema_id'],
            'name'      => $data['name'],
            'type'      => $data['type'],
            'capacity'  => $data['capacity'],
        ]);
    }

    public function deleteStudio(int $id): bool
    {
        return (bool) $this->studioRepo->softDelete($id);
    }

    public function getPager()
    {
        return model(\App\Models\StudioModel::class)->pager;
    }
}
