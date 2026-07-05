<?php

namespace App\Repositories;

class StaffInvitationRepository extends BaseRepository
{
    public function __construct()
    {
        $this->table = 'staff_invitations';
        $this->db = \Config\Database::connect();
    }

    public function createInvitation(array $data)
    {
        $this->db->table($this->table)->insert([
            'cinema_id'        => $data['cinema_id'],
            'email'            => $data['email'],
            'role'             => $data['role'],
            'department'       => $data['department'],
            'status'           => 'pending_admin',
            'invited_by'       => $data['invited_by'],
            'invitation_token' => $data['token'],
            'expires_at'       => date('Y-m-d H:i:s', strtotime('+7 days')),
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->db->insertID();
    }

    public function findByToken(string $token)
    {
        return $this->db->table($this->table)
            ->where('invitation_token', $token)
            ->get()
            ->getRow();
    }

    public function findById(int $id)
    {
        return $this->db->table($this->table)
            ->where('id', $id)
            ->get()
            ->getRow();
    }

    public function updateStatus(int $id, string $status)
    {
        $this->db->table($this->table)
            ->where('id', $id)
            ->update([
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
    }
}
