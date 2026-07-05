<?php

namespace App\Services;

use App\Repositories\CinemaRegistrationRepository;
use App\Repositories\CinemaRepository;
use App\Repositories\UserRepository;

class CinemaRegistrationService extends BaseService
{
    protected CinemaRegistrationRepository $registrationRepo;
    protected CinemaRepository $cinemaRepo;
    protected UserRepository $userRepo;
    protected ApprovalLogService $approvalService;

    public function __construct()
    {
        parent::__construct();
        $this->registrationRepo = new CinemaRegistrationRepository();
        $this->cinemaRepo = new CinemaRepository();
        $this->userRepo = new UserRepository();
        $this->approvalService = new ApprovalLogService();
    }

    public function submitRegistration(int $userId, array $data)
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $data['user_id'] = $userId;
        $registrationId = $this->registrationRepo->createRegistration($data);

        // Record initial submission log
        $this->approvalService->logAction('cinema_registration', $registrationId, $userId, 'submit', 'Owner submitted cinema registration');

        $db->transComplete();
        return $registrationId;
    }

    public function approveRegistration(int $registrationId, int $approverId, ?string $notes = null)
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $registration = $this->registrationRepo->findById($registrationId);
        if (!$registration || $registration->status !== 'pending') {
            throw new \Exception('Invalid registration or not in pending state.');
        }

        // 1. Update registration status
        $this->registrationRepo->updateStatus($registrationId, 'approved');

        // 2. Log approval
        $this->approvalService->logAction('cinema_registration', $registrationId, $approverId, 'approve', $notes);

        // Resolve city_id
        $city = $db->table('cities')->where('name', $registration->city)->get()->getRow();
        if ($city) {
            $cityId = $city->id;
        } else {
            $db->table('cities')->insert([
                'name' => $registration->city,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $cityId = $db->insertID();
        }

        // 3. Create Cinema
        $cinemaId = $this->cinemaRepo->create([
            'name' => $registration->cinema_name,
            'address' => $registration->address,
            'city_id' => $cityId,
            'owner_user_id' => $registration->owner_user_id,
            'registration_id' => $registrationId
        ]);

        $role = $db->table('roles')->where('name', 'owner')->get()->getRow();
        $department = $db->table('departments')->where('name', 'Owner')->get()->getRow();
        $assignmentUuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        // 4. Bind Owner to Cinema Scope (user_cinemas)
        $db->table('user_cinemas')->insert([
            'assignment_uuid' => $assignmentUuid,
            'user_id' => $registration->owner_user_id,
            'cinema_id' => $cinemaId,
            'role_id' => $role ? $role->id : 4,
            'department_id' => $department ? $department->id : 1,
            'is_primary' => 1,
            'is_active' => 1,
            'assignment_status' => 'active',
            'start_date' => date('Y-m-d'),
            'assigned_by' => $approverId,
            'assigned_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // 5. Update user account_status to active (if pending)
        $user = $this->userRepo->findById($registration->owner_user_id);
        if ($user && $user->account_status === 'pending') {
            $this->userRepo->update($user->id, ['account_status' => 'active']);
        }

        $db->transComplete();
        return $cinemaId;
    }

    public function rejectRegistration(int $registrationId, int $approverId, string $notes)
    {
        $db = \Config\Database::connect();
        $db->transException(true)->transStart();

        $this->registrationRepo->updateStatus($registrationId, 'rejected');
        $this->approvalService->logAction('cinema_registration', $registrationId, $approverId, 'reject', $notes);

        $db->transComplete();
    }
}
