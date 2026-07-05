<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Services\CinemaService;
use App\Services\CinemaContext;

class CinemaController extends BaseController
{
    protected CinemaService $cinemaService;

    public function __construct()
    {
        $this->cinemaService = new CinemaService();
    }

    public function index()
    {
        $cinemaId = CinemaContext::id();
        if (!$cinemaId) {
            return redirect()->to(base_url('owner/dashboard'))->with('error', 'No active cinema.');
        }

        try {
            $cinema = $this->cinemaService->getCinemaDetail($cinemaId);
            return view('owner/cinemas/form', [
                'title'       => 'My Cinema Profile',
                'breadcrumbs' => ['My Cinema' => '#'],
                'cinema'      => $cinema,
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('owner/dashboard'))->with('error', $e->getMessage());
        }
    }

    public function update()
    {
        $cinemaId = CinemaContext::id();
        if (!$cinemaId) {
            return redirect()->to(base_url('owner/dashboard'))->with('error', 'No active cinema.');
        }

        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'address' => 'required|min_length[10]',
            'city'    => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->cinemaService->updateCinema($cinemaId, $this->request->getPost());
            return redirect()->to(base_url('owner/cinema'))->with('success', 'Cinema profile updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
}
