<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ArchivePastMovies extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'Movies';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'movies:archive-past';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Automatically change the status of now_playing movies to archived if they have no future schedules.';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'movies:archive-past';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        CLI::write('Checking for past movies to archive...', 'cyan');

        $db = \Config\Database::connect();
        
        $today = date('Y-m-d');
        
        $builder = $db->table('movies');
        $builder->select('id, title');
        $builder->where('status', 'now_playing');
        
        $subquery = $db->table('schedules')->select('movie_id')->where('show_date >=', $today);
        $builder->whereNotIn('id', $subquery);
        
        $moviesToArchive = $builder->get()->getResult();

        if (empty($moviesToArchive)) {
            CLI::write('No movies found to archive today.', 'green');
            return;
        }

        $movieIds = array_column($moviesToArchive, 'id');
        
        // Update the status
        $db->table('movies')
           ->whereIn('id', $movieIds)
           ->update(['status' => 'archived', 'updated_at' => date('Y-m-d H:i:s')]);

        CLI::write('Successfully archived ' . count($moviesToArchive) . ' movie(s):', 'green');
        foreach ($moviesToArchive as $movie) {
            CLI::write('- ' . $movie->title);
        }
    }
}
