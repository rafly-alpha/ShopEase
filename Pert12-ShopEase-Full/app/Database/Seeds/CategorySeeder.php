<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $categories = [
            ['name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat audio, gadget, dan aksesori komputer modern.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Pakaian kasual, sepatu, dan kebutuhan gaya harian.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Jam tangan pintar, tas laptop, dan pelengkap aktivitas.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga', 'description' => 'Peralatan meja kerja, pencahayaan, dan dekorasi fungsional.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Kecantikan', 'slug' => 'kecantikan', 'description' => 'Perawatan wajah dan produk kecantikan terpercaya.', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];

        $builder = $this->db->table('categories');
        foreach ($categories as $cat) {
            if ($builder->where('slug', $cat['slug'])->countAllResults() === 0) {
                $builder->insert($cat);
            }
        }
    }
}
