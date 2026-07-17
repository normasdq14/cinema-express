<?php

namespace App\Controllers\Owner;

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

        return view('owner/movies/index', [
            'title'       => 'Movie Management',
            'breadcrumbs' => ['Movies' => '#'],
            'movies'      => $movies,
            'pager'       => $this->movieService->getPager(),
            'genres'      => $this->movieService->getAllGenres(),
            'filters'     => $filters,
        ]);
    }

    public function create()
    {
        return view('owner/movies/form', [
            'title'       => 'Add New Movie',
            'breadcrumbs' => ['Movies' => base_url('owner/movies'), 'Add New' => '#'],
            'movie'       => null,
            'genres'      => $this->movieService->getAllGenres(),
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
            $data['cinema_id'] = \App\Services\CinemaContext::id();
            $genreIds  = $this->request->getPost('genres') ?? [];

            // Handle poster upload
            $poster = $this->request->getFile('poster');
            $posterUrl = $this->movieService->handlePosterUpload($poster);
            if ($posterUrl) $data['poster_url'] = $posterUrl;

            $this->movieService->createMovie($data, $genreIds);
            return redirect()->to(base_url('owner/movies'))->with('success', 'Movie created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $movie = $this->movieService->getMovieDetail((int) $id);
            return view('owner/movies/show', [
                'title'       => 'Movie Detail',
                'breadcrumbs' => ['Movies' => base_url('owner/movies'), 'Detail' => '#'],
                'movie'       => $movie,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('owner/movies'))->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $movie = $this->movieService->getMovieDetail((int) $id);
            return view('owner/movies/form', [
                'title'       => 'Edit Movie',
                'breadcrumbs' => ['Movies' => base_url('owner/movies'), 'Edit' => '#'],
                'movie'       => $movie,
                'genres'      => $this->movieService->getAllGenres(),
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('owner/movies'))->with('error', $e->getMessage());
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
            $data     = $this->request->getPost();
            $genreIds = $this->request->getPost('genres') ?? [];

            $poster = $this->request->getFile('poster');
            $posterUrl = $this->movieService->handlePosterUpload($poster);
            if ($posterUrl) $data['poster_url'] = $posterUrl;

            $this->movieService->updateMovie((int) $id, $data, $genreIds);
            return redirect()->to(base_url('owner/movies'))->with('success', 'Movie updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->movieService->deleteMovie((int) $id);
            return redirect()->to(base_url('owner/movies'))->with('success', 'Movie deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('owner/movies'))->with('error', $e->getMessage());
        }
    }
}
