<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ScheduleService;

class ScheduleController extends BaseController
{
    protected ScheduleService $scheduleService;

    public function __construct()
    {
        $this->scheduleService = new ScheduleService();
    }

    public function index()
    {
        $filters = [
            'movie_id'  => $this->request->getGet('movie_id'),
            'cinema_id' => $this->request->getGet('cinema_id'),
            'date'      => $this->request->getGet('date'),
        ];

        $schedules = $this->scheduleService->getAllSchedules($filters, 15);

        $headerActions = '';
        if (can('schedules.create')) {
            $headerActions = '
                <a href="'.base_url('admin/schedules/create').'" class="inline-flex items-center gap-2 bg-primary hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow shadow-primary/30 transition-all">
                    <i class="fa-solid fa-plus"></i> Add Schedule
                </a>
            ';
        }

        return view('admin/schedules/index', [
            'title'          => 'Schedule Management',
            'breadcrumbs'    => ['Schedules' => '#'],
            'header_actions' => $headerActions,
            'schedules'      => $schedules,
            'movies'         => $this->scheduleService->getAllMovies(),
            'cinemas'        => $this->scheduleService->getAllCinemas(),
            'pager'          => $this->scheduleService->getPager(),
            'filters'        => $filters,
        ]);
    }

    public function create()
    {
        $headerActions = '
            <a href="'.base_url('admin/schedules').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        ';

        return view('admin/schedules/form', [
            'title'            => 'Add New Schedule',
            'breadcrumbs'      => ['Schedules' => base_url('admin/schedules'), 'Add New' => '#'],
            'header_actions'   => $headerActions,
            'schedule'         => null,
            'movies'           => $this->scheduleService->getAllMovies(),
            'cinemas'          => $this->scheduleService->getAllCinemas(),
            'selectedCinemaId' => null,
            'studios'          => []
        ]);
    }

    public function store()
    {
        $rules = [
            'movie_id'   => 'required|integer',
            'studio_id'  => 'required|integer',
            'show_date'  => 'required|valid_date[Y-m-d]',
            'start_time' => 'required',
            'end_time'   => 'required',
            'price'      => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->scheduleService->createSchedule($this->request->getPost());
            return redirect()->to(base_url('admin/schedules'))->with('success', 'Schedule created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $schedule = $this->scheduleService->getScheduleDetail((int) $id);
            $selectedCinemaId = $schedule->cinema->id ?? null;
            $studios = $selectedCinemaId ? $this->scheduleService->getStudiosByCinema($selectedCinemaId) : [];

            $headerActions = '
                <a href="'.base_url('admin/schedules').'" class="inline-flex items-center gap-2 bg-card hover:bg-zinc-700 border border-zinc-700 text-zinc-400 text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left"></i> Back
                </a>
            ';

            return view('admin/schedules/form', [
                'title'            => 'Edit Schedule',
                'breadcrumbs'      => ['Schedules' => base_url('admin/schedules'), 'Edit' => '#'],
                'header_actions'   => $headerActions,
                'schedule'         => $schedule,
                'movies'           => $this->scheduleService->getAllMovies(),
                'cinemas'          => $this->scheduleService->getAllCinemas(),
                'selectedCinemaId' => $selectedCinemaId,
                'studios'          => $studios
            ]);
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/schedules'))->with('error', $e->getMessage());
        }
    }

    public function update($id)
    {
        $rules = [
            'movie_id'   => 'required|integer',
            'studio_id'  => 'required|integer',
            'show_date'  => 'required|valid_date[Y-m-d]',
            'start_time' => 'required',
            'end_time'   => 'required',
            'price'      => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->scheduleService->updateSchedule((int) $id, $this->request->getPost());
            return redirect()->to(base_url('admin/schedules'))->with('success', 'Schedule updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $this->scheduleService->deleteSchedule((int) $id);
            return redirect()->to(base_url('admin/schedules'))->with('success', 'Schedule deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->to(base_url('admin/schedules'))->with('error', $e->getMessage());
        }
    }
}
