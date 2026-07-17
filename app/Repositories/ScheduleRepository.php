<?php

namespace App\Repositories;

use App\Models\ScheduleModel;

class ScheduleRepository extends ScopedRepository
{
    public function __construct()
    {
        $this->model = new ScheduleModel();
    }

    /**
     * Get all schedules with details for Admin panel (with soft-delete safety).
     * Uses paginate() which inherits CI4's automatic soft-delete filter on the
     * primary table (schedules). JOINed tables are guarded explicitly.
     */
    public function getAllSchedulesWithDetails(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model
            ->select('schedules.*, movies.title as movie_title, studios.name as studio_name, cinemas.name as cinema_name, cinemas.id as cinema_id')
            ->join('movies',  'movies.id = schedules.movie_id  AND movies.deleted_at  IS NULL')
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL');

        // Apply cinema context scope for non-super admins
        if (!\App\Services\UserScopeService::isSuperAdmin()) {
            $cinemaId = \App\Services\CinemaContext::id();
            if ($cinemaId) {
                $builder = $builder->where('cinemas.id', $cinemaId);
            } else {
                $builder = $builder->where('cinemas.id', 0);
            }
        }

        if (!empty($filters['movie_id'])) {
            $builder = $builder->where('schedules.movie_id', $filters['movie_id']);
        }

        if (!empty($filters['cinema_id'])) {
            $builder = $builder->where('cinemas.id', $filters['cinema_id']);
        }

        if (!empty($filters['date'])) {
            $builder = $builder->where('schedules.show_date', $filters['date']);
        }

        return $builder
            ->orderBy('schedules.show_date', 'DESC')
            ->orderBy('schedules.start_time', 'DESC')
            ->paginate($perPage, 'default');
    }

    /**
     * For front-end / user schedule lookup.
     *
     * FIX: Added explicit `schedules.deleted_at IS NULL` and soft-delete guards
     * on every JOINed table so that schedules deleted by Admin are NEVER shown
     * to regular users, regardless of CI4 query-builder auto-injection behaviour.
     */
    public function getActiveSchedulesByMovieAndDate(int $movieId, string $date, ?int $cinemaId = null)
    {
        $db = \Config\Database::connect();
        $builder = $this->model
            ->select('schedules.*, studios.name as studio_name, studios.type as studio_type, cinemas.name as cinema_name, cinemas.id as cinema_id')
            // Subquery for total seats in studio
            ->select('(SELECT COUNT(id) FROM seats WHERE seats.studio_id = schedules.studio_id AND seats.status = \'active\') as total_seats')
            // Subquery for booked seats in this schedule
            ->select('(SELECT COUNT(bs.seat_id) FROM booking_seats bs JOIN bookings b ON b.id = bs.booking_id WHERE b.schedule_id = schedules.id AND b.status NOT IN ("cancelled", "expired", "rejected") AND b.deleted_at IS NULL) as booked_seats')
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL')
            ->where('schedules.movie_id',   $movieId)
            ->where('schedules.show_date',  $date)
            ->where('schedules.status',     'active')
            ->where('schedules.deleted_at', null); // EXPLICIT soft-delete guard
            
        // FIX: No longer filtering out past schedules here.
        // The view will handle displaying them as non-bookable instead.
        // if ($date === date('Y-m-d')) {
        //     $builder->where('schedules.end_time >', date('H:i:s'));
        // }
            
        if ($cinemaId) {
            $builder->where('cinemas.id', $cinemaId);
        }

        return $builder
            ->orderBy('cinemas.name',          'ASC')
            ->orderBy('schedules.start_time',  'ASC')
            ->findAll();
    }

    /**
     * Override base scoped repository filter.
     */
    protected function applyScopeFilter($builder, int $cinemaId)
    {
        $builder->join('studios as scope_studios', 'scope_studios.id = schedules.studio_id', 'inner')
                ->where('scope_studios.cinema_id', $cinemaId);
    }

    /**
     * Get distinct available show dates for a specific movie.
     */
    public function getAvailableDatesForMovie(int $movieId, ?int $cinemaId = null): array
    {
        $db = \Config\Database::connect();
        $builder = $this->model
            ->select('schedules.show_date')
            ->distinct()
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id AND cinemas.deleted_at IS NULL')
            ->where('schedules.movie_id', $movieId)
            ->where('schedules.show_date >=', date('Y-m-d'))
            ->where('schedules.status', 'active')
            ->where('schedules.deleted_at', null);
            
        if ($cinemaId) {
            $builder->where('cinemas.id', $cinemaId);
        }

        $results = $builder->orderBy('schedules.show_date', 'ASC')->findAll();
        
        return array_column($results, 'show_date');
    }

    /**
     * Get all active schedules for the next 7 days, grouped by date.
     * Used for the public weekly schedule page.
     */
    public function getWeeklySchedule(?int $cinemaId = null): array
    {
        $today   = date('Y-m-d');
        $endDate = date('Y-m-d', strtotime('+6 days'));

        $builder = $this->model
            ->select('schedules.*, movies.title as movie_title, movies.poster_url, movies.rating,
                      studios.name as studio_name, studios.type as studio_type,
                      cinemas.name as cinema_name, cinemas.id as cinema_id')
            ->join('movies',  'movies.id = schedules.movie_id  AND movies.deleted_at  IS NULL')
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL')
            ->where('schedules.status', 'active')
            ->where('schedules.deleted_at', null)
            ->where('schedules.show_date >=', $today)
            ->where('schedules.show_date <=', $endDate);

        if ($cinemaId) {
            $builder->where('cinemas.id', $cinemaId);
        }

        $schedules = $builder
            ->orderBy('schedules.show_date', 'ASC')
            ->orderBy('schedules.start_time', 'ASC')
            ->findAll();

        // Group by date
        $grouped = [];
        foreach ($schedules as $s) {
            $grouped[$s->show_date][] = $s;
        }

        return $grouped;
    }
}
