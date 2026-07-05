<?php

namespace App\Models;

use CodeIgniter\Model;

class FoodItemCinemaModel extends Model
{
    protected $table            = 'food_item_cinemas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['food_item_id', 'cinema_id', 'selling_price', 'stock', 'is_active'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'food_item_id'  => 'required|is_natural_no_zero',
        'cinema_id'     => 'required|is_natural_no_zero',
        'selling_price' => 'required|numeric',
        'stock'         => 'required|is_natural',
        'is_active'     => 'permit_empty|in_list[0,1]',
    ];
}
