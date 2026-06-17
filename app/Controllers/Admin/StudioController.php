<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\StudioService;

class StudioController extends BaseController
{
    protected StudioService $studioService;

    public function __construct()
    {
        $this->studioService = new StudioService();
    }

    public function index()
    {
        $filters = [
            'search'    => $this->request->getGet('search'),
            'cinema_id' => $this->request->getGet('cinema_id'),
            'type'      => $this->request->getGet('type'),
        ];

        $studios = $this->studioService->getAllStudios($filters, 15);

        return view('admin/studios/index', [
            'title'       => 'Studio Management',
            'breadcrumbs' => ['Studios' => '#'],
            'studios'     => $studios,
            'cinemas'     => $this->studioService->getAllCinemas(),
            'pager'       => $this->studioService->getPager(),
            'filters'     => $filters,
        ]);
    }

    public function create()
    {
        return view('admin/studios/form', [
            'title'       => 'Add New Studio',
            'breadcrumbs' => ['Studios' => base_url('admin/studios'), 'Add New' => '#'],
            'studio'      => null,
            'cinemas'     => $this->studioService->getAllCinemas(),
        ]);
    }

    public function store()
    {
        $rules = [
            'cinema_id' => 'required|integer',
            'name'      => 'required|min_length[2]|max_length[100]',
            'type'      => 'required|in_list[standard,imax,premiere,4dx]',
            'capacity'  => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->studioService->createStudio($this->request->getPost());
            return redirect()->to(base_url('admin/studios'))->with('success', 'Studio created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $studio = $this->studioService->getStudioDetail((int) $id);
            return view('admin/studios/form', [
                'title'       => 'Edit Studio',
                'breadcrumbs' => ['Studios' => base_url('admin/studios'), 'Edit' => '#'],
                'studio'      => $studio,
                'cinemas'     => $this->studioService->getAllCinemas(),
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/studios'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'cinema_id' => 'required|integer',
            'name'      => 'required|min_length[2]|max_length[100]',
            'type'      => 'required|in_list[standard,imax,premiere,4dx]',
            'capacity'  => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->studioService->updateStudio((int) $id, $this->request->getPost());
            return redirect()->to(base_url('admin/studios'))->with('success', 'Studio updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->studioService->deleteStudio((int) $id);
            return redirect()->to(base_url('admin/studios'))->with('success', 'Studio deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/studios'))->with('error', $e->getMessage());
        }
    }
}
