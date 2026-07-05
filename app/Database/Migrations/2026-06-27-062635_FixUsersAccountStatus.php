<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixUsersAccountStatus extends Migration
{
    public function up()
    {
        $this->db->query("UPDATE users SET account_status = 'active'");
    }

    public function down()
    {
        //
    }
}
