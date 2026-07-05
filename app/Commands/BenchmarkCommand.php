<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class BenchmarkCommand extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'app:benchmark';
    protected $description = 'Run a performance benchmark of the Cinema Application Core Components.';

    public function run(array $params)
    {
        CLI::write('Starting Performance Benchmark...', 'yellow');

        $timer = \Config\Services::timer();

        // 1. Benchmark Schedule Fetching (Read)
        $timer->start('db_read');
        $scheduleRepo = new \App\Repositories\ScheduleRepository();
        $scheduleRepo->getActiveSchedules();
        $timer->stop('db_read');
        
        CLI::write("DB Read (Active Schedules): " . $timer->getElapsedTime('db_read') . " seconds", 'green');

        // 2. Benchmark Booking Service Logic (Complex Transaction logic mockup)
        $timer->start('transaction_logic');
        // Simulating the time taken to instantiate and do internal logic without full DB write
        $bookingService = new \App\Services\BookingService();
        $timer->stop('transaction_logic');

        CLI::write("Transaction Logic Initialization: " . $timer->getElapsedTime('transaction_logic') . " seconds", 'green');

        CLI::write('Benchmark Completed.', 'cyan');
    }
}
