<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\MovieService;

class GenreController extends BaseController
{
    protected MovieService $movieService;

    public function __construct()
    {
        $this->movieService = new MovieService();
    }

    public function index()
    {
        return view('admin/genres/index', [
            'title'       => 'Genre Management',
            'breadcrumbs' => ['Movies' => base_url('admin/movies'), 'Genres' => '#'],
            'genres'      => $this->movieService->getAllGenres(),
        ]);
    }

    public function store()
    {
        $rules = ['name' => 'required|min_length[2]|max_length[100]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->movieService->createGenre($this->request->getPost('name'));
            return redirect()->to(base_url('admin/genres'))->with('success', 'Genre added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        $this->movieService->deleteGenre((int) $id);
        return redirect()->to(base_url('admin/genres'))->with('success', 'Genre deleted.');
    }
}
