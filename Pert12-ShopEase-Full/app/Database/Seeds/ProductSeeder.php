<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $cats = [];
        foreach ($this->db->table('categories')->get()->getResultArray() as $row) {
            $cats[$row['slug']] = (int) $row['id'];
        }

        $products = [
            [
                'category_id' => $cats['elektronik'] ?? 1,
                'name'        => 'Wireless Headphone Studio Pro',
                'slug'        => 'wireless-headphone-studio-pro',
                'description' => 'Headphone nirkabel dengan peredam bising aktif (ANC), baterai tahan hingga 30 jam, dan bantalan telinga ergonomis untuk kenyamanan sepanjang hari.',
                'price'       => 489000.00,
                'stock'       => 18,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['fashion'] ?? 2,
                'name'        => 'Sneakers Casual Navy Edition',
                'slug'        => 'sneakers-casual-navy-edition',
                'description' => 'Sepatu sneakers ringan dengan sol empuk dan material breathable, cocok untuk kuliah, kerja santai, maupun aktivitas harian.',
                'price'       => 350000.00,
                'stock'       => 24,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['aksesoris'] ?? 3,
                'name'        => 'Smartwatch Active Series X',
                'slug'        => 'smartwatch-active-series-x',
                'description' => 'Jam tangan pintar dengan pemantau detak jantung, notifikasi pesan, ketahanan air IP68, dan layar AMOLED jernih.',
                'price'       => 625000.00,
                'stock'       => 12,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['rumah-tangga'] ?? 4,
                'name'        => 'Lampu Meja LED Minimalis',
                'slug'        => 'lampu-meja-led-minimalis',
                'description' => 'Lampu belajar LED hemat energi dengan 3 tingkat kecerahan dan mode warna hangat untuk melindungi mata saat bekerja.',
                'price'       => 175000.00,
                'stock'       => 31,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['kecantikan'] ?? 5,
                'name'        => 'Serum Vitamin C Bright Glow',
                'slug'        => 'serum-vitamin-c-bright-glow',
                'description' => 'Serum perawatan wajah dengan kandungan Vitamin C dan Niacinamide untuk membantu mencerahkan serta melembapkan kulit.',
                'price'       => 129000.00,
                'stock'       => 40,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['elektronik'] ?? 1,
                'name'        => 'Mechanical Keyboard Compact 75%',
                'slug'        => 'mechanical-keyboard-compact-75',
                'description' => 'Keyboard mekanikal layout ringkas dengan tactile switch responsif, backlight putih lembut, dan kabel USB-C detachable.',
                'price'       => 549000.00,
                'stock'       => 9,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['aksesoris'] ?? 3,
                'name'        => 'Tas Ransel Laptop Anti Air',
                'slug'        => 'tas-ransel-laptop-anti-air',
                'description' => 'Ransel modern berkapasitas besar dengan kompartemen khusus laptop hingga 15,6 inci dan bahan polyester tahan percikan air.',
                'price'       => 285000.00,
                'stock'       => 20,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['fashion'] ?? 2,
                'name'        => 'Kemeja Linen Kasual Premium',
                'slug'        => 'kemeja-linen-kasual-premium',
                'description' => 'Kemeja katun linen adem dengan potongan rapi yang nyaman dipakai di iklim tropis untuk acara kasual maupun semi-formal.',
                'price'       => 215000.00,
                'stock'       => 27,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['rumah-tangga'] ?? 4,
                'name'        => 'Tumbler Stainless Insulated 600ml',
                'slug'        => 'tumbler-stainless-insulated-600ml',
                'description' => 'Botol minum vacuum insulated yang menjaga suhu dingin hingga 18 jam dan panas hingga 10 jam.',
                'price'       => 145000.00,
                'stock'       => 35,
                'image'       => null,
                'status'      => 'active',
            ],
            [
                'category_id' => $cats['kecantikan'] ?? 5,
                'name'        => 'Sunscreen Gel SPF 50+ PA++++',
                'slug'        => 'sunscreen-gel-spf-50',
                'description' => 'Tabir surya bertekstur gel ringan cepat meresap tanpa whitecast, cocok untuk aktivitas luar ruangan.',
                'price'       => 98000.00,
                'stock'       => 50,
                'image'       => null,
                'status'      => 'active',
            ],
        ];

        $builder = $this->db->table('products');
        foreach ($products as $prod) {
            if ($builder->where('slug', $prod['slug'])->countAllResults() === 0) {
                $prod['created_at'] = $now;
                $prod['updated_at'] = $now;
                $builder->insert($prod);
            }
        }
    }
}
