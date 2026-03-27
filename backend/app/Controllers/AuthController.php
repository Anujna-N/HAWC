<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Libraries\JWTHelper;
use CodeIgniter\RESTful\ResourceController;

class AuthController extends ResourceController
{
    protected $format = 'json';

    /** POST /api/register */
    public function register()
    {
        $rules = [
            'email'      => 'required|valid_email|is_unique[auth_user.email]',
            'first_name' => 'required|min_length[2]',
            'last_name'  => 'required|min_length[2]',
            'password'   => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $this->validator->getErrors(),
            ], 422);
        }

        $model = new UserModel();
        $model->insert([
            'email'      => $this->request->getVar('email'),
            'first_name' => $this->request->getVar('first_name'),
            'last_name'  => $this->request->getVar('last_name'),
            'password'   => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
        ]);

        return $this->respondCreated([
            'status'  => true,
            'message' => 'User registered successfully',
        ]);
    }

    /** POST /api/login */
    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $this->validator->getErrors(),
            ], 422);
        }

        $model = new UserModel();
        // Temporarily allow password in result for verification
        $user = $model->where('email', $this->request->getVar('email'))
                      ->first();

        // Fetch with password (bypass hidden fields)
        $user = $model->db->table('auth_user')
                          ->where('email', $this->request->getVar('email'))
                          ->get()->getRowArray();

        if (!$user || !password_verify($this->request->getVar('password'), $user['password'])) {
            return $this->respond([
                'status'  => false,
                'message' => 'Invalid email or password',
            ], 401);
        }

        // Generate JWT
        $token = JWTHelper::encode([
            'id'    => $user['id'],
            'email' => $user['email'],
        ]);

        unset($user['password']); // never send password back

        return $this->respond([
            'status'  => true,
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    /** GET /api/profile  (protected) */
    public function profile()
    {
        $payload = $this->request->jwtPayload;

        $model = new UserModel();
        $user  = $model->find($payload['id']);

        if (!$user) {
            return $this->respond(['status' => false, 'message' => 'User not found'], 404);
        }

        return $this->respond([
            'status' => true,
            'data'   => $user,
        ]);
    }
}
