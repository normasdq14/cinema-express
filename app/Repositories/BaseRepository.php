<?php

namespace App\Repositories;

use App\Repositories\Interfaces\BaseRepositoryInterface;
use CodeIgniter\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    protected Model $model;

    public function findAll(array $filters = [], int $limit = 0, int $offset = 0)
    {
        $query = $this->model;
        
        foreach ($filters as $field => $value) {
            if ($value !== null && $value !== '') {
                $query = $query->where($field, $value);
            }
        }
        
        if ($limit > 0) {
            return $query->findAll($limit, $offset);
        }
        
        return $query->findAll();
    }

    public function findById(int $id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        $this->model->insert($data);
        return $this->model->getInsertID();
    }

    public function update(int $id, array $data)
    {
        return $this->model->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->model->delete($id, true); // true for hard delete
    }

    public function softDelete(int $id)
    {
        return $this->model->delete($id); // soft delete if enabled in model
    }

    public function getPager()
    {
        return $this->model->pager;
    }
}
