<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\MovieReviewModel;

class ReviewController extends BaseController
{
    protected MovieReviewModel $reviewModel;

    public function __construct()
    {
        $this->reviewModel = new MovieReviewModel();
    }

    public function store()
    {
        $movieId = $this->request->getPost('movie_id');
        $rating = $this->request->getPost('rating');
        $reviewText = $this->request->getPost('review_text');
        $userId = session('userId');

        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda harus login untuk memberikan ulasan.'
            ]);
        }

        // Validate input
        if (!$movieId || !$rating || $rating < 1 || $rating > 5) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak valid.'
            ]);
        }

        // Check if user has already reviewed
        if ($this->reviewModel->hasUserReviewed($movieId, $userId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda sudah memberikan ulasan untuk film ini.'
            ]);
        }

        // Check if user has actually paid for a booking for this movie
        if (!$this->reviewModel->hasUserPaidBookingForMovie($movieId, $userId)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda harus membeli tiket dan menonton film ini terlebih dahulu sebelum memberikan ulasan.'
            ]);
        }

        try {
            $this->reviewModel->insert([
                'movie_id' => $movieId,
                'user_id' => $userId,
                'rating' => $rating,
                'review_text' => $reviewText,
            ]);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Ulasan berhasil disimpan. Terima kasih!'
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }

    public function apiGetReviews($movieId)
    {
        $reviews = $this->reviewModel->getReviewsForMovie((int)$movieId);
        return $this->response->setJSON([
            'success' => true,
            'data' => $reviews
        ]);
    }
}
