<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class FoodBeverage extends BaseConfig
{
    /**
     * Delivery fee when customer chooses 'Deliver To Seat'.
     * Single source of truth.
     *
     * @var int
     */
    public $deliveryFee = 5000;
}
