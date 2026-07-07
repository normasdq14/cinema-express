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

        $headerActions = '';
        if (can('studios.create')) {
            $headerActions = '
            <a href="'.base_url('admin/studios/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                <i class="fa-solid fa-plus"></i> Add New Studio
            </a>
            ';
        }

        return view('admin/studios/index', [
            'title'          => 'Studio Management',
            'breadcrumbs'    => ['Studios' => '#'],
            'header_actions' => $headerActions,
            'studios'        => $studios,
            'cinemas'        => $this->studioService->getAllCinemas(),
            'pager'          => $this->studioService->getPager(),
            'filters'        => $filters,
        ]);
    }

    public function create()
    {
        $headerActions = '
        <a href="'.base_url('admin/studios').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
        ';

        return view('admin/studios/form', [
            'title'          => 'Add New Studio',
            'breadcrumbs'    => ['Studios' => base_url('admin/studios'), 'Add New' => '#'],
            'header_actions' => $headerActions,
            'studio'         => null,
            'cinemas'        => $this->studioService->getAllCinemas(),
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
            return redirect()->to(base_url('admin/studios'))->with('success', 'Studio created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $studio = $this->studioService->getStudioDetail((int) $id);
            $headerActions = '
            <a href="'.base_url('admin/studios').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
            ';

            return view('admin/studios/form', [
                'title'          => 'Edit Studio',
                'breadcrumbs'    => ['Studios' => base_url('admin/studios'), 'Edit' => '#'],
                'header_actions' => $headerActions,
                'studio'         => $studio,
                'cinemas'        => $this->studioService->getAllCinemas(),
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/studios'))->with('error', $e->getMessage());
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

    public function seats($id)
    {
        if (!can('studios.edit')) {
            return redirect()->to(base_url('admin/studios'))->with('error', 'Unauthorized access.');
        }

        try {
            $studio = $this->studioService->getStudioDetail((int) $id);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/studios'))->with('error', $e->getMessage());
        }

        $seatModel = new \App\Models\SeatModel();
        $seats = $seatModel->where('studio_id', $id)
                           ->orderBy('seat_row', 'ASC')
                           ->orderBy('LENGTH(seat_number)', 'ASC')
                           ->orderBy('seat_number', 'ASC')
                           ->findAll();
        
        $groupedSeats = [];
        foreach ($seats as $seat) {
            $groupedSeats[$seat->seat_row][] = $seat;
        }

        $data = [
            'title' => 'Manage Seats - ' . esc($studio->name),
            'studio' => $studio,
            'groupedSeats' => $groupedSeats
        ];

        return view('admin/studios/seats', $data);
    }

    public function toggleSeat($id)
    {
        if (!can('studios.edit')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $seatModel = new \App\Models\SeatModel();
        $seatId = $this->request->getPost('seat_id');
        
        if (!$seatId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid seat ID']);
        }

        $seat = $seatModel->where('studio_id', $id)->find($seatId);
        if (!$seat) {
            return $this->response->setJSON(['success' => false, 'message' => 'Seat not found']);
        }

        $newStatus = ($seat->status === 'active') ? 'maintenance' : 'active';
        $seatModel->update($seatId, ['status' => $newStatus]);

        return $this->response->setJSON([
            'success' => true, 
            'new_status' => $newStatus,
            'message' => 'Seat status updated successfully.'
        ]);
    }
}
