<?php

namespace App\Services;

use App\Events\StaffEvents;
use App\Policies\StaffPolicy;
use App\Entities\UserEntity;
use Exception;
use Config\Database;

class StaffManagementService extends BaseService
{
    /**
     * Single Source of Truth for creating a Staff Account and assigning them to a cinema.
     */
    public function createStaffAccount(array $data, int $cinemaId, int $ownerUserId): array
    {
        $db = Database::connect();
        
        $db->transStart();
        
        // 1. Generate Transaction UUID
        $transactionUuid = $this->generateUuid();
        
        // 2. Business Validation
        if (!StaffPolicy::canOwnerAssignRole($data['role_name'])) {
            throw new Exception("You are not authorized to create staff with role: " . $data['role_name']);
        }
        
        // Ensure email is unique
        $existing = $db->table('users')->where('email', $data['email'])->where('deleted_at', null)->get()->getRow();
        if ($existing) {
            throw new Exception("Email already registered.");
        }
        
        // 3. Repository Layer - Create Identity
        $tempPassword = bin2hex(random_bytes(4)); // 8 chars temp password
        $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
        
        $db->table('users')->insert([
            'name'                 => $data['name'],
            'email'                => $data['email'],
            'password'             => $hashedPassword,
            'phone'                => $data['phone'] ?? null,
            'account_status'       => 'active', // Identity is active
            'must_change_password' => 1,
            'created_at'           => date('Y-m-d H:i:s'),
            'updated_at'           => date('Y-m-d H:i:s'),
        ]);
        
        $userId = $db->insertID();
        
        // Insert into user_roles (Global Auth)
        $db->table('user_roles')->insert([
            'user_id'    => $userId,
            'role_id'    => $data['role_id'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        // Create Assignment (Employment History)
        $assignmentUuid = $this->generateUuid();
        $db->table('user_cinemas')->insert([
            'assignment_uuid'   => $assignmentUuid,
            'user_id'           => $userId,
            'cinema_id'         => $cinemaId,
            'role_id'           => $data['role_id'],
            'department_id'     => $data['department_id'],
            'is_primary'        => 1,
            'is_active'         => 1,
            'assignment_status' => 'active',
            'start_date'        => date('Y-m-d'),
            'assigned_by'       => $ownerUserId,
            'assigned_at'       => date('Y-m-d H:i:s'),
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);
        
        $assignmentId = $db->insertID();
        
        // 4. Audit Log
        AuditLogService::log(
            'create_staff',
            'staff_management',
            "Created staff account for {$data['email']} with role {$data['role_name']}",
            null,
            ['user_id' => $userId, 'assignment_id' => $assignmentId],
            'info',
            $assignmentUuid,
            $transactionUuid
        );
        
        // 5. Commit
        $db->transComplete();
        
        if ($db->transStatus() === false) {
            throw new Exception("Transaction failed while creating staff.");
        }
        
        // 6. Domain Events
        $eventData = [
            'transaction_uuid' => $transactionUuid,
            'user_id'          => $userId,
            'assignment_uuid'  => $assignmentUuid,
            'cinema_id'        => $cinemaId,
            'role_name'        => $data['role_name']
        ];
        \CodeIgniter\Events\Events::trigger('staff_created', $eventData);
        
        // Return temp password for UI fallback
        return [
            'user_id'       => $userId,
            'temp_password' => $tempPassword
        ];
    }
    
    /**
     * Transfer staff to another cinema
     */
    public function transferAssignment(int $assignmentId, int $destinationCinemaId, int $ownerUserId): void
    {
        $db = Database::connect();
        
        $db->transStart();
        $transactionUuid = $this->generateUuid();
        
        // Read old assignment
        $oldAssignment = $db->table('user_cinemas')->where('id', $assignmentId)->get()->getRow();
        if (!$oldAssignment) {
            throw new Exception("Assignment not found.");
        }
        
        // Close old assignment
        $db->table('user_cinemas')->where('id', $assignmentId)->update([
            'assignment_status' => 'transferred',
            'is_active'         => 0,
            'end_date'          => date('Y-m-d'),
            'updated_at'        => date('Y-m-d H:i:s')
        ]);
        
        // Create new assignment
        $newAssignmentUuid = $this->generateUuid();
        $db->table('user_cinemas')->insert([
            'assignment_uuid'   => $newAssignmentUuid,
            'user_id'           => $oldAssignment->user_id,
            'cinema_id'         => $destinationCinemaId,
            'role_id'           => $oldAssignment->role_id,
            'department_id'     => $oldAssignment->department_id,
            'is_primary'        => $oldAssignment->is_primary,
            'is_active'         => 1,
            'assignment_status' => 'active',
            'start_date'        => date('Y-m-d'),
            'assigned_by'       => $ownerUserId,
            'assigned_at'       => date('Y-m-d H:i:s'),
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ]);
        
        AuditLogService::log(
            'transfer_staff',
            'staff_management',
            "Transferred staff user_id {$oldAssignment->user_id} to cinema {$destinationCinemaId}",
            ['old_cinema_id' => $oldAssignment->cinema_id],
            ['new_cinema_id' => $destinationCinemaId],
            'info',
            $newAssignmentUuid,
            $transactionUuid
        );
        
        $db->transComplete();
        
        if ($db->transStatus() === false) {
            throw new Exception("Transaction failed during staff transfer.");
        }
        
        \CodeIgniter\Events\Events::trigger('staff_transferred', [
            'transaction_uuid' => $transactionUuid,
            'user_id'          => $oldAssignment->user_id,
            'old_cinema_id'    => $oldAssignment->cinema_id,
            'new_cinema_id'    => $destinationCinemaId
        ]);
    }

    public function suspend(int $assignmentId, int $ownerUserId): void
    {
        $this->updateLifecycleStatus($assignmentId, 'suspended', 'staff_suspended', $ownerUserId);
    }

    public function activate(int $assignmentId, int $ownerUserId): void
    {
        $this->updateLifecycleStatus($assignmentId, 'active', 'staff_activated', $ownerUserId);
    }
    
    public function archive(int $assignmentId, int $ownerUserId): void
    {
        $this->updateLifecycleStatus($assignmentId, 'archived', 'staff_archived', $ownerUserId, true);
    }

    private function updateLifecycleStatus(int $assignmentId, string $status, string $eventName, int $ownerUserId, bool $setEndDate = false): void
    {
        $db = Database::connect();
        $db->transStart();
        $transactionUuid = $this->generateUuid();
        
        $assignment = $db->table('user_cinemas')->where('id', $assignmentId)->get()->getRow();
        if (!$assignment) throw new Exception("Assignment not found.");
        
        $updateData = [
            'assignment_status' => $status,
            'is_active'         => ($status === 'active' ? 1 : 0),
            'updated_at'        => date('Y-m-d H:i:s')
        ];
        
        if ($setEndDate) {
            $updateData['end_date'] = date('Y-m-d');
        }
        
        $db->table('user_cinemas')->where('id', $assignmentId)->update($updateData);
        
        AuditLogService::log(
            "{$status}_staff",
            'staff_management',
            "Updated assignment {$assignmentId} status to {$status}",
            ['old_status' => $assignment->assignment_status],
            ['new_status' => $status],
            'warning',
            $assignment->assignment_uuid,
            $transactionUuid
        );
        
        $db->transComplete();
        
        if ($db->transStatus() === false) throw new Exception("Failed to update staff status.");
        
        \CodeIgniter\Events\Events::trigger($eventName, [
            'transaction_uuid' => $transactionUuid,
            'assignment_uuid'  => $assignment->assignment_uuid,
            'cinema_id'        => $assignment->cinema_id
        ]);
    }
    
    public function resetPassword(int $userId, int $ownerUserId): string
    {
        $db = Database::connect();
        $db->transStart();
        $transactionUuid = $this->generateUuid();
        
        $tempPassword = bin2hex(random_bytes(4)); // 8 chars temp password
        $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
        
        $db->table('users')->where('id', $userId)->update([
            'password'             => $hashedPassword,
            'must_change_password' => 1,
            'updated_at'           => date('Y-m-d H:i:s')
        ]);
        
        AuditLogService::log(
            'reset_password',
            'staff_management',
            "Reset password for user {$userId}",
            null,
            ['user_id' => $userId],
            'warning',
            null,
            $transactionUuid
        );
        
        $db->transComplete();
        if ($db->transStatus() === false) throw new Exception("Failed to reset password.");
        
        \CodeIgniter\Events\Events::trigger('password_reset', [
            'transaction_uuid' => $transactionUuid,
            'user_id'          => $userId
        ]);
        
        return $tempPassword;
    }

    /**
     * Generate a standard UUID v4.
     */
    private function generateUuid(): string
    {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}
