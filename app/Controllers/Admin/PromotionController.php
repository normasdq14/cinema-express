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

        $headerActions = '';
        if (can('promotions.create')) {
            $headerActions = '
                <a href="'.base_url('admin/promotions/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-plus"></i> Add Promotion
                </a>
            ';
        }

        return view('admin/promotions/index', [
            'title'          => 'Promotion Management',
            'breadcrumbs'    => ['Promotions' => '#'],
            'header_actions' => $headerActions,
            'promotions'     => $promotions,
            'pager'          => $this->promotionService->getPager(),
            'filters'        => $filters,
        ]);
    }

    public function create()
    {
        $headerActions = '
            <a href="'.base_url('admin/promotions').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/promotions/form', [
            'title'          => 'Add New Promotion',
            'breadcrumbs'    => ['Promotions' => base_url('admin/promotions'), 'Add New' => '#'],
            'header_actions' => $headerActions,
            'promotion'      => null,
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
            $headerActions = '
                <a href="'.base_url('admin/promotions').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';

            return view('admin/promotions/form', [
                'title'          => 'Edit Promotion',
                'breadcrumbs'    => ['Promotions' => base_url('admin/promotions'), 'Edit' => '#'],
                'header_actions' => $headerActions,
                'promotion'      => $promotion,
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
