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

        $headerActions = '';
        if (can('cinemas.create')) {
            $headerActions = '
                <a href="'.base_url('admin/cinemas/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-plus"></i> Add Cinema
                </a>
            ';
        }

        return view('admin/cinemas/index', [
            'title'          => 'Cinema Management',
            'breadcrumbs'    => ['Cinemas' => '#'],
            'header_actions' => $headerActions,
            'cinemas'        => $cinemas,
            'pager'          => $this->cinemaService->getPager(),
            'filters'        => $filters,
        ]);
    }

    public function create()
    {
        $headerActions = '
            <a href="'.base_url('admin/cinemas').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/cinemas/form', [
            'title'          => 'Add New Cinema',
            'breadcrumbs'    => ['Cinemas' => base_url('admin/cinemas'), 'Add New' => '#'],
            'header_actions' => $headerActions,
            'cinema'         => null,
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
            $headerActions = '';
            if (can('cinemas.edit')) {
                $headerActions .= '
                    <a href="'.base_url('admin/cinemas/edit/'.$cinema->id).'" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                        <i class="fa-solid fa-pen"></i> Edit
                    </a>
                ';
            }
            $headerActions .= '
                <a href="'.base_url('admin/cinemas').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';
            return view('admin/cinemas/show', [
                'title'          => 'Cinema Detail',
                'breadcrumbs'    => ['Cinemas' => base_url('admin/cinemas'), 'Detail' => '#'],
                'header_actions' => $headerActions,
                'cinema'         => $cinema,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/cinemas'))->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $cinema = $this->cinemaService->getCinemaDetail((int) $id);
            $headerActions = '
                <a href="'.base_url('admin/cinemas').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';
            return view('admin/cinemas/form', [
                'title'          => 'Edit Cinema',
                'breadcrumbs'    => ['Cinemas' => base_url('admin/cinemas'), 'Edit' => '#'],
                'header_actions' => $headerActions,
                'cinema'         => $cinema,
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
