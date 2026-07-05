<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'transaction_uuid', 'user_id', 'schedule_id', 'voucher_id', 'booking_code',
        'total_tickets', 'total_price', 'discount_amount', 'final_amount',
        'total_amount', 'status', 'snap_token', 'midtrans_transaction_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'user_id'         => 'required|integer',
        'schedule_id'     => 'required|integer',
        'booking_code'    => 'required|is_unique[bookings.booking_code]',
        'status'          => 'required|in_list[pending,paid,approved,rejected,cancelled,expired]',
    ];
}
