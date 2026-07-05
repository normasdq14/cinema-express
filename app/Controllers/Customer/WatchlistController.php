<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\WatchlistModel;
use App\Models\MovieModel;

class WatchlistController extends BaseController
{
    protected $watchlistModel;
    protected $movieModel;

    public function __construct()
    {
        $this->watchlistModel = new WatchlistModel();
        $this->movieModel = new MovieModel();
    }

    public function index()
    {
        $userId = session('userId');
        $data['watchlists'] = $this->watchlistModel->getUserWatchlist($userId);
        
        return view('customer/watchlist/index', $data);
    }

    public function toggle()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Invalid request']);
        }

        $userId = session('userId');
        if (!$userId) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Please login to add movies to your watchlist.']);
        }

        $movieId = $this->request->getPost('movie_id');
        if (!$movieId) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'Movie ID is required']);
        }

        $movie = $this->movieModel->find($movieId);
        if (!$movie) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Movie not found']);
        }

        $existing = $this->watchlistModel->where('user_id', $userId)->where('movie_id', $movieId)->first();

        if ($existing) {
            $this->watchlistModel->delete($existing->id);
            return $this->response->setJSON(['status' => 'success', 'action' => 'removed', 'message' => 'Removed from watchlist']);
        } else {
            $this->watchlistModel->insert([
                'user_id' => $userId,
                'movie_id' => $movieId
            ]);
            return $this->response->setJSON(['status' => 'success', 'action' => 'added', 'message' => 'Added to watchlist']);
        }
    }
}
