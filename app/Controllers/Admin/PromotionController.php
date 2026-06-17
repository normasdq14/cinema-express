<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\PromotionService;

class PromotionController extends BaseController
{
    protected PromotionService $promotionService;

    public function __construct()
    {
        $this->promotionService = new PromotionService();
    }

    public function index()
    {
        $filters = [
            'search' => $this->request->getGet('search'),
            'status' => $this->request->getGet('status'),
        ];

        $promotions = $this->promotionService->getAllPromotions($filters, 15);

        return view('admin/promotions/index', [
            'title'       => 'Promotion Management',
            'breadcrumbs' => ['Promotions' => '#'],
            'promotions'  => $promotions,
            'pager'       => $this->promotionService->getPager(),
            'filters'     => $filters,
        ]);
    }

    public function create()
    {
        return view('admin/promotions/form', [
            'title'       => 'Add New Promotion',
            'breadcrumbs' => ['Promotions' => base_url('admin/promotions'), 'Add New' => '#'],
            'promotion'   => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'title'      => 'required|min_length[3]|max_length[150]',
            'start_date' => 'required|valid_date',
            'end_date'   => 'required|valid_date',
            'image'      => 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $image = $this->request->getFile('image');
            $this->promotionService->createPromotion($this->request->getPost(), $image);
            return redirect()->to(base_url('admin/promotions'))->with('success', 'Promotion created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $promotion = $this->promotionService->getPromotionDetail((int) $id);
            return view('admin/promotions/form', [
                'title'       => 'Edit Promotion',
                'breadcrumbs' => ['Promotions' => base_url('admin/promotions'), 'Edit' => '#'],
                'promotion'   => $promotion,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/promotions'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'title'      => 'required|min_length[3]|max_length[150]',
            'start_date' => 'required|valid_date',
            'end_date'   => 'required|valid_date',
        ];

        // Only validate image if provided
        if ($this->request->getFile('image')->isValid()) {
             $rules['image'] = 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $image = $this->request->getFile('image');
            $this->promotionService->updatePromotion((int) $id, $this->request->getPost(), $image);
            return redirect()->to(base_url('admin/promotions'))->with('success', 'Promotion updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->promotionService->deletePromotion((int) $id);
            return redirect()->to(base_url('admin/promotions'))->with('success', 'Promotion deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/promotions'))->with('error', $e->getMessage());
        }
    }
}
