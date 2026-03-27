<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'auth_user';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'email', 'first_name', 'last_name', 'password',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'email'      => 'required|valid_email|is_unique[auth_user.email]',
        'first_name' => 'required|min_length[2]',
        'last_name'  => 'required|min_length[2]',
        'password'   => 'required|min_length[6]',
    ];

    protected $validationMessages = [
        'email' => ['is_unique' => 'This email is already registered.'],
    ];

    // Never return password in results
    protected $hiddenFields = ['password'];
}
