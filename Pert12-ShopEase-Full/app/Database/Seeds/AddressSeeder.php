<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AddressSeeder extends Seeder
{
    public function run()
    {
        $customer = $this->db->table('users')->where('email', 'customer@shopease.id')->get()->getRowArray();
        if (! $customer) {
            return;
        }

        $builder = $this->db->table('addresses');
        if ($builder->where('user_id', $customer['id'])->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $builder->insert([
                'user_id'        => $customer['id'],
                'recipient_name' => 'Budi Santoso',
                'phone'          => '081200000003',
                'address'        => 'Jl. Keputih Tegal No. 25, Kec. Sukolilo',
                'city'           => 'Surabaya',
                'province'       => 'Jawa Timur',
                'postal_code'    => '60111',
                'is_default'     => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }
    }
}
