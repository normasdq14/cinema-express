<?php

namespace App\Models;

use CodeIgniter\Model;

class MovieReviewModel extends Model
{
    protected $table            = 'movie_reviews';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'movie_id',
        'user_id',
        'rating',
        'review_text'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get reviews for a specific movie with user information
     */
    public function getReviewsForMovie(int $movieId)
    {
        return $this->select('movie_reviews.*, users.name as user_name, users.id as review_user_id')
            ->join('users', 'users.id = movie_reviews.user_id')
            ->where('movie_reviews.movie_id', $movieId)
            ->orderBy('movie_reviews.created_at', 'DESC')
            ->findAll();
    }

    /**
     * Check if user has reviewed this movie
     */
    public function hasUserReviewed(int $movieId, int $userId): bool
    {
        return $this->where('movie_id', $movieId)
            ->where('user_id', $userId)
            ->countAllResults() > 0;
    }

    /**
     * Check if user has paid booking for this movie
     */
    public function hasUserPaidBookingForMovie(int $movieId, int $userId): bool
    {
        $db = \Config\Database::connect();
        
        $query = $db->table('bookings')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->where('bookings.user_id', $userId)
            ->where('schedules.movie_id', $movieId)
            ->where('bookings.status', 'paid')
            ->get();
            
        return $query->getNumRows() > 0;
    }
}
