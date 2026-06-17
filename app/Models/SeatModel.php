<?php

namespace App\Models;

use CodeIgniter\Model;

class SeatModel extends Model
{
    protected $table            = 'seats';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'studio_id', 'seat_row', 'seat_number', 'type', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'studio_id'   => 'required|integer',
        'seat_row'    => 'required|max_length[5]',
        'seat_number' => 'required|max_length[5]',
        'type'        => 'required|in_list[regular,sweetbox,wheelchair]',
        'status'      => 'required|in_list[active,maintenance]',
    ];
}
