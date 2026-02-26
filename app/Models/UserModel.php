<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'name', 'role'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'username' => 'required|min_length[3]|is_unique[users.username]',
        'password' => 'required|min_length[6]',
        'name'     => 'required',
    ];
}
