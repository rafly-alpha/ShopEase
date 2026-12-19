<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $users = [
            [
                'name'          => 'Administrator ShopEase',
                'email'         => 'admin@shopease.id',
                'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'phone'         => '081200000001',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Operator Gudang ShopEase',
                'email'         => 'operator@shopease.id',
                'password_hash' => password_hash('Operator123!', PASSWORD_DEFAULT),
                'role'          => 'operator',
                'phone'         => '081200000002',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Budi Santoso',
                'email'         => 'customer@shopease.id',
                'password_hash' => password_hash('Customer123!', PASSWORD_DEFAULT),
                'role'          => 'customer',
                'phone'         => '081200000003',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $builder = $this->db->table('users');
        foreach ($users as $user) {
            $exists = $builder->where('email', $user['email'])->countAllResults();
            if ($exists === 0) {
                $builder->insert($user);
            }
        }
    }
}
