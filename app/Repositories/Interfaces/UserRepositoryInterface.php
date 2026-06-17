<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    public function findByEmail(string $email);
    public function getLoginAttempts(string $ip, string $email);
    public function recordLoginAttempt(string $ip, string $email);
    public function clearLoginAttempts(string $ip, string $email);
    public function savePasswordResetToken(string $email, string $token);
    public function verifyPasswordResetToken(string $token);
    public function deletePasswordResetToken(string $email);
}
