<?php

namespace App\Controllers\Api\V1;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MovieModel;

class MovieController extends ResourceController
{
    protected $modelName = 'App\Models\MovieModel';
    protected $format    = 'json';

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * CACHE FIX: Removed $this->cachePage(60) because page-level caching would
     * cause deleted movies to remain visible to API consumers for up to 60 seconds
     * after an Admin deletes or archives them. Since the movie list can change
     * at any time (Admin CRUD), caching is inappropriate here.
     *
     * SYNC FIX: Only movies with >=1 active, non-deleted upcoming schedule are
     * returned by default. This keeps the public API consistent with the web UI.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        // NOTE: cachePage(60) intentionally REMOVED — see docblock above.

        $status = $this->request->getGet('status');
        $limit  = $this->request->getGet('limit') ?? 20;

        $db = \Config\Database::connect();
        $today = date('Y-m-d');

        // By default, only return movies that have ≥1 active upcoming schedule
        // so the API stays in sync with the web UI
        $activeMovieIds = $db->table('schedules')
            ->select('schedules.movie_id')->distinct()
            ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
            ->join('cinemas', 'cinemas.id = studios.cinema_id   AND cinemas.deleted_at IS NULL')
            ->where('schedules.status',       'active')
            ->where('schedules.deleted_at', null)
            ->where('schedules.show_date >=', $today)
            ->get()->getResultArray();

        $movieIds = array_column($activeMovieIds, 'movie_id');

        $builder = $this->model
            ->select('id, title, description, duration, poster_url, trailer_url, status, created_at')
            ->where('deleted_at', null); // Explicit guard in addition to useSoftDeletes

        if ($status) {
            $builder->where('status', $status);
        } else {
            // Default to showing only now_playing and coming_soon for public API
            $builder->whereIn('status', ['now_playing', 'coming_soon']);
        }

        // Restrict to movies with active schedules (when no status override)
        if (!$status && !empty($movieIds)) {
            $builder->whereIn('id', $movieIds);
        } elseif (!$status && empty($movieIds)) {
            // No active schedules exist at all — return empty
            return $this->respond([
                'status'  => 200,
                'message' => 'Movies retrieved successfully',
                'data'    => []
            ]);
        }

        $movies = $builder->orderBy('created_at', 'DESC')
                          ->findAll((int) $limit);

        // Format data to normalise poster URL
        $data = array_map(function($movie) {
            // poster_url may already be a full URL (from handlePosterUpload)
            // or a bare filename (legacy). Normalise both.
            if (!empty($movie->poster_url) && !filter_var($movie->poster_url, FILTER_VALIDATE_URL)) {
                $movie->poster_url = base_url('uploads/posters/' . $movie->poster_url);
            }
            return $movie;
        }, $movies);

        return $this->respond([
            'status'  => 200,
            'message' => 'Movies retrieved successfully',
            'data'    => $data
        ]);
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $movie = $this->model->select('id, title, description, duration, poster_url, trailer_url, status, created_at')
                             ->find($id);

        if (!$movie) {
            return $this->failNotFound(sprintf('Movie with id %d not found', $id));
        }

        if (!empty($movie->poster_url) && !filter_var($movie->poster_url, FILTER_VALIDATE_URL)) {
            $movie->poster_url = base_url('uploads/posters/' . $movie->poster_url);
        }

        return $this->respond([
            'status'  => 200,
            'message' => 'Movie detail retrieved successfully',
            'data'    => $movie
        ]);
    }
}
