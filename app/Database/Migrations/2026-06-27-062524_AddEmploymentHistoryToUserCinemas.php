<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmploymentHistoryToUserCinemas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('user_cinemas', [
            'start_date' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'is_active',
            ],
            'end_date' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'start_date',
            ],
            'assignment_status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'inactive', 'transferred', 'terminated'],
                'default' => 'active',
                'after' => 'end_date',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('user_cinemas', ['start_date', 'end_date', 'assignment_status']);
    }
}
