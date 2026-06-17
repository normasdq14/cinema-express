<?php

namespace App\Libraries;

use App\Repositories\PermissionRepository;

class AuthLibrary
{
    protected $permissions = [];
    protected $roles = [];
    protected $isLoaded = false;
    protected $userId = null;

    public function __construct()
    {
        $session = session();
        if ($session->get('isLoggedIn')) {
            $this->userId = $session->get('userId');
            $this->loadUserData();
        }
    }

    protected function loadUserData()
    {
        if ($this->isLoaded) return;
        
        if ($this->userId) {
            $permRepo = new PermissionRepository();
            
            // Load roles
            $rolesData = $permRepo->getRolesForUser($this->userId);
            foreach ($rolesData as $r) {
                $this->roles[] = $r->name;
            }

            // Load permissions
            $permsData = $permRepo->getPermissionsForUser($this->userId);
            foreach ($permsData as $p) {
                $this->permissions[] = $p->name;
            }
        }
        
        $this->isLoaded = true;
    }

    public function hasRole(string $roleName): bool
    {
        if (!$this->userId) return false;
        
        // Super admin has all roles implicitly
        if (in_array('super_admin', $this->roles)) return true;
        
        return in_array($roleName, $this->roles);
    }

    public function hasPermission(string $permissionName): bool
    {
        if (!$this->userId) return false;
        
        // Super admin has all permissions implicitly
        if (in_array('super_admin', $this->roles)) return true;
        
        return in_array($permissionName, $this->permissions);
    }

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function getPermissions(): array
    {
        return $this->permissions;
    }
}
