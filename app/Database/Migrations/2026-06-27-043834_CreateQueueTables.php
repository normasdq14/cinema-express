<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQueueTables extends Migration
{
    public function up()
    {
        // 1. Create print_jobs
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'transaction_uuid' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'driver' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'payload' => [
                'type' => 'JSON',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'pending', // pending, processing, retry, completed, failed, dead_letter
            ],
            'retry_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'error_message' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('transaction_uuid');
        $this->forge->addKey('status');
        $this->forge->createTable('print_jobs', true);

        // 2. Update notifications table with queue lifecycle fields
        $notificationFields = [
            'transaction_uuid' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'id',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'pending', // pending, processing, retry, sent, failed, dead_letter
                'after'      => 'is_read',
            ],
            'retry_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'status',
            ],
            'error_message' => [
                'type' => 'TEXT',
                'null' => true,
                'after'      => 'retry_count',
            ],
        ];
        $this->forge->addColumn('notifications', $notificationFields);
        
        $this->db->query('ALTER TABLE `notifications` ADD INDEX `idx_notif_txn_uuid` (`transaction_uuid`)');
        $this->db->query('ALTER TABLE `notifications` ADD INDEX `idx_notif_status` (`status`)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `notifications` DROP INDEX `idx_notif_txn_uuid`');
        $this->db->query('ALTER TABLE `notifications` DROP INDEX `idx_notif_status`');
        $this->forge->dropColumn('notifications', ['transaction_uuid', 'status', 'retry_count', 'error_message']);
        
        $this->forge->dropTable('print_jobs', true);
    }
}
