<?php

namespace App\Controllers\Api\V1;

use CodeIgniter\RESTful\ResourceController;
use App\Repositories\ScheduleRepository;

class ScheduleController extends ResourceController
{
    protected $format = 'json';

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * CACHE FIX: Removed $this->cachePage(30) because page-level caching would
     *            cause deleted schedules to remain visible to API consumers for
     *            up to 30 seconds after an Admin deletes them. Since schedules
     *            can change frequently, caching is inappropriate here.
     *
     * SOFT DELETE FIX: Switched to ScheduleRepository::getActiveSchedulesByMovieAndDate()
     *            or a raw builder with explicit deleted_at guards, so soft-deleted
     *            schedules are never returned through the API.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        // NOTE: cachePage(30) intentionally REMOVED — see docblock above.

        $movieId  = $this->request->getGet('movie_id');
        $cinemaId = $this->request->getGet('cinema_id');
        $date     = $this->request->getGet('date') ?? date('Y-m-d');

        $scheduleRepo = new ScheduleRepository();

        // Build query using repository which enforces soft-delete on all tables
        $db      = \Config\Database::connect();
        $builder = $db->table('schedules')
            ->select('schedules.id, schedules.movie_id, schedules.show_date, schedules.start_time, schedules.end_time, schedules.price, studios.name as studio_name, studios.type as studio_type, cinemas.name as cinema_name')
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL')
            ->where('schedules.status',          'active')
            ->where('schedules.show_date >=',    date('Y-m-d'))
            ->where('schedules.deleted_at', null); // EXPLICIT soft-delete guard

        if ($movieId) {
            $builder->where('schedules.movie_id', $movieId);
        }

        if ($cinemaId) {
            $builder->where('cinemas.id', $cinemaId);
        }

        if ($date) {
            $builder->where('schedules.show_date', $date);
        }

        $schedules = $builder
            ->orderBy('schedules.show_date', 'ASC')
            ->orderBy('schedules.start_time', 'ASC')
            ->get()->getResult();

        return $this->respond([
            'status'  => 200,
            'message' => 'Schedules retrieved successfully',
            'meta'    => [
                'date_filter' => $date,
                'total'       => count($schedules),
            ],
            'data'    => $schedules,
        ]);
    }
}
