<?php

namespace App\Repositories;

use App\Models\PromotionModel;

class PromotionRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new PromotionModel();
    }

    public function getAllPromotions(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model;

        if (!empty($filters['search'])) {
            $builder = $builder->like('title', $filters['search']);
        }

        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        }

        return $builder->orderBy('id', 'DESC')->paginate($perPage, 'default');
    }

    public function getActivePromotions()
    {
        $now = date('Y-m-d H:i:s');
        return $this->model->where('status', 'active')
                           ->where('start_date <=', $now)
                           ->where('end_date >=', $now)
                           ->orderBy('created_at', 'DESC')
                           ->findAll();
    }
}
