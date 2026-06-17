<?php

namespace App\Repositories;

use App\Models\VoucherModel;

class VoucherRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new VoucherModel();
    }

    public function getAllVouchers(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model;

        if (!empty($filters['search'])) {
            $builder = $builder->like('code', $filters['search']);
        }

        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        }

        return $builder->orderBy('id', 'DESC')->paginate($perPage, 'default');
    }

    public function findByCode(string $code)
    {
        return $this->model->where('code', strtoupper($code))->first();
    }

    public function incrementUsage(int $id): bool
    {
        $db = \Config\Database::connect();
        return $db->table($this->model->getTable())
                  ->where('id', $id)
                  ->set('used_count', 'used_count + 1', false)
                  ->update();
    }
}
