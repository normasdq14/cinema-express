<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $movieModel = new \App\Models\MovieModel();
        $movies = $movieModel->whereIn('status', ['now_playing', 'coming_soon'])
                             ->orderBy('created_at', 'DESC')
                             ->findAll(8);
                             
        return view('home', ['movies' => $movies]);
    }

    public function movieDetail($id)
    {
        $movieModel = new \App\Models\MovieModel();
        $movie = $movieModel->find($id);

        if (!$movie) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $scheduleRepo = new \App\Repositories\ScheduleRepository();
        $schedules = $scheduleRepo->getActiveSchedulesByMovieAndDate($id, date('Y-m-d'));

        // Group schedules by cinema
        $cinemas = [];
        foreach ($schedules as $schedule) {
            $cinemas[$schedule->cinema_name][] = $schedule;
        }

        return view('movie_detail', [
            'movie' => $movie,
            'cinemas' => $cinemas
        ]);
    }
}
