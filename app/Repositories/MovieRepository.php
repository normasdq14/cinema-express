<?php

namespace App\Repositories;

use App\Models\MovieModel;

class MovieRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new MovieModel();
    }

    /**
     * Get all movies with filters, genre join, and pagination.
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
     * Get a movie with its genres.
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
                    'movie_id' => $movieId,
                    'genre_id' => (int) $gid,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
            $db->table('movie_genres')->insertBatch($rows);
        }
    }

    /**
     * Get movies currently showing (for public homepage).
     */
    public function getNowPlaying(int $limit = 8): array
    {
        return $this->model
            ->where('status', 'now_playing')
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * Get coming soon movies (for public homepage).
     */
    public function getComingSoon(int $limit = 6): array
    {
        return $this->model
            ->where('status', 'coming_soon')
            ->orderBy('created_at', 'DESC')
            ->findAll($limit);
    }
}
