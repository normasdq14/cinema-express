<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TestPhaseA1 extends BaseCommand
{
    protected $group       = 'Testing';
    protected $name        = 'test:a1';
    protected $description = 'Test Phase A1 features';

    public function run(array $params)
    {
        $auditSvc = new \App\Services\AuditLogService();
        $auditSvc::log(
            'test_action',
            'system',
            'This is a test audit log',
            ['status' => 'old'],
            ['status' => 'new'],
            'info',
            'TEST-123',
            'CORR-456'
        );
        CLI::write("Audit log inserted.");

        $notifSvc = new \App\Services\NotificationService();
        $notifSvc->dispatch(
            'database',
            'Test Notification',
            'This is a test notification message.',
            'info',
            'high',
            1,
            'admin',
            1,
            ['extra' => 'data']
        );
        CLI::write("Notification inserted.");

        $driver = \App\Services\PrintService::getDriver('html');
        try {
            $html = $driver->printTicket(['ticket_number' => 'TCK-123']);
            CLI::write("HTML Driver Output: " . substr($html, 0, 50) . "...");
        } catch (\Exception $e) {
            CLI::write("HTML Driver Error (expected if view missing): " . $e->getMessage());
        }

        $driver2 = \App\Services\PrintService::getDriver('thermal');
        $thermal = $driver2->printTicket(['ticket_number' => 'TCK-123']);
        CLI::write("Thermal Driver Output: $thermal");
    }
}
