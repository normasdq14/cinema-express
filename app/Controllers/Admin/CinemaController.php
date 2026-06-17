<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\CinemaService;

class CinemaController extends BaseController
{
    protected CinemaService $cinemaService;

    public function __construct()
    {
        $this->cinemaService = new CinemaService();
    }

    public function index()
    {
        $filters = [
            'search' => $this->request->getGet('search'),
            'status' => $this->request->getGet('status'),
        ];

        $cinemas = $this->cinemaService->getAllCinemas($filters, 15);

        return view('admin/cinemas/index', [
            'title'       => 'Cinema Management',
            'breadcrumbs' => ['Cinemas' => '#'],
            'cinemas'     => $cinemas,
            'pager'       => $this->cinemaService->getPager(),
            'filters'     => $filters,
        ]);
    }

    public function create()
    {
        return view('admin/cinemas/form', [
            'title'       => 'Add New Cinema',
            'breadcrumbs' => ['Cinemas' => base_url('admin/cinemas'), 'Add New' => '#'],
            'cinema'      => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'address' => 'required|min_length[10]',
            'city'    => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->cinemaService->createCinema($this->request->getPost());
            return redirect()->to(base_url('admin/cinemas'))->with('success', 'Cinema created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $cinema = $this->cinemaService->getCinemaDetail((int) $id);
            return view('admin/cinemas/show', [
                'title'       => 'Cinema Detail',
                'breadcrumbs' => ['Cinemas' => base_url('admin/cinemas'), 'Detail' => '#'],
                'cinema'      => $cinema,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/cinemas'))->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $cinema = $this->cinemaService->getCinemaDetail((int) $id);
            return view('admin/cinemas/form', [
                'title'       => 'Edit Cinema',
                'breadcrumbs' => ['Cinemas' => base_url('admin/cinemas'), 'Edit' => '#'],
                'cinema'      => $cinema,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/cinemas'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'address' => 'required|min_length[10]',
            'city'    => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->cinemaService->updateCinema((int) $id, $this->request->getPost());
            return redirect()->to(base_url('admin/cinemas'))->with('success', 'Cinema updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->cinemaService->deleteCinema((int) $id);
            return redirect()->to(base_url('admin/cinemas'))->with('success', 'Cinema deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/cinemas'))->with('error', $e->getMessage());
        }
    }
}
