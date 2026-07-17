<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Services\StaffManagementService;
use App\Services\UserScopeService;
use App\Policies\StaffPolicy;
use Config\Database;

class StaffController extends BaseController
{
    protected StaffManagementService $staffService;

    public function __construct()
    {
        $this->staffService = new StaffManagementService();
    }

    /**
     * List all staff assigned to this cinema
     */
    public function index()
    {
        $scope = UserScopeService::getActiveScope();
        $cinemaId = $scope['cinema_id'] ?? null;

        if (!$cinemaId) {
            return redirect()->to(base_url('owner/dashboard'))->with('error', 'No active cinema context.');
        }

        $db = Database::connect();

        $staff = $db->table('user_cinemas')
            ->select('user_cinemas.*, users.name, users.email, users.account_status, roles.name as role_name, departments.name as department_name, users.created_at as joined_at')
            ->join('users', 'users.id = user_cinemas.user_id')
            ->join('roles', 'roles.id = user_cinemas.role_id', 'left')
            ->join('departments', 'departments.id = user_cinemas.department_id', 'left')
            ->where('user_cinemas.cinema_id', $cinemaId)
            ->whereNotIn('user_cinemas.assignment_status', ['archived']) // Don't show archived
            ->where('users.deleted_at', null)
            ->orderBy('user_cinemas.created_at', 'DESC')
            ->get()->getResult();

        return view('owner/staff/index', [
            'title'       => 'Manage Staff',
            'breadcrumbs' => ['Staff' => '#'],
            'staff'       => $staff,
        ]);
    }

    /**
     * Show direct staff creation form
     */
    public function create()
    {
        $scope = UserScopeService::getActiveScope();
        if (empty($scope['cinema_id'])) {
            return redirect()->to(base_url('owner/dashboard'))->with('error', 'No active cinema context.');
        }

        $db = Database::connect();
        
        // Only load roles that owner is allowed to assign
        $roles = $db->table('roles')
            ->whereIn('name', StaffPolicy::ALLOWED_OWNER_ROLES)
            ->get()->getResult();
            
        $departments = $db->table('departments')->get()->getResult();

        return view('owner/staff/create', [
            'title'       => 'Add New Staff',
            'breadcrumbs' => ['Staff' => base_url('owner/staff'), 'Add' => '#'],
            'roles'       => $roles,
            'departments' => $departments,
        ]);
    }

    /**
     * Store new staff
     */
    public function store()
    {
        $scope = UserScopeService::getActiveScope();
        $cinemaId = $scope['cinema_id'] ?? null;
        
        if (!$cinemaId) {
            return redirect()->to(base_url('owner/dashboard'))->with('error', 'No active cinema context.');
        }

        $rules = [
            'name'          => 'required|min_length[3]|max_length[100]',
            'email'         => 'required|valid_email',
            'role_id'       => 'required|is_natural_no_zero',
            'department_id' => 'required|is_natural_no_zero',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = Database::connect();
        $role = $db->table('roles')->where('id', $this->request->getPost('role_id'))->get()->getRow();
        if (!$role || !StaffPolicy::canOwnerAssignRole($role->name)) {
            return redirect()->back()->withInput()->with('error', 'Invalid role selected.');
        }

        try {
            $result = $this->staffService->createStaffAccount(
                [
                    'name'          => $this->request->getPost('name'),
                    'email'         => $this->request->getPost('email'),
                    'phone'         => $this->request->getPost('phone'),
                    'role_id'       => $this->request->getPost('role_id'),
                    'department_id' => $this->request->getPost('department_id'),
                    'role_name'     => $role->name
                ],
                $cinemaId,
                session()->get('userId')
            );
            
            // Pass the temporary password to the view
            session()->setFlashdata('temp_password', $result['temp_password']);
            session()->setFlashdata('new_staff_email', $this->request->getPost('email'));

            return redirect()->to(base_url('owner/staff'))
                ->with('success', 'Staff account created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Suspend a staff assignment
     */
    public function suspend(int $assignmentId)
    {
        try {
            $this->staffService->suspend($assignmentId, session()->get('userId'));
            return redirect()->to(base_url('owner/staff'))->with('success', 'Staff suspended.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Activate a staff assignment
     */
    public function activate(int $assignmentId)
    {
        try {
            $this->staffService->activate($assignmentId, session()->get('userId'));
            return redirect()->to(base_url('owner/staff'))->with('success', 'Staff activated.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Archive a staff assignment
     */
    public function archive(int $assignmentId)
    {
        try {
            $this->staffService->archive($assignmentId, session()->get('userId'));
            return redirect()->to(base_url('owner/staff'))->with('success', 'Staff archived.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reset password for a staff user
     */
    public function resetPassword(int $userId)
    {
        try {
            $tempPassword = $this->staffService->resetPassword($userId, session()->get('userId'));
            
            session()->setFlashdata('temp_password', $tempPassword);
            session()->setFlashdata('reset_password_flag', true);
            
            return redirect()->to(base_url('owner/staff'))->with('success', 'Password reset successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
