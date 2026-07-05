<?php

namespace App\Repositories;

use App\Models\StudioModel;

class StudioRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new StudioModel();
    }

    public function getAllStudiosWithCinema(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model->select('studios.*, cinemas.name as cinema_name')
                               ->join('cinemas', 'cinemas.id = studios.cinema_id', 'left');

        if (!empty($filters['search'])) {
            $builder = $builder->like('studios.name', $filters['search']);
        }

        if (!empty($filters['cinema_id'])) {
            $builder = $builder->where('studios.cinema_id', $filters['cinema_id']);
        }

        if (!empty($filters['type'])) {
            $builder = $builder->where('studios.type', $filters['type']);
        }

        return $builder->orderBy('cinemas.name', 'ASC')
                       ->orderBy('studios.name', 'ASC')
                       ->paginate($perPage, 'default');
    }

    public function getStudiosByCinema(int $cinemaId)
    {
        return $this->model->where('cinema_id', $cinemaId)->orderBy('name', 'ASC')->findAll();
    }
}
