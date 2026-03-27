<?php

namespace App\Controllers;

use App\Models\TeacherModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class TeacherController extends ResourceController
{
    protected $format = 'json';

    /** GET /api/teachers  (protected) */
    public function index()
    {
        $model    = new TeacherModel();
        $teachers = $model->findAll();

        return $this->respond([
            'status' => true,
            'data'   => $teachers,
        ]);
    }

    /** GET /api/teachers-with-users  (protected) */
    public function withUsers()
    {
        $model = new TeacherModel();
        $data  = $model->getTeachersWithUsers();

        return $this->respond([
            'status' => true,
            'data'   => $data,
        ]);
    }

    /**
     * POST /api/teachers/create-with-user  (protected)
     * Inserts into auth_user AND teachers in a single DB transaction.
     */
    public function createWithUser()
    {
        $rules = [
            // User fields
            'email'           => 'required|valid_email|is_unique[auth_user.email]',
            'first_name'      => 'required|min_length[2]',
            'last_name'       => 'required|min_length[2]',
            'password'        => 'required|min_length[6]',
            // Teacher fields
            'university_name' => 'required|min_length[2]',
            'gender'          => 'required|in_list[male,female,other]',
            'year_joined'     => 'required|integer|greater_than[1900]',
            'subject'         => 'required|min_length[2]',
            'phone'           => 'required|min_length[7]',
        ];

        if (!$this->validate($rules)) {
            return $this->respond([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $this->validator->getErrors(),
            ], 422);
        }

        $db = \Config\Database::connect();
        $db->transStart(); // begin transaction

        try {
            $userModel = new UserModel();
            $userModel->insert([
                'email'      => $this->request->getVar('email'),
                'first_name' => $this->request->getVar('first_name'),
                'last_name'  => $this->request->getVar('last_name'),
                'password'   => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT),
            ]);
            $userId = $db->insertID();

            $teacherModel = new TeacherModel();
            $teacherModel->insert([
                'user_id'         => $userId,
                'university_name' => $this->request->getVar('university_name'),
                'gender'          => $this->request->getVar('gender'),
                'year_joined'     => $this->request->getVar('year_joined'),
                'subject'         => $this->request->getVar('subject'),
                'phone'           => $this->request->getVar('phone'),
            ]);
            $teacherId = $db->insertID();

            $db->transComplete(); // commit

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            return $this->respondCreated([
                'status'     => true,
                'message'    => 'Teacher and user created successfully',
                'user_id'    => $userId,
                'teacher_id' => $teacherId,
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->respond([
                'status'  => false,
                'message' => 'Failed to create teacher: ' . $e->getMessage(),
            ], 500);
        }
    }
}
