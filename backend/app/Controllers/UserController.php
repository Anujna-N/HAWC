<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class UserController extends ResourceController
{
    protected $format = 'json';

    /** GET /api/users  (protected) */
    public function index()
    {
        $model = new UserModel();
        $users = $model->findAll();

        return $this->respond([
            'status' => true,
            'data'   => $users,
        ]);
    }
}
