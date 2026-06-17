<?php

namespace App\Repositories\Interfaces;

interface BaseRepositoryInterface
{
    public function findAll(array $filters = [], int $limit = 0, int $offset = 0);
    public function findById(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
    public function softDelete(int $id);
}
