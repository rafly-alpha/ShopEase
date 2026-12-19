<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index(): string
    {
        $categories = [
            [
                'slug'  => 'elektronik',
                'name'  => 'Elektronik',
                'count' => '45+ Produk',
                'icon'  => 'bi-laptop',
                'bg'    => '#e0f2fe',
                'color' => '#0284c7',
            ],
            [
                'slug'  => 'fashion',
                'name'  => 'Fashion',
                'count' => '80+ Produk',
                'icon'  => 'bi-bag-check',
                'bg'    => '#fee2e2',
                'color' => '#dc2626',
            ],
            [
                'slug'  => 'aksesoris',
                'name'  => 'Aksesoris',
                'count' => '60+ Produk',
                'icon'  => 'bi-smartwatch',
                'bg'    => '#ede9fe',
                'color' => '#7c3aed',
            ],
            [
                'slug'  => 'rumah-tangga',
                'name'  => 'Rumah Tangga',
                'count' => '50+ Produk',
                'icon'  => 'bi-house-heart',
                'bg'    => '#fef3c7',
                'color' => '#d97706',
            ],
            [
                'slug'  => 'kecantikan',
                'name'  => 'Kecantikan',
                'count' => '35+ Produk',
                'icon'  => 'bi-stars',
                'bg'    => '#fce7f3',
                'color' => '#db2777',
            ],
        ];

        $products = [
            [
                'name'        => 'Wireless Headphone Studio Pro',
                'category'    => 'Elektronik',
                'slug_cat'    => 'elektronik',
                'price'       => 489000,
                'stock'       => 18,
                'badge'       => 'Terlaris',
                'badge_class' => 'bg-primary text-white',
                'icon'        => 'bi-headphones',
                'gradient'    => 'linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%)',
                'icon_color'  => '#1d4ed8',
                'desc'        => 'Headphone nirkabel dengan peredam bising aktif, baterai tahan hingga 30 jam, dan bantalan telinga ergonomis untuk kenyamanan sepanjang hari.',
            ],
            [
                'name'        => 'Sneakers Casual Navy Edition',
                'category'    => 'Fashion',
                'slug_cat'    => 'fashion',
                'price'       => 350000,
                'stock'       => 24,
                'badge'       => 'Favorit',
                'badge_class' => 'bg-warning text-dark',
                'icon'        => 'bi-lightning-charge-fill',
                'gradient'    => 'linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%)',
                'icon_color'  => '#3730a3',
                'desc'        => 'Sepatu sneakers ringan dengan sol empuk dan material breathable, cocok untuk kuliah, kerja santai, maupun aktivitas harian.',
            ],
            [
                'name'        => 'Smartwatch Active Series X',
                'category'    => 'Aksesoris',
                'slug_cat'    => 'aksesoris',
                'price'       => 625000,
                'stock'       => 12,
                'badge'       => 'Baru',
                'badge_class' => 'bg-success text-white',
                'icon'        => 'bi-smartwatch',
                'gradient'    => 'linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%)',
                'icon_color'  => '#6d28d9',
                'desc'        => 'Jam tangan pintar dengan pemantau detak jantung, notifikasi pesan, ketahanan air IP68, dan layar AMOLED jernih.',
            ],
            [
                'name'        => 'Lampu Meja LED Minimalis',
                'category'    => 'Rumah Tangga',
                'slug_cat'    => 'rumah-tangga',
                'price'       => 175000,
                'stock'       => 31,
                'badge'       => 'Hemat',
                'badge_class' => 'bg-info text-dark',
                'icon'        => 'bi-lamp-fill',
                'gradient'    => 'linear-gradient(135deg, #fef3c7 0%, #fde68a 100%)',
                'icon_color'  => '#b45309',
                'desc'        => 'Lampu belajar LED hemat energi dengan 3 tingkat kecerahan dan mode warna hangat untuk melindungi mata saat bekerja.',
            ],
            [
                'name'        => 'Serum Vitamin C Bright Glow',
                'category'    => 'Kecantikan',
                'slug_cat'    => 'kecantikan',
                'price'       => 129000,
                'stock'       => 40,
                'badge'       => 'Terlaris',
                'badge_class' => 'bg-danger text-white',
                'icon'        => 'bi-droplet-half',
                'gradient'    => 'linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%)',
                'icon_color'  => '#be185d',
                'desc'        => 'Serum perawatan wajah dengan kandungan Vitamin C dan Niacinamide untuk membantu mencerahkan serta melembapkan kulit.',
            ],
            [
                'name'        => 'Mechanical Keyboard Compact 75%',
                'category'    => 'Elektronik',
                'slug_cat'    => 'elektronik',
                'price'       => 549000,
                'stock'       => 9,
                'badge'       => 'Stok Terbatas',
                'badge_class' => 'bg-dark text-white',
                'icon'        => 'bi-keyboard-fill',
                'gradient'    => 'linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%)',
                'icon_color'  => '#0369a1',
                'desc'        => 'Keyboard mekanikal layout ringkas dengan tactile switch responsif, backlight putih lembut, dan kabel USB-C detachable.',
            ],
            [
                'name'        => 'Tas Ransel Laptop Anti Air',
                'category'    => 'Aksesoris',
                'slug_cat'    => 'aksesoris',
                'price'       => 285000,
                'stock'       => 20,
                'badge'       => 'Rekomendasi',
                'badge_class' => 'bg-primary text-white',
                'icon'        => 'bi-backpack2-fill',
                'gradient'    => 'linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%)',
                'icon_color'  => '#15803d',
                'desc'        => 'Ransel modern berkapasitas besar dengan kompartemen khusus laptop hingga 15,6 inci dan bahan polyester tahan percikan air.',
            ],
            [
                'name'        => 'Kemeja Linen Kasual Premium',
                'category'    => 'Fashion',
                'slug_cat'    => 'fashion',
                'price'       => 215000,
                'stock'       => 27,
                'badge'       => 'Promo',
                'badge_class' => 'bg-warning text-dark',
                'icon'        => 'bi-person-standing',
                'gradient'    => 'linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)',
                'icon_color'  => '#b91c1c',
                'desc'        => 'Kemeja katun linen adem dengan potongan rapi yang nyaman dipakai di iklim tropis untuk acara kasual maupun semi-formal.',
            ],
        ];

        $steps = [
            [
                'num'   => '1',
                'icon'  => 'bi-shop',
                'title' => 'Pilih Produk',
                'desc'  => 'Jelajahi katalog terpusat, filter kategori, dan cek ketersediaan stok secara langsung.',
            ],
            [
                'num'   => '2',
                'icon'  => 'bi-cart-plus',
                'title' => 'Tambah ke Keranjang',
                'desc'  => 'Masukkan produk pilihan ke keranjang dan atur kuantitas sesuai kebutuhan.',
            ],
            [
                'num'   => '3',
                'icon'  => 'bi-clipboard-check',
                'title' => 'Checkout & Pesan',
                'desc'  => 'Tentukan alamat pengiriman dan buat pesanan dengan perhitungan total otomatis.',
            ],
            [
                'num'   => '4',
                'icon'  => 'bi-receipt',
                'title' => 'Upload Bukti Bayar',
                'desc'  => 'Lakukan pembayaran dan unggah bukti transfer agar dapat diverifikasi admin.',
            ],
            [
                'num'   => '5',
                'icon'  => 'bi-truck',
                'title' => 'Proses & Pengiriman',
                'desc'  => 'Operator menyiapkan barang, menginput kurir dan nomor resi pengiriman.',
            ],
            [
                'num'   => '6',
                'icon'  => 'bi-check-circle',
                'title' => 'Pesanan Selesai',
                'desc'  => 'Pantau pembaruan status transaksi secara transparan hingga pesanan diterima.',
            ],
        ];

        $data = [
            'title'           => 'ShopEase — Belanja Online Mudah & Aman',
            'metaDescription' => 'ShopEase Online Store berbasis CodeIgniter 4. Temukan produk elektronik, fashion, aksesoris, rumah tangga, dan kecantikan dengan harga terbaik.',
            'activePage'      => 'home',
            'categories'      => $categories,
            'products'        => $products,
            'steps'           => $steps,
        ];

        return view('frontend/home', $data);
    }

    public function about(): string
    {
        $customerFeatures = [
            'Registrasi, Login & Pengelolaan Session',
            'Katalog Produk Aktif dengan Pencarian & Filter Kategori',
            'Detail Produk Lengkap (Deskripsi, Harga IDR, Stok)',
            'Keranjang Belanja (Cart) & Pengaturan Kuantitas',
            'Checkout Pesanan & Alamat Pengiriman',
            'Upload Bukti Pembayaran Manual',
            'Riwayat & Pemantauan Status Pesanan serta Pengiriman',
        ];

        $adminFeatures = [
            'Dashboard Ringkasan Produk, Pelanggan & Penjualan',
            'CRUD Manajemen Kategori & Produk + Upload Gambar',
            'Pengelolaan Stok & Validasi Transaksi Konsisten',
            'Verifikasi Bukti Pembayaran (Terima / Tolak)',
            'Pembaruan Status Pemrosesan & Input Nomor Resi',
            'Laporan Penjualan Dasar Berdasarkan Periode/Status',
            'Proteksi Akses Berbasis Role (RBAC) & CSRF Security',
        ];

        $actors = [
            [
                'role'  => 'Customer',
                'icon'  => 'bi-person-heart',
                'color' => '#2563eb',
                'bg'    => '#dbeafe',
                'desc'  => 'Mencari produk, melihat detail, mengelola keranjang belanja, melakukan checkout, mengunggah bukti bayar, dan melacak status pesanan.',
            ],
            [
                'role'  => 'Administrator',
                'icon'  => 'bi-shield-check',
                'color' => '#7c3aed',
                'bg'    => '#ede9fe',
                'desc'  => 'Mengelola seluruh data toko meliputi kategori, produk, stok, pengguna, verifikasi pembayaran, pesanan, pengiriman, dan laporan penjualan.',
            ],
            [
                'role'  => 'Operator Toko',
                'icon'  => 'bi-box-seam',
                'color' => '#d97706',
                'bg'    => '#fef3c7',
                'desc'  => 'Menyiapkan barang pesanan yang telah terverifikasi, memperbarui status pemrosesan, serta mengisi data kurir dan nomor resi.',
            ],
        ];

        $techStack = [
            ['name' => 'CodeIgniter 4', 'role' => 'Framework MVC', 'icon' => 'bi-fire', 'color' => '#ea580c'],
            ['name' => 'PHP 8+', 'role' => 'Bahasa Pemrograman', 'icon' => 'bi-filetype-php', 'color' => '#4f46e5'],
            ['name' => 'MySQL', 'role' => 'Database Relasional', 'icon' => 'bi-database', 'color' => '#0284c7'],
            ['name' => 'Bootstrap 5', 'role' => 'UI Framework Responsif', 'icon' => 'bi-bootstrap-fill', 'color' => '#7c3aed'],
            ['name' => 'JavaScript', 'role' => 'Interaksi Antarmuka', 'icon' => 'bi-filetype-js', 'color' => '#ca8a04'],
        ];

        $data = [
            'title'            => 'Tentang Kami — ShopEase Online Store',
            'metaDescription'  => 'Kenali ShopEase, aplikasi toko online modern berbasis CodeIgniter 4 dengan arsitektur MVC, katalog terpusat, dan alur transaksi terstruktur.',
            'activePage'       => 'about',
            'customerFeatures' => $customerFeatures,
            'adminFeatures'    => $adminFeatures,
            'actors'           => $actors,
            'techStack'        => $techStack,
        ];

        return view('frontend/about', $data);
    }

    public function contact(): string
    {
        $faqs = [
            [
                'q' => 'Bagaimana cara berbelanja di ShopEase?',
                'a' => 'Pilih produk dari katalog, tambahkan ke keranjang, lakukan checkout, lalu unggah bukti pembayaran agar dapat diverifikasi oleh admin toko.',
            ],
            [
                'q' => 'Mata uang apa yang digunakan di ShopEase?',
                'a' => 'Sesuai spesifikasi versi 1.0, seluruh harga produk dan transaksi di ShopEase menggunakan mata uang Rupiah (IDR).',
            ],
            [
                'q' => 'Bagaimana saya mengetahui status pesanan saya?',
                'a' => 'Status pembayaran dan status pesanan dipisahkan secara jelas (mulai dari pending_payment, waiting_verification, processing, shipped, hingga completed).',
            ],
        ];

        $data = [
            'title'           => 'Hubungi Kami — ShopEase Online Store',
            'metaDescription' => 'Hubungi tim ShopEase Online Store untuk pertanyaan produk, pesanan, atau informasi layanan pelanggan.',
            'activePage'      => 'contact',
            'faqs'            => $faqs,
        ];

        return view('frontend/contact', $data);
    }

    public function submitContact()
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'email'   => 'required|valid_email|max_length[120]',
            'subject' => 'required|min_length[4]|max_length[150]',
            'message' => 'required|min_length[10]|max_length[1000]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
            ],
            'email' => [
                'required'    => 'Alamat email wajib diisi.',
                'valid_email' => 'Format alamat email tidak valid.',
            ],
            'subject' => [
                'required'   => 'Subjek pesan wajib diisi.',
                'min_length' => 'Subjek pesan minimal 4 karakter.',
            ],
            'message' => [
                'required'   => 'Isi pesan wajib diisi.',
                'min_length' => 'Isi pesan minimal 10 karakter agar kami dapat membantu dengan baik.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $senderName = esc($this->request->getPost('name'));

        return redirect()->to(site_url('contact'))
            ->with('success', "Terima kasih, {$senderName}! Pesan Anda telah kami terima. Tim ShopEase akan segera menghubungi Anda.");
    }
}
