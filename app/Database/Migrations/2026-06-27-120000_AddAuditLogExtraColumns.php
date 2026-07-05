<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAuditLogExtraColumns extends Migration
{
    public function up()
    {
        // Only add columns that don't already exist
        $existingColumns = $this->db->getFieldNames('audit_logs');

        $fields = [];

        if (!in_array('user_name', $existingColumns)) {
            $fields['user_name'] = [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'user_id',
            ];
        }

        if (!in_array('description', $existingColumns)) {
            $fields['description'] = [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'module',
            ];
        }

        if (!in_array('user_agent', $existingColumns)) {
            $fields['user_agent'] = [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'ip_address',
            ];
        }

        if (!empty($fields)) {
            $this->forge->addColumn('audit_logs', $fields);
        }
    }

    public function down()
    {
        $existingColumns = $this->db->getFieldNames('audit_logs');

        $toDrop = [];
        foreach (['user_name', 'description', 'user_agent'] as $col) {
            if (in_array($col, $existingColumns)) {
                $toDrop[] = $col;
            }
        }

        if (!empty($toDrop)) {
            $this->forge->dropColumn('audit_logs', $toDrop);
        }
    }
}
