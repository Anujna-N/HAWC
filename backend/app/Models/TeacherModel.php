<?php

namespace App\Models;

use CodeIgniter\Model;

class TeacherModel extends Model
{
    protected $table         = 'teachers';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'user_id', 'university_name', 'gender',
        'year_joined', 'subject', 'phone',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'user_id'         => 'required|integer',
        'university_name' => 'required|min_length[2]',
        'gender'          => 'required|in_list[male,female,other]',
        'year_joined'     => 'required|integer|greater_than[1900]',
        'subject'         => 'required|min_length[2]',
        'phone'           => 'required|min_length[7]',
    ];

    /** Get all teachers joined with their auth_user data */
    public function getTeachersWithUsers(): array
    {
        return $this->db->table('teachers t')
            ->select('t.*, u.email, u.first_name, u.last_name, u.created_at as user_created_at')
            ->join('auth_user u', 'u.id = t.user_id')
            ->get()
            ->getResultArray();
    }
}
