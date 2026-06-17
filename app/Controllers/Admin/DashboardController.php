<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\AnalyticsService;

class DashboardController extends BaseController
{
    public function index()
    {
        $analytics = new AnalyticsService();

        $data = [
            'title'          => 'Dashboard',
            'breadcrumbs'    => ['Overview' => '#'],
            'stats'          => $analytics->getSummaryStats(),
            'revenueChart'   => $analytics->getRevenueChart(30),
            'topMovies'      => $analytics->getTopMovies(5),
            'revenueByCinema'=> $analytics->getRevenueByCinema(),
            'recentBookings' => $analytics->getRecentBookings(10),
            'ticketsByDay'   => $analytics->getTicketsByDayOfWeek(),
        ];

        return view('admin/dashboard/index', $data);
    }
}
