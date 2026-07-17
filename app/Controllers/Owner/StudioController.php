<?php

namespace App\Controllers\Owner;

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

        return view('owner/studios/index', [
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
        return view('owner/studios/form', [
            'title'       => 'Add New Studio',
            'breadcrumbs' => ['Studios' => base_url('owner/studios'), 'Add New' => '#'],
            'studio'      => null,
            'cinemas'     => $this->studioService->getAllCinemas(),
        ]);
    }

    public function store()
    {
        $rules = [
            'cinema_id'     => 'required|integer',
            'name'          => 'required|min_length[2]|max_length[100]',
            'type'          => 'required|in_list[Regular,IMAX,Premium,4DX]',
            'total_rows'    => 'required|integer|greater_than[0]|less_than_equal_to[26]',
            'total_columns' => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $data = $this->request->getPost();
            $data['capacity'] = (int)$data['total_rows'] * (int)$data['total_columns'];
            $this->studioService->createStudio($data);
            return redirect()->to(base_url('owner/studios'))->with('success', 'Studio created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $studio = $this->studioService->getStudioDetail((int) $id);
            return view('owner/studios/form', [
                'title'       => 'Edit Studio',
                'breadcrumbs' => ['Studios' => base_url('owner/studios'), 'Edit' => '#'],
                'studio'      => $studio,
                'cinemas'     => $this->studioService->getAllCinemas(),
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('owner/studios'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'cinema_id'     => 'required|integer',
            'name'          => 'required|min_length[2]|max_length[100]',
            'type'          => 'required|in_list[Regular,IMAX,Premium,4DX]',
            'total_rows'    => 'required|integer|greater_than[0]|less_than_equal_to[26]',
            'total_columns' => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $data = $this->request->getPost();
            $data['capacity'] = (int)$data['total_rows'] * (int)$data['total_columns'];
            $this->studioService->updateStudio((int) $id, $data);
            return redirect()->to(base_url('owner/studios'))->with('success', 'Studio updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->studioService->deleteStudio((int) $id);
            return redirect()->to(base_url('owner/studios'))->with('success', 'Studio deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('owner/studios'))->with('error', $e->getMessage());
        }
    }
}
