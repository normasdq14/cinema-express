<?php

namespace App\Repositories;

class ApprovalLogRepository extends BaseRepository
{
    public function __construct()
    {
        $this->table = 'approval_logs';
        $this->db = \Config\Database::connect();
    }

    public function createLog(array $data)
    {
        $this->db->table($this->table)->insert([
            'reference_id'   => $data['reference_id'],
            'module'         => $data['reference_type'],
            'performed_by'   => $data['approver_id'],
            'action'         => $data['action'],
            'notes'          => $data['notes'] ?? null,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return $this->db->insertID();
    }

    public function getLogsForReference(string $referenceType, int $referenceId)
    {
        return $this->db->table($this->table)
            ->select('approval_logs.*, users.name as approver_name')
            ->join('users', 'users.id = approval_logs.performed_by', 'left')
            ->where('module', $referenceType)
            ->where('reference_id', $referenceId)
            ->orderBy('created_at', 'ASC')
            ->get()
            ->getResult();
    }
}
