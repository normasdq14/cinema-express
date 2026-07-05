<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class FoodInventorySummaryController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('food_item_cinemas fic')
            ->select('fi.name as product_name, c.name as cinema_name, fic.selling_price, fic.stock, fic.is_active')
            ->join('food_items fi', 'fi.id = fic.food_item_id')
            ->join('cinemas c', 'c.id = fic.cinema_id')
            ->orderBy('fi.name', 'ASC')
            ->orderBy('c.name', 'ASC');
            
        $inventory = $builder->get()->getResult();

        $data = [
            'title' => 'Inventory Summary',
            'inventory' => $inventory
        ];
        
        return view('admin/food_inventory_summary/index', $data);
    }
}
