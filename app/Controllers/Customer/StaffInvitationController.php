<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\StaffInvitationService;
use App\Repositories\StaffInvitationRepository;

class StaffInvitationController extends BaseController
{
    protected StaffInvitationService $invitationService;
    protected StaffInvitationRepository $invitationRepo;

    public function __construct()
    {
        $this->invitationService = new StaffInvitationService();
        $this->invitationRepo = new StaffInvitationRepository();
    }

    /**
     * Show the acceptance page or redirect to login
     */
    public function accept(string $token)
    {
        // Find invitation
        $db = \Config\Database::connect();
        $invitation = $db->table('staff_invitations')
            ->select('staff_invitations.*, cinemas.name as cinema_name')
            ->join('cinemas', 'cinemas.id = staff_invitations.cinema_id')
            ->where('invitation_token', $token)
            ->get()->getRow();

        if (!$invitation || $invitation->status !== 'pending_user') {
            return redirect()->to('/')->with('error', 'Invalid or expired invitation link.');
        }

        // If user is not logged in, save token and redirect
        if (!session()->get('isLoggedIn')) {
            session()->set('pending_invitation_token', $token);
            return redirect()->to('/login')->with('info', "Please login or register using the email <b>{$invitation->email}</b> to accept your invitation.");
        }

        // Check if logged in user's email matches the invitation
        $userRepo = new \App\Repositories\UserRepository();
        $user = $userRepo->findById(session()->get('userId'));

        if ($user->email !== $invitation->email) {
            return redirect()->to('/profile')->with('error', "This invitation is for {$invitation->email}. You are logged in as {$user->email}. Please logout and login with the correct email.");
        }

        return view('customer/staff/accept_invitation', [
            'title' => 'Accept Invitation',
            'invitation' => $invitation
        ]);
    }

    /**
     * Process the acceptance
     */
    public function processAccept()
    {
        $token = $this->request->getPost('token');
        if (!$token) {
            return redirect()->to('/')->with('error', 'Missing token.');
        }

        try {
            $this->invitationService->acceptByUser($token, session()->get('userId'));
            
            // Clean up session
            session()->remove('pending_invitation_token');
            
            // Re-fetch invitation to get role and cinema_id
            $invitation = $this->invitationRepo->findByToken($token);
            if ($invitation) {
                // CRITICAL: Refresh session scope so filters allow access immediately
                \App\Services\UserScopeService::setActiveScope([
                    'scope_id'   => null,
                    'cinema_id'  => $invitation->cinema_id,
                    'role'       => $invitation->role,
                    'department' => $invitation->department,
                ]);

                if ($invitation->role === 'cashier') {
                    return redirect()->to('/admin/cashier')->with('success', 'Invitation accepted! Welcome to the team.');
                }
                return redirect()->to('/owner/dashboard')->with('success', 'Invitation accepted! Welcome to the team.');
            }

            return redirect()->to('/profile')->with('success', 'Invitation accepted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
