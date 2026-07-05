<?php

namespace App\Services;

use App\Models\MovieModel;
use App\Repositories\GenreRepository;
use App\Repositories\MovieRepository;

class MovieService extends BaseService
{
    protected MovieRepository $movieRepo;
    protected GenreRepository $genreRepo;

    public function __construct()
    {
        parent::__construct();
        $this->movieRepo = new MovieRepository();
        $this->genreRepo = new GenreRepository();
    }

    public function getAllMovies(array $filters = [], int $perPage = 15)
    {
        return $this->movieRepo->getAllWithGenres($filters, $perPage);
    }

    public function getMovieDetail(int $id): object
    {
        $movie = $this->movieRepo->findWithGenres($id);
        if (!$movie) {
            throw new \Exception('Movie not found.');
        }
        return $movie;
    }

    public function getAllGenres(): array
    {
        return $this->genreRepo->findAll();
    }

    public function createMovie(array $data, array $genreIds = []): int
    {
        $this->db->transStart();

        $movieData = [
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'director'    => $data['director'] ?? null,
            'actors'      => $data['actors'] ?? null,
            'duration'    => (int) $data['duration'],
            'poster_url'  => $data['poster_url'] ?? null,
            'trailer_url' => $data['trailer_url'] ?? null,
            'rating'      => $data['rating'] ?? null,
            'status'      => $data['status'],
            'cinema_id'   => $data['cinema_id'] ?? null,
        ];

        $movieId = $this->movieRepo->create($movieData);
        $this->movieRepo->syncGenres($movieId, $genreIds);

        $this->db->transComplete();

        if (!$this->db->transStatus()) {
            throw new \Exception('Failed to create movie.');
        }

        return $movieId;
    }

    public function updateMovie(int $id, array $data, array $genreIds = []): bool
    {
        $this->db->transStart();

        $movieData = [
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'director'    => $data['director'] ?? null,
            'actors'      => $data['actors'] ?? null,
            'duration'    => (int) $data['duration'],
            'trailer_url' => $data['trailer_url'] ?? null,
            'rating'      => $data['rating'] ?? null,
            'status'      => $data['status'],
        ];

        // Only update poster if new one was uploaded
        if (!empty($data['poster_url'])) {
            $movieData['poster_url'] = $data['poster_url'];
        }

        $this->movieRepo->update($id, $movieData);
        $this->movieRepo->syncGenres($id, $genreIds);

        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function deleteMovie(int $id): bool
    {
        return (bool) $this->movieRepo->softDelete($id);
    }

    public function getNowPlayingMovies(int $limit = 8): array
    {
        return $this->movieRepo->getNowPlaying($limit);
    }

    public function getComingSoonMovies(int $limit = 6): array
    {
        return $this->movieRepo->getComingSoon($limit);
    }

    /**
     * Handle poster image upload and return the stored path.
     */
    public function handlePosterUpload($file): ?string
    {
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return null;
        }

        $uploadPath = FCPATH . 'uploads/posters/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);

        return $newName;
    }

    /**
     * Manage genre CRUD operations.
     */
    public function createGenre(string $name): int
    {
        if ($this->genreRepo->findByName($name)) {
            throw new \Exception("Genre '{$name}' already exists.");
        }
        return $this->genreRepo->create(['name' => $name]);
    }

    public function deleteGenre(int $id): bool
    {
        return (bool) $this->genreRepo->softDelete($id);
    }

    public function getPager()
    {
        return model(MovieModel::class)->pager;
    }
}
