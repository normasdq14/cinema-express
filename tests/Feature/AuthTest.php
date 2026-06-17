<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

class AuthTest extends CIUnitTestCase
{
    use FeatureTestTrait, DatabaseTestTrait;

    protected $refresh = true;

    public function testLoginViewReturnsSuccess()
    {
        $result = $this->call('get', 'login');
        $result->assertStatus(200);
        $result->assertSee('Login to Your Account');
    }

    public function testLoginFailsWithInvalidCredentials()
    {
        $result = $this->call('post', 'login', [
            'email'    => 'invalid@example.com',
            'password' => 'wrongpassword'
        ]);

        // Should redirect back with error
        $result->assertRedirect();
        $this->assertTrue(session()->has('error'));
    }

    public function testRegisterViewReturnsSuccess()
    {
        $result = $this->call('get', 'register');
        $result->assertStatus(200);
        $result->assertSee('Create an Account');
    }
}
