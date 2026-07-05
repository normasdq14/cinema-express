<?php

namespace App\Services;

use App\Models\MembershipLevelModel;
use App\Models\RoleModel;
use App\Repositories\UserManagementRepository;

class UserManagementService extends BaseService
{
    protected UserManagementRepository $userRepo;
    protected RoleModel $roleModel;
    protected MembershipLevelModel $membershipModel;

    public function __construct()
    {
        parent::__construct();
        $this->userRepo        = new UserManagementRepository();
        $this->roleModel       = new RoleModel();
        $this->membershipModel = new MembershipLevelModel();
    }

    public function getAllUsers(array $filters = [], int $perPage = 15)
    {
        return $this->userRepo->getAllUsersWithRoles($filters, $perPage);
    }

    public function getUserDetail(int $id)
    {
        $detail = $this->userRepo->getUserWithRolesAndMembership($id);
        if (!$detail) {
            throw new \Exception('User not found.');
        }
        return $detail;
    }

    public function createUser(array $data): int
    {
        // Validate unique email
        if ($this->userRepo->findByEmail($data['email'])) {
            throw new \Exception('Email is already registered.');
        }

        $entity = new \App\Entities\UserEntity();
        $entity->fill([
            'name'   => $data['name'],
            'email'  => $data['email'],
            'phone'  => $data['phone'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);
        $entity->setPassword($data['password']);

        $this->db->transStart();

        $userId = $this->userRepo->create($entity->toArray());

        // Assign roles
        $roleIds = $data['roles'] ?? [];
        if (!empty($roleIds)) {
            $this->userRepo->syncRoles($userId, $roleIds);
        } else {
            // Default: assign customer role
            $customerRole = $this->roleModel->where('name', 'customer')->first();
            if ($customerRole) {
                $this->userRepo->assignRole($userId, $customerRole->id);
            }
        }

        $this->db->transComplete();

        if (!$this->db->transStatus()) {
            throw new \Exception('Failed to create user.');
        }

        return $userId;
    }

    public function updateUser(int $id, array $data): bool
    {
        $updateData = [
            'name'   => $data['name'],
            'phone'  => $data['phone'] ?? null,
            'status' => $data['status'] ?? 'active',
        ];

        if (!empty($data['password'])) {
            $entity = new \App\Entities\UserEntity();
            $entity->setPassword($data['password']);
            $updateData['password'] = $entity->password;
        }

        $this->db->transStart();

        $this->userRepo->update($id, $updateData);

        // Sync roles if provided
        if (isset($data['roles'])) {
            $this->userRepo->syncRoles($id, $data['roles']);
        }

        // Update membership if provided
        if (!empty($data['membership_level_id'])) {
            $this->userRepo->updateMembership($id, (int) $data['membership_level_id']);
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    public function deleteUser(int $id): bool
    {
        // Safety: don't allow deleting yourself (super_admin check)
        $userRoles = $this->userRepo->getUserRoles($id);
        foreach ($userRoles as $r) {
            if ($r->name === 'super_admin') {
                throw new \Exception('Cannot delete a Super Admin account.');
            }
        }
        return (bool) $this->userRepo->softDelete($id);
    }

    public function banUser(int $id): bool
    {
        return $this->userRepo->ban($id);
    }

    public function unbanUser(int $id): bool
    {
        return $this->userRepo->unban($id);
    }

    public function getAllRoles()
    {
        return $this->roleModel->findAll();
    }

    public function getAllMembershipLevels()
    {
        return $this->membershipModel->findAll();
    }

    public function updateMembership(int $userId, int $membershipLevelId): bool
    {
        return $this->userRepo->updateMembership($userId, $membershipLevelId);
    }

    // Profile update (self)
    public function updateProfile(int $userId, array $data): bool
    {
        $updateData = [
            'name'  => $data['name'],
            'phone' => $data['phone'] ?? null,
        ];

        if (!empty($data['password'])) {
            $entity = new \App\Entities\UserEntity();
            $entity->setPassword($data['password']);
            $updateData['password'] = $entity->password;
        }

        return $this->userRepo->update($userId, $updateData);
    }
}
