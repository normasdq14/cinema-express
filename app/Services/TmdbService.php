<?php

namespace App\Services;

class TmdbService
{
    protected $apiKey;
    protected $baseUrl = 'https://api.themoviedb.org/3';
    protected $imageBaseUrl = 'https://image.tmdb.org/t/p/w500';

    public function __construct()
    {
        // Require API Key from environment
        $this->apiKey = env('TMDB_API_KEY');
        if (empty($this->apiKey)) {
            // Check getenv as fallback
            $this->apiKey = getenv('TMDB_API_KEY');
        }
    }

    public function hasApiKey(): bool
    {
        return !empty($this->apiKey);
    }

    public function searchMovies(string $query): array
    {
        if (!$this->hasApiKey()) {
            throw new \Exception("TMDB_API_KEY is missing in .env configuration.");
        }

        $url = $this->baseUrl . "/search/movie?api_key={$this->apiKey}&query=" . urlencode($query) . "&language=en-US&page=1&include_adult=false";
        
        $response = $this->makeRequest($url);
        
        $results = [];
        if (isset($response['results'])) {
            foreach ($response['results'] as $movie) {
                $results[] = [
                    'id' => $movie['id'],
                    'title' => $movie['title'],
                    'release_date' => $movie['release_date'] ?? '',
                    'poster_path' => $movie['poster_path'] ? $this->imageBaseUrl . $movie['poster_path'] : null,
                    'overview' => $movie['overview'] ?? ''
                ];
            }
        }
        
        return $results;
    }

    public function getMovieDetails(int $tmdbId): array
    {
        if (!$this->hasApiKey()) {
            throw new \Exception("TMDB_API_KEY is missing in .env configuration.");
        }

        // Get movie details including credits and videos for director, actors and trailer
        $url = $this->baseUrl . "/movie/{$tmdbId}?api_key={$this->apiKey}&append_to_response=credits,videos&language=en-US";
        
        $response = $this->makeRequest($url);
        
        if (isset($response['success']) && $response['success'] === false) {
            throw new \Exception($response['status_message'] ?? 'Movie not found on TMDB.');
        }

        return $response;
    }

    public function downloadPoster(string $posterPath): ?string
    {
        if (empty($posterPath)) return null;

        $url = "https://image.tmdb.org/t/p/original" . $posterPath;
        
        try {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $imageData = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode == 200 && $imageData) {
                $filename = time() . '_' . basename($posterPath);
                $savePath = FCPATH . 'uploads/posters/' . $filename;
                
                if (!is_dir(FCPATH . 'uploads/posters/')) {
                    mkdir(FCPATH . 'uploads/posters/', 0777, true);
                }

                file_put_contents($savePath, $imageData);
                return $filename;
            }
        } catch (\Exception $e) {
            log_message('error', 'TMDB Poster download failed: ' . $e->getMessage());
        }

        return null;
    }

    protected function makeRequest(string $url)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Sometimes SSL verification fails on local environments
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new \Exception("TMDB API Request failed: " . $error);
        }

        return json_decode($response, true);
    }
}
