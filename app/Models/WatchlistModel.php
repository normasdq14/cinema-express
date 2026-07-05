<?php

namespace App\Models;

use CodeIgniter\Model;

class WatchlistModel extends Model
{
    protected $table            = 'watchlists';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'movie_id'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getUserWatchlist($userId)
    {
        return $this->select('watchlists.*, movies.title, movies.poster_url, movies.duration, movies.rating, movies.status')
                    ->join('movies', 'movies.id = watchlists.movie_id')
                    ->where('watchlists.user_id', $userId)
                    ->orderBy('watchlists.created_at', 'DESC')
                    ->findAll();
    }
}
