<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\StaffInvitationService;

class StaffController extends BaseController
{
    protected StaffInvitationService $invitationService;

    public function __construct()
    {
        $this->invitationService = new StaffInvitationService();
    }

    /**
     * List all staff invitations pending admin verification
     */
    public function index()
    {
        // Must be super_admin to manage global staff approvals
        if (!hasRole('super_admin')) {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Unauthorized access.');
        }

        $db = \Config\Database::connect();

        // Pending invitations across all cinemas
        $invitations = $db->table('staff_invitations')
            ->select('staff_invitations.*, cinemas.name as cinema_name, users.name as invited_by_name')
            ->join('cinemas', 'cinemas.id = staff_invitations.cinema_id')
            ->join('users', 'users.id = staff_invitations.invited_by')
            ->where('staff_invitations.status', 'pending_admin')
            ->orderBy('staff_invitations.created_at', 'DESC')
            ->get()->getResult();

        return view('admin/staff/index', [
            'title'       => 'Staff Approvals',
            'breadcrumbs' => ['Staff Approvals' => '#'],
            'invitations' => $invitations,
        ]);
    }

    /**
     * Verify / Approve a pending invitation
     */
    public function verify(int $invitationId)
    {
        if (!hasRole('super_admin')) {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Unauthorized access.');
        }

        try {
            $this->invitationService->verifyByAdmin($invitationId, session()->get('userId'));
            return redirect()->to(base_url('admin/staff'))->with('success', 'Staff invitation approved successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject a pending invitation
     */
    public function reject(int $invitationId)
    {
        if (!hasRole('super_admin')) {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Unauthorized access.');
        }

        try {
            $this->invitationService->rejectByAdmin($invitationId, session()->get('userId'), 'Rejected by admin');
            return redirect()->to(base_url('admin/staff'))->with('success', 'Staff invitation rejected.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
