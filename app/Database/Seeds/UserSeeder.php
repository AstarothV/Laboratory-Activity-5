<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Clear existing users first
        $this->db->table('users')->truncate();
        
        $data = [
            [
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role'     => 'admin',
                'status'   => 'active',
            ],
            [
                'username' => 'user1',
                'password' => password_hash('user123', PASSWORD_BCRYPT),
                'role'     => 'user',
                'status'   => 'active',
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
