<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVoucherConstraintColumns extends Migration
{
    public function up()
    {
        // 1. Add 'status' column for active/inactive toggle (audit requirement)
        $this->forge->addColumn('vouchers', [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
                'after'      => 'code',
            ],
        ]);

        // 2. Add per-user usage limit
        $this->forge->addColumn('vouchers', [
            'usage_per_user' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'default'  => null,
                'comment'  => 'Max uses per user. NULL = unlimited',
                'after'    => 'usage_limit',
            ],
        ]);

        // 3. Add first-booking-only restriction
        $this->forge->addColumn('vouchers', [
            'first_booking_only' => [
                'type'    => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'comment' => '1 = only usable if user has never booked before',
                'after'   => 'usage_per_user',
            ],
        ]);

        // 4. Add valid days as JSON array (e.g. ["Mon","Tue","Sat"])
        //    NULL = all days are valid
        $this->forge->addColumn('vouchers', [
            'valid_days' => [
                'type'    => 'JSON',
                'null'    => true,
                'default' => null,
                'comment' => 'JSON array of valid day abbreviations. NULL = all days',
                'after'   => 'first_booking_only',
            ],
        ]);

        // 5. Add movie-specific restriction
        $this->forge->addColumn('vouchers', [
            'movie_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
                'default'  => null,
                'comment'  => 'Restrict to specific movie. NULL = all movies',
                'after'    => 'valid_days',
            ],
        ]);

        // FK for movie_id
        $this->db->query('ALTER TABLE `vouchers` ADD CONSTRAINT `vouchers_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // Remove FK first
        $this->db->query('ALTER TABLE `vouchers` DROP FOREIGN KEY `vouchers_movie_id_foreign`');

        $this->forge->dropColumn('vouchers', 'status');
        $this->forge->dropColumn('vouchers', 'usage_per_user');
        $this->forge->dropColumn('vouchers', 'first_booking_only');
        $this->forge->dropColumn('vouchers', 'valid_days');
        $this->forge->dropColumn('vouchers', 'movie_id');
    }
}
