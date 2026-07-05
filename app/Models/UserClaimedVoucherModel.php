<?php

namespace App\Models;

use CodeIgniter\Model;

class UserClaimedVoucherModel extends Model
{
    protected $table            = 'user_claimed_vouchers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'user_id', 'voucher_id', 'booking_id', 'is_used', 'claimed_at', 'used_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}
