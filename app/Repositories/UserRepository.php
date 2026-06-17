<?php

namespace App\Repositories;

use App\Models\UserModel;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected $loginAttemptsTable = 'login_attempts';
    protected $passwordResetsTable = 'password_resets';

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function findByEmail(string $email)
    {
        return $this->model->where('email', $email)->first();
    }

    public function getLoginAttempts(string $ip, string $email)
    {
        $db = \Config\Database::connect();
        $timeLimit = date('Y-m-d H:i:s', time() - config('Auth')->lockoutTime);
        
        return $db->table($this->loginAttemptsTable)
            ->where('ip_address', $ip)
            ->where('email', $email)
            ->where('created_at >', $timeLimit)
            ->countAllResults();
    }

    public function recordLoginAttempt(string $ip, string $email)
    {
        $db = \Config\Database::connect();
        $db->table($this->loginAttemptsTable)->insert([
            'ip_address' => $ip,
            'email' => $email,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function clearLoginAttempts(string $ip, string $email)
    {
        $db = \Config\Database::connect();
        $db->table($this->loginAttemptsTable)
            ->where('ip_address', $ip)
            ->where('email', $email)
            ->delete();
    }

    public function savePasswordResetToken(string $email, string $token)
    {
        $db = \Config\Database::connect();
        $this->deletePasswordResetToken($email); // Clear old
        
        $db->table($this->passwordResetsTable)->insert([
            'email' => $email,
            'token' => $token,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function verifyPasswordResetToken(string $token)
    {
        $db = \Config\Database::connect();
        $timeLimit = date('Y-m-d H:i:s', time() - 3600); // 1 hour validity
        
        return $db->table($this->passwordResetsTable)
            ->where('token', $token)
            ->where('created_at >', $timeLimit)
            ->get()
            ->getRow();
    }

    public function deletePasswordResetToken(string $email)
    {
        $db = \Config\Database::connect();
        $db->table($this->passwordResetsTable)->where('email', $email)->delete();
    }
}
