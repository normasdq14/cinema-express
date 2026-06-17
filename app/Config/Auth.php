<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Auth extends BaseConfig
{
    // Determines if the remember me feature is enabled
    public $allowRemembering = true;

    // The amount of time, in seconds, that a "remember me" session lasts
    // 30 days = 30 * 24 * 60 * 60
    public $rememberLength = 2592000;
    
    // Max failed login attempts before lockout
    public $maxLoginAttempts = 5;
    
    // Lockout duration in seconds (15 minutes)
    public $lockoutTime = 900;
}
