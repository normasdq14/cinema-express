<?php

namespace App\Models;

use CodeIgniter\Model;

class VoucherModel extends Model
{
    protected $table            = 'vouchers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'code', 'status', 'type', 'discount_value', 'max_discount', 'min_purchase',
        'usage_limit', 'claim_limit', 'voucher_type', 'usage_per_user', 'first_booking_only', 'valid_days', 'movie_id',
        'start_date', 'end_date',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [];
}
