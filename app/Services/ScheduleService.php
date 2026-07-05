<?php

namespace App\Services;

use App\Repositories\ScheduleRepository;
use App\Repositories\MovieRepository;
use App\Repositories\CinemaRepository;
use App\Repositories\StudioRepository;

class ScheduleService extends BaseService
{
    protected ScheduleRepository $scheduleRepo;
    protected MovieRepository $movieRepo;
    protected CinemaRepository $cinemaRepo;
    protected StudioRepository $studioRepo;

    public function __construct()
    {
        parent::__construct();
        $this->scheduleRepo = new ScheduleRepository();
        $this->movieRepo    = new MovieRepository();
        $this->cinemaRepo   = new CinemaRepository();
        $this->studioRepo   = new StudioRepository();
    }

    public function getAllSchedules(array $filters = [], int $perPage = 15)
    {
        return $this->scheduleRepo->getAllSchedulesWithDetails($filters, $perPage);
    }

    public function getScheduleDetail(int $id)
    {
        $schedule = $this->scheduleRepo->findById($id);
        if (!$schedule) throw new \Exception("Schedule not found.");
        
        $schedule->movie  = $this->movieRepo->findById($schedule->movie_id);
        $schedule->studio = $this->studioRepo->findById($schedule->studio_id);
        if ($schedule->studio) {
             $schedule->cinema = $this->cinemaRepo->findById($schedule->studio->cinema_id);
        }

        return $schedule;
    }

    public function createSchedule(array $data): int
    {
        // Add business validation logic here if needed (e.g., overlapping schedules)
        $scheduleId = $this->scheduleRepo->create([
            'movie_id'   => $data['movie_id'],
            'studio_id'  => $data['studio_id'],
            'show_date'  => $data['show_date'],
            'start_time' => $data['start_time'],
            'end_time'   => $data['end_time'],
            'price'      => $data['price'],
            'status'     => $data['status'] ?? 'active',
        ]);

        // If the movie was archived, automatically set it back to now_playing
        $movie = $this->movieRepo->findById((int)$data['movie_id']);
        if ($movie && $movie->status === 'archived') {
            $this->movieRepo->update((int)$data['movie_id'], ['status' => 'now_playing']);
        }

        return $scheduleId;
    }

    public function updateSchedule(int $id, array $data): bool
    {
        return $this->scheduleRepo->update($id, [
            'movie_id'   => $data['movie_id'],
            'studio_id'  => $data['studio_id'],
            'show_date'  => $data['show_date'],
            'start_time' => $data['start_time'],
            'end_time'   => $data['end_time'],
            'price'      => $data['price'],
            'status'     => $data['status'] ?? 'active',
        ]);
    }

    public function deleteSchedule(int $id): bool
    {
        return (bool) $this->scheduleRepo->softDelete($id);
    }

    /**
     * Get movies valid for new/edited schedule forms.
     *
     * FIX: Previously used findAll() which returned ALL movies including
     * archived ones, allowing Admins to create schedules for non-active films.
     * Now delegates to MovieRepository::getMoviesForScheduleForm() which
     * enforces status IN ('now_playing', 'coming_soon') AND deleted_at IS NULL.
     */
    public function getAllMovies()
    {
        return $this->movieRepo->getMoviesForScheduleForm();
    }

    public function getAllCinemas()
    {
        return $this->cinemaRepo->getActiveCinemas();
    }

    public function getStudiosByCinema(int $cinemaId)
    {
        return $this->studioRepo->getStudiosByCinema($cinemaId);
    }

    public function getPager()
    {
        return model(\App\Models\ScheduleModel::class)->pager;
    }
}
