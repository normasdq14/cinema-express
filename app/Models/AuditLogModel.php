<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'correlation_id', 'user_id', 'user_name', 'action', 'module', 'description',
        'ip_address', 'user_agent', 'request_url', 'severity', 'reference_id', 
        'cinema_id', 'department', 'old_values', 'new_values'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
}
