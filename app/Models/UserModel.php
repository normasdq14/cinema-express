<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = \App\Entities\UserEntity::class;
    protected $useSoftDeletes   = true;

    protected $allowedFields    = [
        'email',
        'password',
        'name',
        'phone',
        'membership_level_id',
        'status',
        'account_status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}
