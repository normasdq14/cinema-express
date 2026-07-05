<?php

namespace App\Repositories;

class CinemaRegistrationRepository extends BaseRepository
{
    public function __construct()
    {
        $this->table = 'cinema_registrations';
        $this->db = \Config\Database::connect();
    }

    public function createRegistration(array $data)
    {
        $this->db->table($this->table)->insert([
            'owner_user_id'      => $data['user_id'],
            'cinema_name'        => $data['cinema_name'],
            'company_name'       => $data['company_name'],
            'business_license'   => $data['business_license'],
            'npwp'               => $data['tax_number'],
            'phone'              => $data['contact_phone'],
            'address'            => $data['address'],
            'city'               => $data['city'],
            'document_path'      => $data['supporting_docs_url'] ?? null,
            'status'             => 'pending',
            'submitted_at'       => date('Y-m-d H:i:s'),
            'created_at'         => date('Y-m-d H:i:s'),
            'updated_at'         => date('Y-m-d H:i:s'),
        ]);

        return $this->db->insertID();
    }

    public function findByUserId(int $userId)
    {
        return $this->db->table($this->table)
            ->where('owner_user_id', $userId)
            ->orderBy('created_at', 'DESC')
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
