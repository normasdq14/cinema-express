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
     * Get summary stats cards
     */
    public function getSummaryStats(): array
    {
        // Total Revenue (paid only)
        $revenue = $this->db->table('bookings')
            ->selectSum('total_amount')
            ->where('status', 'paid')
            ->where('deleted_at IS NULL')
            ->get()->getRow();

        // Total Tickets Sold
        $tickets = $this->db->table('booking_seats')
            ->select('COUNT(booking_seats.id) as total_tickets')
            ->join('bookings', 'bookings.id = booking_seats.booking_id')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at IS NULL')
            ->get()->getRow();

        // Total Bookings (all statuses)
        $totalBookings = $this->db->table('bookings')
            ->where('deleted_at IS NULL')
            ->countAllResults();

        // Active Users (customer role)
        $totalUsers = $this->db->table('users')
            ->where('deleted_at IS NULL')
            ->countAllResults();

        // Today Revenue
        $todayRevenue = $this->db->table('bookings')
            ->selectSum('total_amount')
            ->where('status', 'paid')
            ->where('DATE(created_at)', date('Y-m-d'))
            ->where('deleted_at IS NULL')
            ->get()->getRow();

        // Today Tickets
        $todayTickets = $this->db->table('booking_seats')
            ->select('COUNT(booking_seats.id) as total_tickets')
            ->join('bookings', 'bookings.id = booking_seats.booking_id')
            ->where('bookings.status', 'paid')
            ->where('DATE(bookings.created_at)', date('Y-m-d'))
            ->where('bookings.deleted_at IS NULL')
            ->get()->getRow();

        return [
            'total_revenue'  => (float) ($revenue->total_amount ?? 0),
            'total_tickets'  => (int) ($tickets->total_tickets ?? 0),
            'total_bookings' => $totalBookings,
            'total_users'    => $totalUsers,
            'today_revenue'  => (float) ($todayRevenue->total_amount ?? 0),
            'today_tickets'  => (int) ($todayTickets->total_tickets ?? 0),
        ];
    }

    /**
     * Revenue chart data (last 30 days)
     */
    public function getRevenueChart(int $days = 30): array
    {
        $labels = [];
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('d M', strtotime($date));

            $row = $this->db->table('bookings')
                ->selectSum('total_amount')
                ->where('status', 'paid')
                ->where('DATE(created_at)', $date)
                ->where('deleted_at IS NULL')
                ->get()->getRow();

            $data[] = (float) ($row->total_amount ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Top 5 movies by tickets sold
     */
    public function getTopMovies(int $limit = 5): array
    {
        return $this->db->table('bookings')
            ->select('movies.title, movies.poster_url as poster, COUNT(booking_seats.id) as tickets_sold, SUM(bookings.total_amount) as revenue')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('booking_seats', 'booking_seats.booking_id = bookings.id', 'left')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at IS NULL')
            ->groupBy('movies.id')
            ->orderBy('tickets_sold', 'DESC')
            ->limit($limit)
            ->get()->getResult();
    }

    /**
     * Revenue per cinema
     */
    public function getRevenueByCinema(): array
    {
        return $this->db->table('bookings')
            ->select('cinemas.name as cinema_name, SUM(bookings.total_amount) as revenue, COUNT(booking_seats.id) as tickets')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('studios', 'studios.id = schedules.studio_id')
            ->join('cinemas', 'cinemas.id = studios.cinema_id')
            ->join('booking_seats', 'booking_seats.booking_id = bookings.id', 'left')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at IS NULL')
            ->groupBy('cinemas.id')
            ->orderBy('revenue', 'DESC')
            ->get()->getResult();
    }

    /**
     * Recent bookings (latest 10)
     */
    public function getRecentBookings(int $limit = 10): array
    {
        return $this->db->table('bookings')
            ->select('bookings.*, movies.title as movie_title, users.name as user_name')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('users', 'users.id = bookings.user_id')
            ->where('bookings.deleted_at IS NULL')
            ->orderBy('bookings.created_at', 'DESC')
            ->limit($limit)
            ->get()->getResult();
    }

    /**
     * Tickets sold by day of week (for bar chart)
     */
    public function getTicketsByDayOfWeek(): array
    {
        $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $data = array_fill(0, 7, 0);

        $rows = $this->db->table('bookings')
            ->select('DAYOFWEEK(bookings.created_at) as dow, COUNT(booking_seats.id) as total')
            ->join('booking_seats', 'booking_seats.booking_id = bookings.id', 'left')
            ->where('bookings.status', 'paid')
            ->where('bookings.deleted_at IS NULL')
            ->groupBy('dow')
            ->get()->getResult();

        foreach ($rows as $row) {
            $data[$row->dow - 1] = (int) $row->total;
        }

        return ['labels' => $days, 'data' => $data];
    }
}
