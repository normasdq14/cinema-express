<?php

namespace App\Services;

use App\Services\Interfaces\BaseServiceInterface;

abstract class BaseService implements BaseServiceInterface
{
    // Common service logic and dependencies injection (e.g., db, session)
    protected $db;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
}
