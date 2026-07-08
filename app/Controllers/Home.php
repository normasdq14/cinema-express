<?php

namespace App\Controllers;

class Home extends BaseController
{
    /**
     * Public homepage — shows movies that have at least one ACTIVE, non-deleted
     * schedule with show_date >= today.
     *
     * ROOT CAUSE FIX: Previously this showed movies purely by movies.status,
     * meaning a movie could stay visible after all its schedules were deleted.
     * Now we delegate to MovieRepository::getMoviesWithActiveSchedules() which
     * performs a JOIN to schedules and applies all necessary soft-delete guards.
     *
     * No page-level cache is used — data is always fresh from the database.
     */
    public function index()
    {
        $movieRepo = new \App\Repositories\MovieRepository();
        $genreRepo = new \App\Models\GenreModel();
        
        $cinemaId = \App\Services\CinemaContext::id();
        $search = $this->request->getGet('q') ?? '';
        $genreId = $this->request->getGet('genre') ? (int) $this->request->getGet('genre') : null;

        // Only movies with >=1 active, non-deleted, upcoming schedule are shown
        // Filtered by selected cinema context
        $movies = $movieRepo->getMoviesWithActiveSchedules(8, $cinemaId, $search, $genreId);
        
        $genres = $genreRepo->findAll();

        return view('home', [
            'movies' => $movies,
            'genres' => $genres,
            'search' => $search,
            'selectedGenre' => $genreId
        ]);
    }

    /**
     * Public catalog page — shows all movies with pagination and filters.
     */
    public function catalog()
    {
        $movieRepo = new \App\Repositories\MovieRepository();
        $genreRepo = new \App\Models\GenreModel();

        $filters = [
            'search'   => $this->request->getGet('q') ?? '',
            'genre_id' => $this->request->getGet('genre') ? (int) $this->request->getGet('genre') : null,
            'status'   => $this->request->getGet('status') ?? '',
            'sort'     => $this->request->getGet('sort') ?? 'newest',
        ];

        $movies = $movieRepo->getCatalogMovies($filters, 12);
        $pager = $movieRepo->getPager();
        $genres = $genreRepo->findAll();

        return view('catalog', [
            'movies'  => $movies,
            'pager'   => $pager,
            'genres'  => $genres,
            'filters' => $filters,
        ]);
    }

    /**
     * Public movie detail page — shows schedule slots for a given movie.
     */
    public function movieDetail($id)
    {
        $movieModel = new \App\Models\MovieModel();

        // model->find() respects useSoftDeletes automatically;
        $movie = $movieModel->find($id);

        if (!$movie) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $cinemaId = \App\Services\CinemaContext::id();
        $scheduleRepo = new \App\Repositories\ScheduleRepository();
        
        $availableDates = $scheduleRepo->getAvailableDatesForMovie($id, $cinemaId);
        
        // If no schedules at all, default to today just so UI doesn't break
        if (empty($availableDates)) {
            $availableDates = [date('Y-m-d')];
        }

        $selectedDate = $this->request->getGet('date') ?? $availableDates[0];
        
        // Ensure selected date is valid (if user manually modifies URL)
        if (!in_array($selectedDate, $availableDates)) {
            $selectedDate = $availableDates[0];
        }

        $schedules = $scheduleRepo->getActiveSchedulesByMovieAndDate($id, $selectedDate, $cinemaId);

        // Group schedules by cinema
        $cinemas = [];
        foreach ($schedules as $schedule) {
            $cinemas[$schedule->cinema_name][] = $schedule;
        }

        $inWatchlist = false;
        if (session('isLoggedIn')) {
            $watchlistModel = new \App\Models\WatchlistModel();
            $inWatchlist = $watchlistModel->where('user_id', session('userId'))->where('movie_id', $id)->first() !== null;
        }

        $movieRepo = new \App\Repositories\MovieRepository();
        $similarMovies = $movieRepo->getSimilarMovies($id, 4);

        return view('movie_detail', [
            'movie'          => $movie,
            'cinemas'        => $cinemas,
            'inWatchlist'    => $inWatchlist,
            'availableDates' => $availableDates,
            'selectedDate'   => $selectedDate,
            'similarMovies'  => $similarMovies
        ]);
    }

    public function cinemas()
    {
        $cinemaRepo = new \App\Repositories\CinemaRepository();
        $cinemas = $cinemaRepo->getCinemasWithStats();

        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        $totalActiveMovies = $db->table('schedules')
                ->select('COUNT(DISTINCT schedules.movie_id) as cnt')
                ->join('studios', 'studios.id = schedules.studio_id AND studios.deleted_at IS NULL')
                ->join('cinemas', 'cinemas.id = studios.cinema_id AND cinemas.deleted_at IS NULL')
                ->where('schedules.status', 'active')
                ->where('schedules.deleted_at', null)
                ->where('schedules.show_date >=', $today)
                ->get()->getRow()->cnt ?? 0;

        return view('cinemas', [
            'cinemas' => $cinemas,
            'totalActiveMovies' => $totalActiveMovies
        ]);
    }

    public function promotions()
    {
        $promotionModel = new \App\Models\PromotionModel();
        // Get active promotions (not deleted, and end_date is valid)
        $promotions = $promotionModel->where('end_date >=', date('Y-m-d'))
                                     ->orderBy('created_at', 'DESC')
                                     ->findAll();

        $voucherService = new \App\Services\VoucherService();
        // Get all active vouchers
        $vouchers = $voucherService->getAllVouchers(['status' => 'active', 'valid_date' => date('Y-m-d')], 100);

        // Fetch how many times each voucher has been claimed to show remaining claim quota
        $voucherRepo = new \App\Repositories\VoucherRepository();
        foreach ($vouchers as $v) {
            $v->total_claimed = $voucherRepo->countGlobalClaims($v->id);
            if (session()->get('userId')) {
                $v->has_claimed = $voucherRepo->hasUserClaimed($v->id, session()->get('userId'));
            } else {
                $v->has_claimed = false;
            }
        }

        return view('promotions', [
            'promotions' => $promotions,
            'vouchers'   => $vouchers
        ]);
    }

    /**
     * Weekly schedule page — shows all schedules for the next 7 days.
     */
    public function weeklySchedule()
    {
        $scheduleRepo = new \App\Repositories\ScheduleRepository();
        $cinemaId     = \App\Services\CinemaContext::id();
        $weeklyData   = $scheduleRepo->getWeeklySchedule($cinemaId);

        return view('weekly_schedule', [
            'weeklyData' => $weeklyData,
        ]);
    }
}
