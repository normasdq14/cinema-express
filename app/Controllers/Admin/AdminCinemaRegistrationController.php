<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Repositories\CinemaRegistrationRepository;
use App\Services\CinemaRegistrationService;

class AdminCinemaRegistrationController extends BaseController
{
    protected CinemaRegistrationRepository $registrationRepo;
    protected CinemaRegistrationService $registrationService;

    public function __construct()
    {
        $this->registrationRepo = new CinemaRegistrationRepository();
        $this->registrationService = new CinemaRegistrationService();
    }

    public function index()
    {
        // Must be super_admin to access this
        if (!hasRole('super_admin')) {
            return redirect()->to('/admin/dashboard')->with('error', 'Unauthorized.');
        }

        $db = \Config\Database::connect();
        $registrations = $db->table('cinema_registrations')
            ->select('cinema_registrations.*, users.name as applicant_name, users.email as applicant_email')
            ->join('users', 'users.id = cinema_registrations.owner_user_id')
            ->orderBy('cinema_registrations.created_at', 'DESC')
            ->get()
            ->getResult();

        return view('admin/cinema_registrations/index', ['registrations' => $registrations]);
    }

    public function approve($id)
    {
        if (!hasRole('super_admin')) {
            return redirect()->to('/admin/dashboard')->with('error', 'Unauthorized.');
        }

        try {
            $approverId = session()->get('userId');
            $this->registrationService->approveRegistration($id, $approverId, 'Approved by Super Admin');
            return redirect()->back()->with('success', 'Registration approved. Cinema created in draft state.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function reject($id)
    {
        if (!hasRole('super_admin')) {
            return redirect()->to('/admin/dashboard')->with('error', 'Unauthorized.');
        }

        try {
            $approverId = session()->get('userId');
            $this->registrationService->rejectRegistration($id, $approverId, 'Rejected by Super Admin');
            return redirect()->back()->with('success', 'Registration rejected.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
