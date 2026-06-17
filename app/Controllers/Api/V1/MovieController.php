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
     * @return ResponseInterface
     */
    public function index()
    {
        // Cache this endpoint for 60 seconds to improve performance
        $this->cachePage(60);

        $status = $this->request->getGet('status');
        $limit  = $this->request->getGet('limit') ?? 20;
        
        $builder = $this->model->select('id, title, description, duration, poster_url, trailer_url, status, created_at');

        if ($status) {
            $builder->where('status', $status);
        } else {
            // Default to showing only now_playing and coming_soon for public API
            $builder->whereIn('status', ['now_playing', 'coming_soon']);
        }

        $movies = $builder->orderBy('created_at', 'DESC')
                          ->findAll((int) $limit);

        // Format data to add full URL for poster
        $data = array_map(function($movie) {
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
