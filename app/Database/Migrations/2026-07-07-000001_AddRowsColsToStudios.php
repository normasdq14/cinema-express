<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRowsColsToStudios extends Migration
{
    public function up()
    {
        $fields = [
            'total_rows' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'default'    => 10,
                'null'       => false,
            ],
            'total_columns' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'default'    => 10,
                'null'       => false,
            ],
        ];

        $this->forge->addColumn('studios', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('studios', 'total_rows');
        $this->forge->dropColumn('studios', 'total_columns');
    }
}
