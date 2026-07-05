<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\MovieService;

class MovieController extends BaseController
{
    protected MovieService $movieService;

    public function __construct()
    {
        $this->movieService = new MovieService();
    }

    public function index()
    {
        $filters = [
            'search'   => $this->request->getGet('search'),
            'status'   => $this->request->getGet('status'),
            'genre_id' => $this->request->getGet('genre_id'),
        ];

        $movies = $this->movieService->getAllMovies($filters, 15);

        $headerActions = '';
        if (can('movies.create')) {
            $headerActions = '
                <a href="'.base_url('admin/genres').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-tags"></i> Genres
                </a>
                <button type="button" onclick="openTmdbModal()" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-blue-600/30 transition-all">
                    <i class="fa-solid fa-cloud-arrow-down"></i> Import TMDB
                </button>
                <a href="'.base_url('admin/movies/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-plus"></i> Add Movie
                </a>
            ';
        }

        return view('admin/movies/index', [
            'title'          => 'Movie Management',
            'breadcrumbs'    => ['Movies' => '#'],
            'header_actions' => $headerActions,
            'movies'         => $movies,
            'pager'          => $this->movieService->getPager(),
            'genres'         => $this->movieService->getAllGenres(),
            'filters'        => $filters,
        ]);
    }

    public function create()
    {
        $headerActions = '
            <a href="'.base_url('admin/movies').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/movies/form', [
            'title'          => 'Add New Movie',
            'breadcrumbs'    => ['Movies' => base_url('admin/movies'), 'Add New' => '#'],
            'header_actions' => $headerActions,
            'movie'          => null,
            'genres'         => $this->movieService->getAllGenres(),
        ]);
    }

    public function store()
    {
        $rules = [
            'title'    => 'required|min_length[2]|max_length[200]',
            'duration' => 'required|integer|greater_than[0]',
            'status'   => 'required|in_list[now_playing,coming_soon,archived]',
            'poster'   => 'if_exist|uploaded[poster]|max_size[poster,5120]|is_image[poster]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $data      = $this->request->getPost();
            $genreIds  = $this->request->getPost('genres') ?? [];

            // Handle poster upload
            $poster = $this->request->getFile('poster');
            if ($poster && $poster->isValid() && !$poster->hasMoved()) {
                $posterUrl = $this->movieService->handlePosterUpload($poster);
                if ($posterUrl) $data['poster_url'] = $posterUrl;
            } elseif (!empty($data['tmdb_poster_url'])) {
                $data['poster_url'] = $data['tmdb_poster_url'];
            }

            $this->movieService->createMovie($data, $genreIds);
            return redirect()->to(base_url('admin/movies'))->with('success', 'Movie created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $movie = $this->movieService->getMovieDetail((int) $id);
            $headerActions = '';
            if (can('movies.edit')) {
                $headerActions .= '
                    <a href="'.base_url('admin/movies/edit/'.$movie->id).'" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                ';
            }
            $headerActions .= '
                <a href="'.base_url('admin/movies').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';

            return view('admin/movies/show', [
                'title'          => 'Movie Detail',
                'breadcrumbs'    => ['Movies' => base_url('admin/movies'), $movie->title => '#'],
                'header_actions' => $headerActions,
                'movie'          => $movie,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/movies'))->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $movie = $this->movieService->getMovieDetail((int) $id);
            $headerActions = '
                <a href="'.base_url('admin/movies').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';

            return view('admin/movies/form', [
                'title'          => 'Edit Movie',
                'breadcrumbs'    => ['Movies' => base_url('admin/movies'), 'Edit' => '#'],
                'header_actions' => $headerActions,
                'movie'          => $movie,
                'genres'         => $this->movieService->getAllGenres(),
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/movies'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'title'    => 'required|min_length[2]|max_length[200]',
            'duration' => 'required|integer|greater_than[0]',
            'status'   => 'required|in_list[now_playing,coming_soon,archived]',
            'poster'   => 'if_exist|max_size[poster,5120]|is_image[poster]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $data = $this->request->getPost();
            $genreIds = $this->request->getPost('genres') ?? [];

            $poster = $this->request->getFile('poster');
            if ($poster && $poster->isValid() && !$poster->hasMoved()) {
                $posterUrl = $this->movieService->handlePosterUpload($poster);
                if ($posterUrl) $data['poster_url'] = $posterUrl;
            } elseif (!empty($data['tmdb_poster_url'])) {
                $data['poster_url'] = $data['tmdb_poster_url'];
            }

            $this->movieService->updateMovie((int) $id, $data, $genreIds);
            return redirect()->to(base_url('admin/movies'))->with('success', 'Movie updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->movieService->deleteMovie((int) $id);
            return redirect()->to(base_url('admin/movies'))->with('success', 'Movie deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/movies'))->with('error', $e->getMessage());
        }
    }

    public function searchTmdb()
    {
        $query = $this->request->getGet('query');
        if (empty($query)) {
            return $this->response->setJSON(['error' => 'Query is required']);
        }

        $apiKey = env('TMDB_API_KEY');
        if (empty($apiKey)) {
            return $this->response->setJSON(['error' => 'TMDB API Key is not configured in .env']);
        }

        $isJwt = strpos($apiKey, '.') !== false;
        $queryParams = [
            'query' => $query,
            'language' => 'en-US',
            'page' => 1
        ];
        $headers = ['accept' => 'application/json'];
        
        if ($isJwt) {
            $headers['Authorization'] = 'Bearer ' . $apiKey;
        } else {
            $queryParams['api_key'] = $apiKey;
        }

        $client = \Config\Services::curlrequest(['http_errors' => false]);
        try {
            $response = $client->get('https://api.themoviedb.org/3/search/movie', [
                'query' => $queryParams,
                'headers' => $headers
            ]);

            $data = json_decode($response->getBody(), true);
            if ($response->getStatusCode() !== 200) {
                return $this->response->setJSON(['error' => $data['status_message'] ?? 'TMDB API Error']);
            }
            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function getTmdbDetails()
    {
        $tmdbId = $this->request->getGet('id');
        if (empty($tmdbId)) {
            return $this->response->setJSON(['error' => 'TMDB ID is required']);
        }

        $apiKey = env('TMDB_API_KEY');
        if (empty($apiKey)) {
            return $this->response->setJSON(['error' => 'TMDB API Key is not configured']);
        }

        $isJwt = strpos($apiKey, '.') !== false;
        $queryParams = [
            'append_to_response' => 'videos,credits',
            'language' => 'en-US'
        ];
        $headers = ['accept' => 'application/json'];
        
        if ($isJwt) {
            $headers['Authorization'] = 'Bearer ' . $apiKey;
        } else {
            $queryParams['api_key'] = $apiKey;
        }

        $client = \Config\Services::curlrequest(['http_errors' => false]);
        try {
            $response = $client->get("https://api.themoviedb.org/3/movie/{$tmdbId}", [
                'query' => $queryParams,
                'headers' => $headers
            ]);

            $data = json_decode($response->getBody(), true);
            if ($response->getStatusCode() !== 200) {
                return $this->response->setJSON(['error' => $data['status_message'] ?? 'TMDB API Error']);
            }
            return $this->response->setJSON($data);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }

    public function importTmdb()
    {
        try {
            $tmdbId = $this->request->getPost('tmdb_id');
            if (empty($tmdbId)) {
                return $this->response->setJSON(['success' => false, 'error' => 'TMDB ID is required']);
            }

            $tmdbService = new \App\Services\TmdbService();
            $details = $tmdbService->getMovieDetails($tmdbId);

            // Handle Poster
            $posterFilename = null;
            if (!empty($details['poster_path'])) {
                $posterFilename = $tmdbService->downloadPoster($details['poster_path']);
            }

            // Handle Genres
            $genreRepo = new \App\Repositories\GenreRepository();
            $genreIds = [];
            if (!empty($details['genres'])) {
                foreach ($details['genres'] as $tmdbGenre) {
                    $genreName = $tmdbGenre['name'];
                    // Find or create genre
                    $existing = $genreRepo->findByName($genreName);
                    if ($existing) {
                        $genreIds[] = $existing->id;
                    } else {
                        $genreIds[] = $genreRepo->create(['name' => $genreName]);
                    }
                }
            }

            // Extract director and actors from credits
            $director = '';
            $actorsArr = [];
            if (!empty($details['credits']['crew'])) {
                foreach ($details['credits']['crew'] as $crew) {
                    if ($crew['job'] === 'Director') {
                        $director = $crew['name'];
                        break;
                    }
                }
            }
            if (!empty($details['credits']['cast'])) {
                $castCount = 0;
                foreach ($details['credits']['cast'] as $cast) {
                    $actorsArr[] = $cast['name'];
                    $castCount++;
                    if ($castCount >= 5) break;
                }
            }
            $actors = implode(', ', $actorsArr);

            // Extract trailer from videos
            $trailerUrl = '';
            if (!empty($details['videos']['results'])) {
                foreach ($details['videos']['results'] as $video) {
                    if ($video['site'] === 'YouTube' && $video['type'] === 'Trailer') {
                        $trailerUrl = 'https://www.youtube.com/watch?v=' . $video['key'];
                        break;
                    }
                }
            }

            $movieData = [
                'title'       => $details['title'],
                'description' => $details['overview'],
                'director'    => $director,
                'actors'      => $actors,
                'duration'    => $details['runtime'] ?? 120,
                'poster_url'  => $posterFilename,
                'trailer_url' => $trailerUrl,
                'rating'      => 0,
                'status'      => 'coming_soon', // Default status for imported movies
                'cinema_id'   => null,
            ];

            $movieId = $this->movieService->createMovie($movieData, $genreIds);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Movie imported successfully!',
                'movie_id' => $movieId
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'error' => $e->getMessage()]);
        }
    }
}
