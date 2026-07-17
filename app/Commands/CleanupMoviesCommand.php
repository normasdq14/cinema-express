<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CleanupMoviesCommand extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'app:cleanup-movies';
    protected $description = 'Soft delete movies whose latest schedules have already passed.';

    public function run(array $params)
    {
        CLI::write('Scanning for expired movies...', 'yellow');

        $db = \Config\Database::connect();
        
        // Find movies where their most recent schedule is strictly in the past.
        // We only target movies that actually have schedules.
        $subQuery = $db->table('schedules')
            ->select('movie_id')
            ->groupBy('movie_id')
            ->having('MAX(show_date) <', date('Y-m-d'))
            ->getCompiledSelect();

        $moviesToArchive = $db->table('movies')
            ->where("id IN ($subQuery)", null, false)
            ->where('deleted_at', null)
            ->get()->getResult();

        if (empty($moviesToArchive)) {
            CLI::write('No expired movies found. Everything is up to date.', 'green');
            return;
        }

        $count = 0;
        foreach ($moviesToArchive as $movie) {
            CLI::write("Archiving Movie: {$movie->title} (ID: {$movie->id})", 'cyan');
            
            $db->table('movies')
                ->where('id', $movie->id)
                ->update(['deleted_at' => date('Y-m-d H:i:s')]);
            $count++;
        }

        CLI::write("Successfully archived $count expired movies.", 'green');
    }
}
