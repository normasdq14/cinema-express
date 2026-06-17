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
        $userEntity = new \App\Entities\UserEntity();
        $userEntity->fill($data);
        
        // Setup initial default role: customer
        $db = \Config\Database::connect();
        $db->transStart();
        
        $userId = $this->userRepo->create($userEntity->toArray());
        
        $customerRole = $db->table('roles')->where('name', 'customer')->get()->getRow();
        if ($customerRole) {
            $db->table('user_roles')->insert([
                'user_id' => $userId,
                'role_id' => $customerRole->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \Exception('Failed to register user.');
        }

        return $userId;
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

        if ($user->status !== 'active') {
            throw new \Exception('Your account is currently banned or inactive.');
        }

        $this->userRepo->clearLoginAttempts($ipAddress, $email);

        $session = session();
        $session->regenerate();
        $session->set([
            'isLoggedIn' => true,
            'userId'     => $user->id,
            'userEmail'  => $user->email,
            'userName'   => $user->name,
        ]);

        if ($remember) {
            // Set remember me cookie logic here
            // (e.g., generate long-lived token, store in db and cookie)
        }

        return true;
    }

    public function logout()
    {
        $session = session();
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

        // TODO: Send email with reset link
        // e.g. base_url('auth/reset-password/' . $token)
        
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
        }

        return true;
    }
}
