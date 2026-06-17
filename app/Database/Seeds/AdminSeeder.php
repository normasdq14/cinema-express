<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'email' => 'admin@cinemaexpress.id',
                'password' => password_hash('password123', PASSWORD_BCRYPT),
                'name' => 'Super Administrator',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'email' => 'owner@cinemaexpress.id',
                'password' => password_hash('password123', PASSWORD_BCRYPT),
                'name' => 'Cinema Owner',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'email' => 'customer@test.com',
                'password' => password_hash('password123', PASSWORD_BCRYPT),
                'name' => 'Test Customer',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('users')->ignore(true)->insertBatch($users);

        $admin = $this->db->table('users')->where('email', 'admin@cinemaexpress.id')->get()->getRow();
        $owner = $this->db->table('users')->where('email', 'owner@cinemaexpress.id')->get()->getRow();
        $customer = $this->db->table('users')->where('email', 'customer@test.com')->get()->getRow();

        $roleAdmin = $this->db->table('roles')->where('name', 'super_admin')->get()->getRow();
        $roleOwner = $this->db->table('roles')->where('name', 'owner')->get()->getRow();
        $roleCustomer = $this->db->table('roles')->where('name', 'customer')->get()->getRow();

        if ($admin && $roleAdmin) {
            $this->db->table('user_roles')->ignore(true)->insert(['user_id' => $admin->id, 'role_id' => $roleAdmin->id]);
        }
        if ($owner && $roleOwner) {
            $this->db->table('user_roles')->ignore(true)->insert(['user_id' => $owner->id, 'role_id' => $roleOwner->id]);
        }
        if ($customer && $roleCustomer) {
            $this->db->table('user_roles')->ignore(true)->insert(['user_id' => $customer->id, 'role_id' => $roleCustomer->id]);
        }
    }
}
