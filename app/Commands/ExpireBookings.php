<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExpireBookings extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'Cinema';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'bookings:expire';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Expire pending tickets and food orders that are older than 15 minutes.';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'bookings:expire';

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        CLI::write('Checking for expired bookings and food orders...', 'yellow');

        $db = \Config\Database::connect();
        
        // 15 minutes ago
        $timeLimit = date('Y-m-d H:i:s', strtotime('-15 minutes'));
        
        // 1. Update pending ticket bookings
        $db->table('bookings')
           ->where('status', 'pending')
           ->where('created_at <=', $timeLimit)
           ->update(['status' => 'expired', 'updated_at' => date('Y-m-d H:i:s')]);
           
        $expiredTickets = $db->affectedRows();
        CLI::write("Expired {$expiredTickets} ticket bookings.", 'green');

        // 2. Update pending food orders
        // We set payment_status to expired and status to cancelled
        $db->table('food_orders')
           ->where('payment_status', 'pending')
           ->where('created_at <=', $timeLimit)
           ->update([
               'payment_status' => 'expired', 
               'status'         => 'cancelled',
               'updated_at'     => date('Y-m-d H:i:s')
           ]);

        $expiredFood = $db->affectedRows();
        CLI::write("Expired {$expiredFood} food orders.", 'green');

        CLI::write('Done.', 'yellow');
    }
}
