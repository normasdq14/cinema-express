<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterAuditLogsForOperations extends Migration
{
    public function up()
    {
        $fields = [
            'correlation_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'id',
            ],
            'cinema_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'module',
            ],
            'department' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'cinema_id',
            ],
            'request_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'user_agent',
            ],
            'severity' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'info',
                'after'      => 'request_url',
            ],
            'reference_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'severity',
            ],
        ];
        
        $this->forge->addColumn('audit_logs', $fields);
        
        // Add index on correlation_id for faster tracing
        // We can't easily add an index via addColumn, so we might run a raw query or wait.
        $this->db->query('ALTER TABLE `audit_logs` ADD INDEX `idx_audit_correlation` (`correlation_id`)');
        $this->db->query('ALTER TABLE `audit_logs` ADD INDEX `idx_audit_cinema` (`cinema_id`)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE `audit_logs` DROP INDEX `idx_audit_correlation`');
        $this->db->query('ALTER TABLE `audit_logs` DROP INDEX `idx_audit_cinema`');
        $this->forge->dropColumn('audit_logs', ['correlation_id', 'cinema_id', 'department', 'request_url', 'severity', 'reference_id']);
    }
}
