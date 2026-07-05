<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TestUpdateCommand extends BaseCommand
{
    protected $group       = 'Test';
    protected $name        = 'test:update';
    protected $description = 'Test updating food order';

    public function run(array $params)
    {
        $id = 12;
        $foodOrderModel = new \App\Models\FoodOrderModel();
        
        $data = [
            'status' => 'paid',
            'payment_status' => 'paid',
            'payment_type' => 'midtrans',
            'midtrans_transaction_id' => 'dummy_txn_123'
        ];
        
        CLI::write("Before Update:");
        $order = $foodOrderModel->find($id);
        CLI::write(json_encode($order));
        
        $result = $foodOrderModel->update($id, $data);
        
        CLI::write("Result: " . ($result ? 'true' : 'false'));
        if (!$result) {
            CLI::write("Errors: " . json_encode($foodOrderModel->errors()));
        }
        
        CLI::write("After Update:");
        $order2 = $foodOrderModel->find($id);
        CLI::write(json_encode($order2));
    }
}
