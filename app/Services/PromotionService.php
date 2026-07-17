<?php

namespace App\Services;

use App\Repositories\PromotionRepository;
use CodeIgniter\Files\File;

class PromotionService extends BaseService
{
    protected PromotionRepository $promotionRepo;

    public function __construct()
    {
        parent::__construct();
        $this->promotionRepo = new PromotionRepository();
    }

    public function getAllPromotions(array $filters = [], int $perPage = 15)
    {
        return $this->promotionRepo->getAllPromotions($filters, $perPage);
    }

    public function getPromotionDetail(int $id)
    {
        $promo = $this->promotionRepo->findById($id);
        if (!$promo) throw new \Exception("Promotion not found.");
        return $promo;
    }

    public function getActivePromotions()
    {
        return $this->promotionRepo->getActivePromotions();
    }

    public function createPromotion(array $data, $imageFile): int
    {
        $imageName = $this->handleImageUpload($imageFile);

        return $this->promotionRepo->create([
            'title'       => $data['title'],
            'description' => empty($data['description']) ? null : $data['description'],
            'banner_url'  => $imageName,
            'start_date'  => date('Y-m-d', strtotime($data['start_date'])),
            'end_date'    => date('Y-m-d', strtotime($data['end_date'])),
        ]);
    }

    public function updatePromotion(int $id, array $data, $imageFile): bool
    {
        $promo = $this->getPromotionDetail($id);
        $updateData = [
            'title'       => $data['title'],
            'description' => empty($data['description']) ? null : $data['description'],
            'start_date'  => date('Y-m-d', strtotime($data['start_date'])),
            'end_date'    => date('Y-m-d', strtotime($data['end_date'])),
        ];

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $updateData['banner_url'] = $this->handleImageUpload($imageFile);
            
            // Delete old image
            if (!empty($promo->banner_url) && file_exists(FCPATH . 'uploads/promotions/' . $promo->banner_url)) {
                unlink(FCPATH . 'uploads/promotions/' . $promo->banner_url);
            }
        }

        return $this->promotionRepo->update($id, $updateData);
    }

    public function deletePromotion(int $id): bool
    {
        return (bool) $this->promotionRepo->softDelete($id);
    }

    protected function handleImageUpload($file): string
    {
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/promotions', $newName);
            return $newName;
        }
        return '';
    }

    public function getPager()
    {
        return model(\App\Models\PromotionModel::class)->pager;
    }
}
