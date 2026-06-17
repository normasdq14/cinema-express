<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    /**
     * Your Merchant's Server Key
     * @var string
     */
    public $serverKey = 'SB-Mid-server-YOUR_SERVER_KEY'; // Replace with Sandbox/Prod key in .env or here

    /**
     * Your Merchant's Client Key
     * @var string
     */
    public $clientKey = 'SB-Mid-client-YOUR_CLIENT_KEY'; // Replace with Sandbox/Prod key in .env or here

    /**
     * Set to true if you are using Production Environment
     * @var bool
     */
    public $isProduction = false;

    /**
     * Set it true to enable 3D Secure
     * @var bool
     */
    public $is3ds = true;

    /**
     * Set it true to enable Sanitization
     * @var bool
     */
    public $isSanitized = true;
    
    public function __construct()
    {
        parent::__construct();
        
        $this->serverKey = getenv('MIDTRANS_SERVER_KEY') ?: $this->serverKey;
        $this->clientKey = getenv('MIDTRANS_CLIENT_KEY') ?: $this->clientKey;
        $this->isProduction = getenv('MIDTRANS_IS_PRODUCTION') === 'true' ?: $this->isProduction;
    }
}
