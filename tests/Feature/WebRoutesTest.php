<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

class WebRoutesTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testHomepageReturnsSuccess()
    {
        $result = $this->call('get', '/');
        
        $result->assertStatus(200);
    }
    
    public function testAdminDashboardRequiresLogin()
    {
        $result = $this->call('get', 'admin/dashboard');
        
        // Should redirect to login page because of auth filter
        $result->assertRedirectTo(site_url('login'));
    }
}
