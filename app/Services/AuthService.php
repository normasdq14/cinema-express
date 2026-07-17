<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\Interfaces\AuthServiceInterface;

class AuthService extends BaseService implements AuthServiceInterface
{
    protected UserRepositoryInterface $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        parent::__construct();
        $this->userRepo = $userRepo;
    }

    public function register(array $data)
    {
        $db = \Config\Database::connect();
        
        try {
            $db->transException(true)->transStart();

            // Set default membership if user didn't provide one
            if (empty($data['membership_level_id'])) {
                $defaultMembership = $db->table('membership_levels')->where('name', 'Regular')->get()->getRow();
                $data['membership_level_id'] = $defaultMembership ? $defaultMembership->id : null;
            }

            $userEntity = new \App\Entities\UserEntity();
            $userEntity->fill($data);
            
            $userId = $this->userRepo->create($userEntity->toArray());
            
            if (!$userId) {
                throw new \Exception('Gagal membuat user.');
            }
            
            $customerRole = $db->table('roles')->where('name', 'customer')->get()->getRow();
            if ($customerRole) {
                $db->table('user_roles')->insert([
                    'user_id' => $userId,
                    'role_id' => $customerRole->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                throw new \Exception('Default role (customer) tidak ditemukan di sistem.');
            }
            
            $db->transComplete();

            return $userId;
        } catch (\Exception $e) {
            log_message('error', '[Register Error] ' . $e->getMessage());
            
            $message = $e->getMessage();
            // Handle database specific errors to be more user-friendly
            if ($e instanceof \CodeIgniter\Database\Exceptions\DatabaseException || strpos($message, 'SQL') !== false || strpos($message, 'foreign key') !== false) {
                $message = 'Terjadi kesalahan sistem saat mendaftarkan akun Anda. Silakan coba beberapa saat lagi.';
            }
            
            throw new \Exception($message);
        }
    }

    public function login(string $email, string $password, string $ipAddress, bool $remember = false)
    {
        $authConfig = config('Auth');
        $attempts = $this->userRepo->getLoginAttempts($ipAddress, $email);

        if ($attempts >= $authConfig->maxLoginAttempts) {
            throw new \Exception('Too many login attempts. Please try again later.');
        }

        $user = $this->userRepo->findByEmail($email);

        if (!$user || !$user->verifyPassword($password)) {
            $this->userRepo->recordLoginAttempt($ipAddress, $email);
            throw new \Exception('Invalid email or password.');
        }

        // Validate Identity Status
        if ($user->account_status === 'suspended' || $user->account_status === 'locked') {
            throw new \Exception('Your account is currently ' . $user->account_status . '. Please contact support.');
        }

        $this->userRepo->clearLoginAttempts($ipAddress, $email);

        $session = session();
        $session->regenerate();
        $session->set([
            'isLoggedIn' => true,
            'userId'     => $user->id,
            'userEmail'  => $user->email,
            'userName'   => $user->name,
            'account_status' => $user->account_status
        ]);

        // Check must_change_password
        $session->set('must_change_password', (bool)$user->must_change_password);

        // Determine Scopes from user_cinemas
        $db = \Config\Database::connect();
        
        $assignments = $db->table('user_cinemas')
            ->select('user_cinemas.*, roles.name as role_name, departments.name as department_name')
            ->join('roles', 'roles.id = user_cinemas.role_id', 'left')
            ->join('departments', 'departments.id = user_cinemas.department_id', 'left')
            ->where('user_cinemas.user_id', $user->id)
            ->where('user_cinemas.assignment_status', 'active')
            ->orderBy('user_cinemas.is_primary', 'DESC')
            ->get()
            ->getResult();

        $availableScopes = [];
        $activeScope = null;

        if (!empty($assignments)) {
            foreach ($assignments as $assignment) {
                $scopeData = [
                    'scope_id'        => $assignment->id,
                    'assignment_uuid' => $assignment->assignment_uuid,
                    'cinema_id'       => $assignment->cinema_id,
                    'role_id'         => $assignment->role_id,
                    'department_id'   => $assignment->department_id,
                    'role'            => $assignment->role_name ?? '',
                    'department'      => $assignment->department_name ?? ''
                ];
                $availableScopes[] = $scopeData;
                
                // Set the first one (primary) as the active scope
                if ($activeScope === null) {
                    $activeScope = $scopeData;
                }
            }
        } else {
            // Fallback: cari role dari user_roles (global roles like super_admin)
            $globalRole = $db->table('user_roles')
                ->join('roles', 'roles.id = user_roles.role_id')
                ->where('user_roles.user_id', $user->id)
                ->whereIn('roles.name', ['super_admin', 'system_administrator', 'owner', 'branch_manager'])
                ->orderBy("FIELD(roles.name, 'super_admin', 'system_administrator', 'owner', 'branch_manager')", '', false)
                ->get()
                ->getRow();

            if ($globalRole) {
                // Untuk owner/branch_manager yang punya cinema tapi belum ada di user_cinemas,
                // cari cinema via owner_user_id di tabel cinemas
                $cinemaId = null;
                if (in_array($globalRole->name, ['owner', 'branch_manager'])) {
                    $ownedCinema = $db->table('cinemas')
                        ->select('id')
                        ->where('owner_user_id', $user->id)
                        ->where('deleted_at', null)
                        ->get()
                        ->getRow();
                    $cinemaId = $ownedCinema ? $ownedCinema->id : null;
                }

                $activeScope = [
                    'scope_id'   => null,
                    'assignment_uuid' => null,
                    'cinema_id'  => $cinemaId,
                    'role'       => $globalRole->name,
                    'department' => in_array($globalRole->name, ['super_admin', 'system_administrator']) ? 'System' : 'Management',
                ];
                $availableScopes[] = $activeScope;
            }
        }

        if ($activeScope) {
            UserScopeService::setAvailableScopes($availableScopes);
            UserScopeService::setActiveScope($activeScope);
        }

        if ($remember) {
            // Set remember me cookie logic here
        }

        \App\Services\AuditLogService::log(
            'login',
            'auth',
            'User logged in successfully',
            null,
            null,
            'info'
        );

        return true;
    }

    public function logout()
    {
        $session = session();
        
        \App\Services\AuditLogService::log(
            'logout',
            'auth',
            'User logged out',
            null,
            null,
            'info'
        );

        $session->destroy();
    }

    public function forgotPassword(string $email)
    {
        $user = $this->userRepo->findByEmail($email);
        if (!$user) {
            // For security, don't reveal if email exists or not
            return true;
        }

        $token = bin2hex(random_bytes(32));
        $this->userRepo->savePasswordResetToken($email, $token);
        
        \App\Services\AuditLogService::log(
            'forgot_password',
            'auth',
            'Requested password reset',
            null,
            ['user_id' => $user->id],
            'info'
        );

        // TODO: Send email
        return true;
    }

    public function resetPassword(string $token, string $newPassword)
    {
        $resetRecord = $this->userRepo->verifyPasswordResetToken($token);
        
        if (!$resetRecord) {
            throw new \Exception('Invalid or expired password reset token.');
        }

        $user = $this->userRepo->findByEmail($resetRecord->email);
        if ($user) {
            $user->setPassword($newPassword);
            $this->userRepo->update($user->id, ['password' => $user->password]);
            $this->userRepo->deletePasswordResetToken($resetRecord->email);
            
            \App\Services\AuditLogService::log(
                'reset_password',
                'auth',
                'Reset password successfully',
                null,
                ['user_id' => $user->id],
                'info'
            );
        }

        return true;
    }
}
