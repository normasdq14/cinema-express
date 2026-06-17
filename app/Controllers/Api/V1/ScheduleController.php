<?php

namespace App\Controllers\Api\V1;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ScheduleModel;

class ScheduleController extends ResourceController
{
    protected $modelName = 'App\Models\ScheduleModel';
    protected $format    = 'json';

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        // Cache this endpoint for 30 seconds due to high traffic reads
        $this->cachePage(30);

        $movieId  = $this->request->getGet('movie_id');
        $cinemaId = $this->request->getGet('cinema_id');
        $date     = $this->request->getGet('date') ?? date('Y-m-d');

        $builder = $this->model->select('schedules.id, schedules.movie_id, schedules.show_date, schedules.start_time, schedules.end_time, schedules.price, studios.name as studio_name, studios.type as studio_type, cinemas.name as cinema_name')
            ->join('studios', 'studios.id = schedules.studio_id')
            ->join('cinemas', 'cinemas.id = studios.cinema_id')
            ->where('schedules.status', 'active')
            ->where('schedules.show_date >=', date('Y-m-d'));

        if ($movieId) {
            $builder->where('schedules.movie_id', $movieId);
        }
        
        if ($cinemaId) {
            $builder->where('cinemas.id', $cinemaId);
        }

        if ($date) {
            $builder->where('schedules.show_date', $date);
        }

        $schedules = $builder->orderBy('schedules.show_date', 'ASC')
                             ->orderBy('schedules.start_time', 'ASC')
                             ->findAll();

        return $this->respond([
            'status'  => 200,
            'message' => 'Schedules retrieved successfully',
            'meta'    => [
                'date_filter' => $date,
                'total'       => count($schedules)
            ],
            'data'    => $schedules
        ]);
    }
}
