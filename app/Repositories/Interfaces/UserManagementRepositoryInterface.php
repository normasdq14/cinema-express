<?php

namespace App\Repositories\Interfaces;

interface UserManagementRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email);
    public function getUserWithRolesAndMembership(int $id);
    public function getAllUsersWithRoles(array $filters = [], int $perPage = 15);
    public function assignRole(int $userId, int $roleId);
    public function removeRole(int $userId, int $roleId);
    public function syncRoles(int $userId, array $roleIds);
    public function getUserRoles(int $userId): array;
    public function ban(int $userId): bool;
    public function unban(int $userId): bool;
    public function updateMembership(int $userId, int $membershipLevelId): bool;
}
