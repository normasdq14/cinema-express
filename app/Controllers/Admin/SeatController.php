<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\SeatService;

class SeatController extends BaseController
{
    protected SeatService $seatService;

    public function __construct()
    {
        $this->seatService = new SeatService();
    }

    public function index()
    {
        $filters = [
            'cinema_id' => $this->request->getGet('cinema_id'),
            'studio_id' => $this->request->getGet('studio_id'),
        ];

        $seats = $this->seatService->getAllSeats($filters, 50); // Show more seats per page
        $cinemas = $this->seatService->getAllCinemas();
        
        $studios = [];
        if (!empty($filters['cinema_id'])) {
            $studios = $this->seatService->getStudiosByCinema($filters['cinema_id']);
        }

        return view('admin/seats/index', [
            'title'       => 'Seat Management',
            'breadcrumbs' => ['Seats' => '#'],
            'seats'       => $seats,
            'cinemas'     => $cinemas,
            'studios'     => $studios,
            'pager'       => $this->seatService->getPager(),
            'filters'     => $filters,
        ]);
    }

    public function generate()
    {
        $cinemaId = $this->request->getGet('cinema_id');
        $cinemas = $this->seatService->getAllCinemas();
        $studios = [];

        if ($cinemaId) {
            $studios = $this->seatService->getStudiosByCinema($cinemaId);
        }

        return view('admin/seats/generate', [
            'title'       => 'Generate Seats',
            'breadcrumbs' => ['Seats' => base_url('admin/seats'), 'Generate' => '#'],
            'cinemas'     => $cinemas,
            'studios'     => $studios,
            'selectedCinemaId' => $cinemaId
        ]);
    }

    public function processGenerate()
    {
        $studioId = $this->request->getPost('studio_id');
        $rowsData = $this->request->getPost('rows'); // Array of rows e.g. ['A' => ['cols' => 10, 'type' => 'regular']]

        if (!$studioId || empty($rowsData)) {
            return redirect()->back()->withInput()->with('error', 'Please select a studio and define at least one row.');
        }

        try {
            $total = $this->seatService->generateSeats((int)$studioId, $rowsData);
            return redirect()->to(base_url('admin/seats?studio_id='.$studioId))->with('success', "Successfully generated $total seats.");
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function toggle($id)
    {
        $status = $this->request->getGet('status'); // 'active' or 'maintenance'
        if (in_array($status, ['active', 'maintenance'])) {
            $this->seatService->toggleSeatStatus((int)$id, $status);
        }
        return redirect()->back()->with('success', 'Seat status updated.');
    }

    public function delete($id)
    {
        $this->seatService->deleteSeat((int)$id);
        return redirect()->back()->with('success', 'Seat deleted.');
    }

    // API endpoint for fetching studios via AJAX
    public function apiGetStudios($cinemaId)
    {
        $studios = $this->seatService->getStudiosByCinema((int)$cinemaId);
        return $this->response->setJSON($studios);
    }
}
