<?php

namespace App\Repositories;

use App\Models\ScheduleModel;

class ScheduleRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new ScheduleModel();
    }

    public function getAllSchedulesWithDetails(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model->select('schedules.*, movies.title as movie_title, studios.name as studio_name, cinemas.name as cinema_name, cinemas.id as cinema_id')
                               ->join('movies', 'movies.id = schedules.movie_id')
                               ->join('studios', 'studios.id = schedules.studio_id')
                               ->join('cinemas', 'cinemas.id = studios.cinema_id');

        if (!empty($filters['movie_id'])) {
            $builder = $builder->where('schedules.movie_id', $filters['movie_id']);
        }
        
        if (!empty($filters['cinema_id'])) {
            $builder = $builder->where('cinemas.id', $filters['cinema_id']);
        }

        if (!empty($filters['date'])) {
            $builder = $builder->where('schedules.show_date', $filters['date']);
        }

        return $builder->orderBy('schedules.show_date', 'DESC')
                       ->orderBy('schedules.start_time', 'DESC')
                       ->paginate($perPage, 'default');
    }
    
    // For front-end user schedule lookup
    public function getActiveSchedulesByMovieAndDate(int $movieId, string $date)
    {
        return $this->model->select('schedules.*, studios.name as studio_name, studios.type as studio_type, cinemas.name as cinema_name, cinemas.id as cinema_id')
                           ->join('studios', 'studios.id = schedules.studio_id')
                           ->join('cinemas', 'cinemas.id = studios.cinema_id')
                           ->where('schedules.movie_id', $movieId)
                           ->where('schedules.show_date', $date)
                           ->where('schedules.status', 'active')
                           ->orderBy('cinemas.name', 'ASC')
                           ->orderBy('schedules.start_time', 'ASC')
                           ->findAll();
    }
}
