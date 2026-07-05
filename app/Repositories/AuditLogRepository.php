<?php

namespace App\Repositories;

use App\Models\AuditLogModel;

class AuditLogRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new AuditLogModel();
    }

    public function getAllLogs(array $filters = [], int $perPage = 20)
    {
        $builder = $this->model;

        if (!empty($filters['search'])) {
            $builder = $builder->groupStart()
                ->like('description', $filters['search'])
                ->orLike('user_name', $filters['search'])
                ->orLike('module', $filters['search'])
                ->groupEnd();
        }

        if (!empty($filters['module'])) {
            $builder = $builder->where('module', $filters['module']);
        }

        if (!empty($filters['action'])) {
            $builder = $builder->where('action', $filters['action']);
        }

        if (!empty($filters['user_id'])) {
            $builder = $builder->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['date_from'])) {
            $builder = $builder->where('DATE(created_at) >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $builder = $builder->where('DATE(created_at) <=', $filters['date_to']);
        }

        if (isset($filters['cinema_id'])) {
            $builder = $builder->where('cinema_id', $filters['cinema_id']);
        }

        return $builder->orderBy('id', 'DESC')->paginate($perPage, 'default');
    }

    public function getDistinctModules(): array
    {
        return $this->model->distinct()->select('module')->orderBy('module', 'ASC')->findAll();
    }

    public function getDistinctActions(): array
    {
        return $this->model->distinct()->select('action')->orderBy('action', 'ASC')->findAll();
    }
}
