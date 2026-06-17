<?php

namespace App\Services\Interfaces;

interface AuthServiceInterface extends BaseServiceInterface
{
    public function register(array $data);
    public function login(string $email, string $password, string $ipAddress, bool $remember = false);
    public function logout();
    public function forgotPassword(string $email);
    public function resetPassword(string $token, string $newPassword);
}
