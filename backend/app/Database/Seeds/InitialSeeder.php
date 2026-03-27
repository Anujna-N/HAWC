<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // Seed a test user
        $userId = $this->db->table('auth_user')->insert([
            'email'      => 'admin@test.com',
            'first_name' => 'Admin',
            'last_name'  => 'User',
            'password'   => password_hash('password123', PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $userId = $this->db->insertID();

        // Seed a test teacher linked to that user
        $this->db->table('teachers')->insert([
            'user_id'         => $userId,
            'university_name' => 'MIT',
            'gender'          => 'male',
            'year_joined'     => 2020,
            'subject'         => 'Computer Science',
            'phone'           => '555-0100',
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);
    }
}
