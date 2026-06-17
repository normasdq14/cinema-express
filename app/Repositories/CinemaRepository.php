<?php

namespace App\Repositories;

use App\Models\CinemaModel;

class CinemaRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new CinemaModel();
    }

    public function getAllCinemas(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model->select('cinemas.*, cities.name as city')
                               ->join('cities', 'cities.id = cinemas.city_id', 'left');

        if (!empty($filters['search'])) {
            $builder = $builder->groupStart()
                ->like('cinemas.name', $filters['search'])
                ->orLike('cities.name', $filters['search'])
                ->groupEnd();
        }

        return $builder->orderBy('cinemas.name', 'ASC')->paginate($perPage, 'default');
    }

    public function getActiveCinemas()
    {
        return $this->model->where('deleted_at IS NULL')->orderBy('name', 'ASC')->findAll();
    }

    public function findById(int $id)
    {
        return $this->model->select('cinemas.*, cities.name as city')
                           ->join('cities', 'cities.id = cinemas.city_id', 'left')
                           ->find($id);
    }
}
