<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    // Matched directly to your database column naming conventions
    protected $allowedFields = ['username', 'email', 'password_hash', 'profile_picture', 'account_type', 'status', 'penalty_reason', 'suspension_expires_at'];
}