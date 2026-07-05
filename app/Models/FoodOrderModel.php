<?php

namespace App\Models;

use CodeIgniter\Model;

class FoodOrderModel extends Model
{
    protected $table            = 'food_orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'transaction_uuid', 'user_id', 'booking_id', 'booking_code', 'studio_id', 'seat_number', 'special_request', 'pickup_method', 'delivery_fee', 'order_number', 'total_amount', 'status',
        'payment_type', 'payment_status', 'midtrans_transaction_id', 'snap_token', 'notes', 'cinema_id', 'receipt_number'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'user_id'      => 'required|is_natural_no_zero',
        'order_number' => 'required|max_length[100]',
        'total_amount' => 'required|numeric',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
