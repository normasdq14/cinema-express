<?php

namespace App\Services;

use App\Repositories\StaffInvitationRepository;
use App\Repositories\UserRepository;
use App\Repositories\CinemaRepository;

class StaffInvitationService extends BaseService
{
    protected StaffInvitationRepository $invitationRepo;
    protected ApprovalLogService $approvalService;
    protected UserRepository $userRepo;

    public function __construct()
    {
        parent::__construct();
        $this->invitationRepo = new StaffInvitationRepository();
        $this->approvalService = new ApprovalLogService();
        $this->userRepo = new UserRepository();
    }

    public function inviteStaff(int $cinemaId, int $ownerId, string $email, string $role, string $department)
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $token = bin2hex(random_bytes(32));
        $invitationId = $this->invitationRepo->createInvitation([
            'cinema_id'  => $cinemaId,
            'email'      => $email,
            'role'       => $role,
            'department' => $department,
            'invited_by' => $ownerId,
            'token'      => $token
        ]);

        $this->approvalService->logAction('staff_invitation', $invitationId, $ownerId, 'invite', 'Owner invited staff, pending Admin verification');

        $db->transComplete();
        return $invitationId;
    }

    public function verifyByAdmin(int $invitationId, int $adminId, ?string $notes = null)
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $invitation = $this->invitationRepo->findById($invitationId);
        if (!$invitation || $invitation->status !== 'pending_admin') {
            throw new \Exception('Invalid invitation or not pending admin verification.');
        }

        $this->invitationRepo->updateStatus($invitationId, 'pending_user');
        $this->approvalService->logAction('staff_invitation', $invitationId, $adminId, 'verify_admin', $notes);

        // TODO: Send email to the invited user with the token link

        $db->transComplete();
    }

    public function rejectByAdmin(int $invitationId, int $adminId, string $notes)
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $this->invitationRepo->updateStatus($invitationId, 'rejected');
        $this->approvalService->logAction('staff_invitation', $invitationId, $adminId, 'reject_admin', $notes);

        $db->transComplete();
    }

    public function acceptByUser(string $token, int $userId)
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $invitation = $this->invitationRepo->findByToken($token);
        if (!$invitation || $invitation->status !== 'pending_user') {
            throw new \Exception('Invalid or expired invitation token.');
        }

        $user = $this->userRepo->findById($userId);
        if ($user->email !== $invitation->email) {
            throw new \Exception('This invitation is not for your email address.');
        }

        // 1. Update invitation status
        $this->invitationRepo->updateStatus($invitation->id, 'accepted');

        // 2. Add to user_cinemas
        $db->table('user_cinemas')->insert([
            'user_id' => $userId,
            'cinema_id' => $invitation->cinema_id,
            'role' => $invitation->role,
            'department' => $invitation->department,
            'is_primary' => 1,
            'is_active' => 1,
            'assignment_status' => 'active',
            'start_date' => date('Y-m-d'),
            'assigned_by' => $invitation->invited_by,
            'assigned_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // 3. Add role to user_roles (so hasRole() works globally)
        $roleRecord = $db->table('roles')->where('name', $invitation->role)->get()->getRow();
        if ($roleRecord) {
            // Check if user already has this role
            $existingRole = $db->table('user_roles')
                ->where('user_id', $userId)
                ->where('role_id', $roleRecord->id)
                ->get()->getRow();
            
            if (!$existingRole) {
                $db->table('user_roles')->insert([
                    'user_id'    => $userId,
                    'role_id'    => $roleRecord->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        $this->approvalService->logAction('staff_invitation', $invitation->id, $userId, 'accept_user', 'User accepted invitation');

        $db->transComplete();
    }
}
