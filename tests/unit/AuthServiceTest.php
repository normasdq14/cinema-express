<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;
use App\Services\AuthService;
use App\Repositories\Interfaces\UserRepositoryInterface;

class AuthServiceTest extends CIUnitTestCase
{
    protected $userRepoMock;
    protected $authService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->userRepoMock = $this->createMock(UserRepositoryInterface::class);
        $this->authService = new AuthService($this->userRepoMock);
    }

    public function testLoginSuccess()
    {
        // Mocking user repository
        $userMock = $this->createMock(\App\Entities\UserEntity::class);
        $userMock->id = 1;
        $userMock->email = 'test@example.com';
        $userMock->name = 'Test User';
        $userMock->status = 'active';
        $userMock->method('verifyPassword')->willReturn(true);

        $this->userRepoMock->method('getLoginAttempts')->willReturn(0);
        $this->userRepoMock->method('findByEmail')->willReturn($userMock);
        
        $result = $this->authService->login('test@example.com', 'password', '127.0.0.1');
        
        $this->assertTrue($result);
    }

    public function testLoginFailedDueToTooManyAttempts()
    {
        $this->userRepoMock->method('getLoginAttempts')->willReturn(5); // Assuming max is 5

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Too many login attempts');

        $this->authService->login('test@example.com', 'password', '127.0.0.1');
    }

    public function testLoginFailedDueToInvalidPassword()
    {
        $userMock = $this->createMock(\App\Entities\UserEntity::class);
        $userMock->method('verifyPassword')->willReturn(false);

        $this->userRepoMock->method('getLoginAttempts')->willReturn(0);
        $this->userRepoMock->method('findByEmail')->willReturn($userMock);
        $this->userRepoMock->expects($this->once())->method('recordLoginAttempt');

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid email or password');

        $this->authService->login('test@example.com', 'wrongpassword', '127.0.0.1');
    }
}
