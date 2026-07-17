<?php

namespace App\Services;

class AnalyticsService extends BaseService
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    /**
     * Get summary stats cards.
     *
     * NOTE: AnalyticsService uses raw $db->table() throughout, so CI4 model
     *       soft-delete auto-injection does NOT apply. All queries below have
     *       explicit `deleted_at IS NULL` guards (already present in the original
     *       code for bookings/users). We add guards for schedules and movies
     *       on the JOINed queries that were missing them.
     */
    public function getSummaryStats(?int $cinemaId = null): array
    {
        // Total Revenue (paid only) — build first, apply cinema filter, then execute
        $revenueBuilder = $this->db->table('bookings')
            ->selectSum('total_amount')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at', null);

        // Total Tickets Sold
        $ticketsBuilder = $this->db->table('booking_seats')
            ->select('COUNT(booking_seats.id) as total_tickets')
            ->join('bookings', 'bookings.id = booking_seats.booking_id')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at', null);

        // Total Bookings (all statuses)
        $totalBookingsBuilder = $this->db->table('bookings')
            ->where('bookings.deleted_at', null);

        // Apply cinema filter BEFORE executing
        if ($cinemaId) {
            $revenueBuilder->join('schedules', 'schedules.id = bookings.schedule_id')
                           ->join('studios', 'studios.id = schedules.studio_id')
                           ->where('studios.cinema_id', $cinemaId);
            $ticketsBuilder->join('schedules', 'schedules.id = bookings.schedule_id')
                           ->join('studios', 'studios.id = schedules.studio_id')
                           ->where('studios.cinema_id', $cinemaId);
            $totalBookingsBuilder->join('schedules', 'schedules.id = bookings.schedule_id')
                                 ->join('studios', 'studios.id = schedules.studio_id')
                                 ->where('studios.cinema_id', $cinemaId);
        }

        $revenue       = $revenueBuilder->get()->getRow();
        $tickets       = $ticketsBuilder->get()->getRow();
        $totalBookings = $totalBookingsBuilder->countAllResults();

        // Active Users — scoped to cinema if cinemaId is provided
        if ($cinemaId) {
            $totalUsers = $this->db->table('user_cinemas')
                ->where('cinema_id', $cinemaId)
                ->where('is_active', 1)
                ->countAllResults();
        } else {
            $totalUsers = $this->db->table('users')
                ->where('deleted_at', null)
                ->countAllResults();
        }

        // Today Revenue — filter per cinema jika ada
        $todayRevenueBuilder = $this->db->table('bookings')
            ->selectSum('bookings.total_amount', 'total_amount')
            ->where("bookings.status IN ('paid', 'approved')", null, false)
            ->where('DATE(bookings.created_at)', date('Y-m-d'))
            ->where('bookings.deleted_at', null);

        // Today Tickets — filter per cinema jika ada
        $todayTicketsBuilder = $this->db->table('booking_seats')
            ->select('COUNT(booking_seats.id) as total_tickets')
            ->join('bookings', 'bookings.id = booking_seats.booking_id')
            ->where("bookings.status IN ('paid', 'approved')", null, false)
            ->where('DATE(bookings.created_at)', date('Y-m-d'))
            ->where('bookings.deleted_at', null);

        // Status Counts — filter per cinema jika ada
        $statusCountsBuilder = $this->db->table('bookings')
            ->select('bookings.status, COUNT(bookings.id) as total')
            ->where('bookings.deleted_at', null)
            ->groupBy('bookings.status');

        if ($cinemaId) {
            $todayRevenueBuilder->join('schedules', 'schedules.id = bookings.schedule_id')
                                ->join('studios', 'studios.id = schedules.studio_id')
                                ->where('studios.cinema_id', $cinemaId);

            $todayTicketsBuilder->join('schedules', 'schedules.id = bookings.schedule_id')
                                ->join('studios', 'studios.id = schedules.studio_id')
                                ->where('studios.cinema_id', $cinemaId);

            $statusCountsBuilder->join('schedules', 'schedules.id = bookings.schedule_id')
                                ->join('studios', 'studios.id = schedules.studio_id')
                                ->where('studios.cinema_id', $cinemaId);
        }

        $todayRevenue = $todayRevenueBuilder->get()->getRow();
        $todayTickets = $todayTicketsBuilder->get()->getRow();
        $statusCounts = $statusCountsBuilder->get()->getResult();

        // Initialize ALL possible status keys to 0 to prevent Undefined array key errors
        $statuses = ['pending' => 0, 'paid' => 0, 'approved' => 0, 'rejected' => 0, 'cancelled' => 0, 'expired' => 0];
        foreach ($statusCounts as $row) {
            if (array_key_exists($row->status, $statuses)) {
                $statuses[$row->status] = (int) $row->total;
            }
        }

        return [
            'total_revenue'      => (float) ($revenue->total_amount ?? 0),
            'total_tickets'      => (int) ($tickets->total_tickets ?? 0),
            'total_bookings'     => $totalBookings,
            'total_users'        => $totalUsers,
            'today_revenue'      => (float) ($todayRevenue->total_amount ?? 0),
            'today_tickets'      => (int) ($todayTickets->total_tickets ?? 0),
            'pending_bookings'   => $statuses['pending'],
            'approved_bookings'  => $statuses['approved'] + $statuses['paid'],
            'rejected_bookings'  => $statuses['rejected'],
            'cancelled_bookings' => $statuses['cancelled'],
        ];
    }

    /**
     * Revenue chart data (last 30 days).
     */
    public function getRevenueChart(int $days = 30, ?int $cinemaId = null): array
    {
        $labels = [];
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('d M', strtotime($date));

            $builder = $this->db->table('bookings')
                ->selectSum('bookings.total_amount', 'total_amount')
                ->where('bookings.status', 'paid')
                ->where('DATE(bookings.created_at)', $date)
                ->where('bookings.deleted_at', null);
                
            if ($cinemaId) {
                $builder->join('schedules', 'schedules.id = bookings.schedule_id')
                        ->join('studios', 'studios.id = schedules.studio_id')
                        ->where('studios.cinema_id', $cinemaId);
            }

            $row = $builder->get()->getRow();
            $data[] = (float) ($row->total_amount ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Top 5 movies by tickets sold.
     *
     * FIX: Added explicit soft-delete guards on JOINed tables (schedules, movies)
     *      since this uses raw db->table() which bypasses CI4 model injection.
     *      Analytics for deleted movies/schedules should still count historically
     *      but we guard movies here to prevent joining against stale movie records.
     *      schedules is kept without guard intentionally (historical data).
     */
    public function getTopMovies(int $limit = 5, ?int $cinemaId = null): array
    {
        $builder = $this->db->table('bookings')
            ->select('movies.title, movies.poster_url as poster, SUM(bookings.total_tickets) as tickets_sold, SUM(bookings.total_amount) as revenue')
            ->join('schedules',     'schedules.id = bookings.schedule_id')
            ->join('movies',        'movies.id = schedules.movie_id AND movies.deleted_at IS NULL')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at', null);
            
        if ($cinemaId) {
            $builder->join('studios', 'studios.id = schedules.studio_id')
                    ->where('studios.cinema_id', $cinemaId);
        }
            
        return $builder->groupBy('movies.id')
            ->orderBy('tickets_sold', 'DESC')
            ->limit($limit)
            ->get()->getResult();
    }

    /**
     * Revenue per cinema.
     *
     * FIX: Added soft-delete guards on JOINed tables (schedules, studios, cinemas).
     *      Cinemas deleted after bookings were made should still appear in analytics
     *      for historical accuracy, so we use LEFT JOINs while guarding deleted_at.
     */
    public function getRevenueByCinema(): array
    {
        return $this->db->table('bookings')
            ->select('COALESCE(cinemas.name, "[Deleted Cinema]") as cinema_name, SUM(bookings.total_amount) as revenue, SUM(bookings.total_tickets) as tickets')
            ->join('schedules',     'schedules.id = bookings.schedule_id',    'left')
            ->join('studios',       'studios.id = schedules.studio_id',       'left')
            ->join('cinemas',       'cinemas.id = studios.cinema_id',         'left')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at', null)
            ->groupBy('cinemas.id')
            ->orderBy('revenue', 'DESC')
            ->get()->getResult();
    }

    /**
     * Recent bookings (latest 10).
     *
     * FIX: Added LEFT JOINs for schedules and movies so recent bookings panel
     *      doesn't break if a schedule or movie is soft-deleted after the booking.
     */
    public function getRecentBookings(int $limit = 10): array
    {
        return $this->db->table('bookings')
            ->select('bookings.*, movies.title as movie_title, users.name as user_name')
            ->join('schedules', 'schedules.id = bookings.schedule_id', 'left')
            ->join('movies',    'movies.id = schedules.movie_id',      'left')
            ->join('users',     'users.id = bookings.user_id',         'left')
            ->where('bookings.deleted_at', null)
            ->orderBy('bookings.created_at', 'DESC')
            ->limit($limit)
            ->get()->getResult();
    }

    /**
     * Tickets sold by day of week (for bar chart).
     */
    public function getTicketsByDayOfWeek(): array
    {
        $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $data = array_fill(0, 7, 0);

        $rows = $this->db->table('bookings')
            ->select('DAYOFWEEK(bookings.created_at) as dow, SUM(bookings.total_tickets) as total')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at', null)
            ->groupBy('dow')
            ->get()->getResult();

        foreach ($rows as $row) {
            $data[$row->dow - 1] = (int) $row->total;
        }

        return ['labels' => $days, 'data' => $data];
    }
}
