<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingSeatModel extends Model
{
    protected $table            = 'booking_seats';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'booking_id', 'seat_id', 'price'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'booking_id' => 'required|integer',
        'seat_id'    => 'required|integer',
        'price'      => 'required|numeric|greater_than_equal_to[0]',
    ];
}
