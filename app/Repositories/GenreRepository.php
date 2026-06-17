<?php

namespace App\Repositories;

use App\Models\GenreModel;

class GenreRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new GenreModel();
    }

    public function findByName(string $name)
    {
        return $this->model->where('name', $name)->first();
    }
}
