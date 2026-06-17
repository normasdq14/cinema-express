<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

class ApiTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function testGetMoviesApiReturnsSuccess()
    {
        $result = $this->call('get', 'api/v1/movies');
        
        $result->assertStatus(200);
        $result->assertJSONExact(['status' => 200], true); // Check partial JSON
    }

    public function testGetSchedulesApiReturnsSuccess()
    {
        $result = $this->call('get', 'api/v1/schedules');
        
        $result->assertStatus(200);
    }
}
