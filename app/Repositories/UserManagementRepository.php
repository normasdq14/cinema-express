<?php

namespace App\Repositories;

use App\Models\UserModel;
use App\Repositories\Interfaces\UserManagementRepositoryInterface;

class UserManagementRepository extends BaseRepository implements UserManagementRepositoryInterface
{
    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function getUserWithRolesAndMembership(int $id)
    {
        $db = \Config\Database::connect();
        $user = $this->model->find($id);
        if (!$user) return null;

        $roles = $db->table('roles')
            ->select('roles.id, roles.name')
            ->join('user_roles', 'user_roles.role_id = roles.id')
            ->where('user_roles.user_id', $id)
            ->get()->getResult();

        $membership = null;
        if ($user->membership_level_id) {
            $membership = $db->table('membership_levels')
                ->where('id', $user->membership_level_id)
                ->get()->getRow();
        }

        return (object)[
            'user'       => $user,
            'roles'      => $roles,
            'membership' => $membership,
        ];
    }

    public function getAllUsersWithRoles(array $filters = [], int $perPage = 15)
    {
        $builder = $this->model;

        if (!empty($filters['search'])) {
            $builder = $builder->groupStart()
                ->like('name', $filters['search'])
                ->orLike('email', $filters['search'])
                ->groupEnd();
        }

        if (!empty($filters['status'])) {
            $builder = $builder->where('status', $filters['status']);
        }

        return $builder->paginate($perPage, 'default');
    }

    public function assignRole(int $userId, int $roleId)
    {
        $db = \Config\Database::connect();
        $exists = $db->table('user_roles')
            ->where('user_id', $userId)
            ->where('role_id', $roleId)
            ->countAllResults();

        if ($exists === 0) {
            $db->table('user_roles')->insert([
                'user_id'    => $userId,
                'role_id'    => $roleId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function removeRole(int $userId, int $roleId)
    {
        $db = \Config\Database::connect();
        $db->table('user_roles')
            ->where('user_id', $userId)
            ->where('role_id', $roleId)
            ->delete();
    }

    public function syncRoles(int $userId, array $roleIds)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // Remove all current roles
        $db->table('user_roles')->where('user_id', $userId)->delete();

        // Assign new roles
        $rows = [];
        foreach ($roleIds as $roleId) {
            $rows[] = [
                'user_id'    => $userId,
                'role_id'    => (int) $roleId,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        if (!empty($rows)) {
            $db->table('user_roles')->insertBatch($rows);
        }

        $db->transComplete();
        return $db->transStatus();
    }

    public function getUserRoles(int $userId): array
    {
        $db = \Config\Database::connect();
        return $db->table('roles')
            ->select('roles.id, roles.name')
            ->join('user_roles', 'user_roles.role_id = roles.id')
            ->where('user_roles.user_id', $userId)
            ->get()->getResult();
    }

    public function ban(int $userId): bool
    {
        return $this->model->update($userId, ['status' => 'banned']);
    }

    public function unban(int $userId): bool
    {
        return $this->model->update($userId, ['status' => 'active']);
    }

    public function updateMembership(int $userId, int $membershipLevelId): bool
    {
        return $this->model->update($userId, ['membership_level_id' => $membershipLevelId]);
    }
}
