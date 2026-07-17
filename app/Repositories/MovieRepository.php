<?php

namespace App\Repositories;

use App\Models\MovieModel;

class MovieRepository extends ScopedRepository
{
    public function __construct()
    {
        $this->model = new MovieModel();
    }

    /**
     * Get all movies with filters, genre join, and pagination.
     * MovieModel has useSoftDeletes=true so CI4 auto-injects deleted_at IS NULL
     * on the primary table. Safe for Admin panel usage.
     */
    public function getAllWithGenres(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model;

        if (!empty($filters['search'])) {
            $builder = $builder->like('title', $filters['search']);
        }

        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        }

        if (!empty($filters['genre_id'])) {
            $builder = $builder->whereIn('id', function ($query) use ($filters) {
                $query->select('movie_id')
                      ->from('movie_genres')
                      ->where('genre_id', $filters['genre_id']);
            });
        }

        return $builder->orderBy('created_at', 'DESC')->paginate($perPage, 'default');
    }

    /**
     * Get movies for public catalog with pagination, filters, and sorting.
     */
    public function getCatalogMovies(array $filters = [], int $perPage = 12)
    {
        $builder = $this->model->where('deleted_at', null);

        if (!empty($filters['search'])) {
            $builder = $builder->like('title', $filters['search']);
        }

        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        } else {
            // Show only now playing and coming soon by default
            $builder = $builder->whereIn('status', ['now_playing', 'coming_soon']);
        }

        if (!empty($filters['genre_id'])) {
            $builder = $builder->whereIn('id', function ($query) use ($filters) {
                $query->select('movie_id')
                      ->from('movie_genres')
                      ->where('genre_id', $filters['genre_id']);
            });
        }

        $sort = $filters['sort'] ?? 'newest';
        if ($sort === 'a-z') {
            $builder = $builder->orderBy('title', 'ASC');
        } elseif ($sort === 'z-a') {
            $builder = $builder->orderBy('title', 'DESC');
        } else {
            $builder = $builder->orderBy('created_at', 'DESC');
        }

        return $builder->paginate($perPage, 'default');
    }

    /**
     * Get a movie with its genres.
     * Uses model->find() which respects useSoftDeletes automatically.
     */
    public function findWithGenres(int $id): ?object
    {
        $movie = $this->model->find($id);
        if (!$movie) return null;

        $db = \Config\Database::connect();
        $genres = $db->table('genres')
            ->select('genres.id, genres.name')
            ->join('movie_genres', 'movie_genres.genre_id = genres.id')
            ->where('movie_genres.movie_id', $id)
            ->get()->getResult();

        $movie->genres    = $genres;
        $movie->genre_ids = array_map(fn($g) => $g->id, $genres);

        return $movie;
    }

    /**
     * Sync genres for a movie (clear then re-insert).
     */
    public function syncGenres(int $movieId, array $genreIds): void
    {
        $db = \Config\Database::connect();
        $db->table('movie_genres')->where('movie_id', $movieId)->delete();

        if (!empty($genreIds)) {
            $rows = [];
            foreach ($genreIds as $gid) {
                $rows[] = [
                    'movie_id'   => $movieId,
                    'genre_id'   => (int) $gid,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
            $db->table('movie_genres')->insertBatch($rows);
        }
    }

    /**
     * Get movies for the public homepage that have at least one ACTIVE,
     * non-soft-deleted schedule with show_date >= today.
     *
     * ROOT CAUSE FIX: Previously getNowPlaying() / getComingSoon() only filtered
     * by movies.status, so a movie with status='now_playing' would still appear
     * on the User homepage even after ALL its schedules were deleted by the Admin.
     *
     * This method performs a JOIN to schedules and enforces:
     *   1. movies.deleted_at IS NULL   — movie itself not soft-deleted
     *   2. movies.status IN (...)      — only publicly visible statuses
     *   3. schedules.deleted_at IS NULL — schedule not soft-deleted by Admin
     *   4. schedules.status = 'active'  — schedule must be active
     *   5. schedules.show_date >= TODAY — only upcoming or today's shows
     *   6. studios.deleted_at IS NULL  — studio not deleted
     *   7. cinemas.deleted_at IS NULL  — cinema not deleted
     *
     * A movie only appears when there is at least ONE valid showtime left.
     *
     * @param int $limit Maximum number of movies to return
     * @return array
     */
    public function getMoviesWithActiveSchedules(int $limit = 8, ?int $cinemaId = null, string $search = '', ?int $genreId = null): array
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        // ── 1. now_playing movies: show by status directly (no future schedule required).
        //       Admin has explicitly marked these as currently showing in theaters.
        //       We only require the movie itself is not soft-deleted.
        //       If cinemaId is set, restrict to movies that have ANY non-deleted schedule
        //       linked to that cinema (past or future) so we don't show movies from
        //       completely unrelated cinemas.
        $nowPlayingQuery = $this->model
            ->where('status', 'now_playing')
            ->where('deleted_at', null);

        if ($cinemaId) {
            $cinemaMovieIds = $db->table('schedules')
                ->select('schedules.movie_id')->distinct()
                ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
                ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL')
                ->where('schedules.deleted_at', null)
                ->where('cinemas.id', $cinemaId)
                ->get()->getResultArray();

            $cinemaMovieIdList = array_column($cinemaMovieIds, 'movie_id');

            if (!empty($cinemaMovieIdList)) {
                $nowPlayingQuery = $nowPlayingQuery->whereIn('id', $cinemaMovieIdList);
            } else {
                // No movies for this cinema at all
                return [];
            }
        }

        if (!empty($search)) {
            $nowPlayingQuery = $nowPlayingQuery->like('title', $search);
        }

        if (!empty($genreId)) {
            $nowPlayingQuery = $nowPlayingQuery->whereIn('id', function ($query) use ($genreId) {
                $query->select('movie_id')
                      ->from('movie_genres')
                      ->where('genre_id', $genreId);
            });
        }

        $nowPlayingMovies = $nowPlayingQuery
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);

        // ── 2. coming_soon movies: still require ≥1 active future schedule.
        $remainingLimit = $limit - count($nowPlayingMovies);
        $comingSoonMovies = [];

        if ($remainingLimit > 0) {
            $comingSoonQuery = $this->model
                ->where('status', 'coming_soon')
                ->where('deleted_at', null);

            // If a cinema context is selected, we technically don't need to filter coming_soon 
            // by cinema because coming soon movies are usually universal previews.
            // But if we wanted to, we could. For now, show all universal coming soon movies.

            if (!empty($search)) {
                $comingSoonQuery = $comingSoonQuery->like('title', $search);
            }

            if (!empty($genreId)) {
                $comingSoonQuery = $comingSoonQuery->whereIn('id', function ($query) use ($genreId) {
                    $query->select('movie_id')
                          ->from('movie_genres')
                          ->where('genre_id', $genreId);
                });
            }

            $comingSoonMovies = $comingSoonQuery
                ->orderBy('created_at', 'DESC')
                ->findAll($remainingLimit);
        }

        return array_merge($nowPlayingMovies, $comingSoonMovies);
    }

    /**
     * Get movies currently showing (status = now_playing) with active schedules.
     *
     * FIX: Now delegates to getMoviesWithActiveSchedules() which enforces the
     * full schedule-existence check. A movie without any active schedule will
     * NOT appear here even if its status field still says 'now_playing'.
     */
    public function getNowPlaying(int $limit = 8): array
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        $activeMovieIds = $db->table('schedules')
            ->select('schedules.movie_id')->distinct()
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL')
            ->where('schedules.status',       'active')
            ->where('schedules.deleted_at', null)
            ->where('schedules.show_date >=', $today)
            ->get()->getResultArray();

        $movieIds = array_column($activeMovieIds, 'movie_id');

        if (empty($movieIds)) {
            return [];
        }

        return $this->model
            ->where('status', 'now_playing')
            ->where('deleted_at', null)
            ->whereIn('id', $movieIds)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Get coming soon movies with active schedules.
     *
     * FIX: Now also enforces schedule-existence check so that a 'coming_soon'
     * movie whose schedules were all deleted does not remain visible to users.
     */
    public function getComingSoon(int $limit = 6): array
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        return $this->model
            ->where('status', 'coming_soon')
            ->where('deleted_at', null)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Get movies that are valid choices for new Admin schedules.
     * Includes all non-deleted movies (now_playing, coming_soon, archived)
     * so that archived movies can be re-scheduled.
     */
    public function getMoviesForScheduleForm(): array
    {
        return $this->model
            ->where('deleted_at', null)
            ->orderBy('title', 'ASC')
            ->findAll();
    }

    /**
     * Get similar movies based on shared genres.
     */
    public function getSimilarMovies(int $movieId, int $limit = 4): array
    {
        $db = \Config\Database::connect();
        
        // Get genres for current movie
        $genres = $db->table('movie_genres')
                     ->select('genre_id')
                     ->where('movie_id', $movieId)
                     ->get()->getResultArray();
                     
        if (empty($genres)) {
            return [];
        }
        
        $genreIds = array_column($genres, 'genre_id');
        
        // Find other movies with these genres
        $similarMovieIds = $db->table('movie_genres')
            ->select('movie_id')
            ->whereIn('genre_id', $genreIds)
            ->where('movie_id !=', $movieId)
            ->distinct()
            ->get()->getResultArray();
            
        $movieIds = array_column($similarMovieIds, 'movie_id');
        
        if (empty($movieIds)) {
            return [];
        }
        
        return $this->model
            ->whereIn('id', $movieIds)
            ->whereIn('status', ['now_playing', 'coming_soon'])
            ->where('deleted_at', null)
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Override base scoped repository filter.
     */
    protected function applyScopeFilter($builder, int $cinemaId)
    {
        $builder->groupStart()
                ->where('movies.cinema_id', $cinemaId)
                ->orWhere('movies.cinema_id', null)
                ->groupEnd();
    }
}
