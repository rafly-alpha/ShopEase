<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        $categories = $categoryModel->getActiveWithCount();
        $products   = $productModel->withCategory()
            ->where('products.status', 'active')
            ->orderBy('products.id', 'DESC')
            ->findAll(8);

        $totalProducts   = $productModel->where('status', 'active')->countAllResults();
        $totalCategories = $categoryModel->where('is_active', 1)->countAllResults();

        $steps = [
            ['num' => '1', 'icon' => 'bi-shop', 'title' => 'Pilih Produk', 'desc' => 'Jelajahi katalog terpusat, filter kategori, dan cek ketersediaan stok secara langsung.'],
            ['num' => '2', 'icon' => 'bi-cart-plus', 'title' => 'Tambah ke Keranjang', 'desc' => 'Masukkan produk pilihan ke keranjang dan atur kuantitas sesuai kebutuhan.'],
            ['num' => '3', 'icon' => 'bi-clipboard-check', 'title' => 'Checkout & Pesan', 'desc' => 'Tentukan alamat pengiriman dan buat pesanan dengan perhitungan total otomatis di server.'],
            ['num' => '4', 'icon' => 'bi-receipt', 'title' => 'Upload Bukti Bayar', 'desc' => 'Lakukan pembayaran manual dan unggah bukti transfer agar dapat diverifikasi admin.'],
            ['num' => '5', 'icon' => 'bi-truck', 'title' => 'Proses & Pengiriman', 'desc' => 'Operator menyiapkan barang, menginput kurir dan nomor resi pengiriman.'],
            ['num' => '6', 'icon' => 'bi-check-circle', 'title' => 'Pesanan Selesai', 'desc' => 'Pantau pembaruan status transaksi secara transparan hingga pesanan diterima.'],
        ];

        return view('frontend/home', [
            'title'           => 'ShopEase — Belanja Online Mudah & Aman',
            'activePage'      => 'home',
            'categories'      => $categories,
            'products'        => $products,
            'totalProducts'   => $totalProducts,
            'totalCategories' => $totalCategories,
            'steps'           => $steps,
        ]);
    }

    public function about(): string
    {
        $customerFeatures = [
            'Registrasi, Login & Pengelolaan Session',
            'Katalog Produk Aktif dengan Pencarian, Filter Kategori, Sorting & Pagination',
            'Detail Produk Lengkap (Deskripsi, Harga IDR, Stok)',
            'Keranjang Belanja (Cart) Tersimpan di Database & Pengaturan Kuantitas',
            'Checkout Pesanan, Alamat Pengiriman & Transaksi Database Atomik',
            'Upload Bukti Pembayaran Manual dengan Validasi File',
            'Riwayat & Pemantauan Status Pesanan serta Pengiriman',
        ];

        $adminFeatures = [
            'Dashboard Ringkasan Produk, Pelanggan, Pesanan & Total Penjualan',
            'CRUD Manajemen Kategori & Produk + Upload Gambar Produk',
            'Pengelolaan Stok & Snapshot Harga Transaksi Konsisten',
            'Verifikasi Bukti Pembayaran (Setujui / Tolak) Khusus Admin',
            'Pembaruan Status Pemrosesan & Input Kurir + Nomor Resi',
            'Laporan Penjualan Berdasarkan Periode & Status Pesanan',
            'Proteksi Akses Berbasis Role (RBAC) & CSRF Security',
        ];

        $actors = [
            ['role' => 'Customer', 'icon' => 'bi-person-heart', 'color' => '#2563eb', 'bg' => '#dbeafe', 'desc' => 'Mencari produk, melihat detail, mengelola keranjang belanja, melakukan checkout, mengunggah bukti bayar, dan melacak status pesanan.'],
            ['role' => 'Administrator', 'icon' => 'bi-shield-check', 'color' => '#7c3aed', 'bg' => '#ede9fe', 'desc' => 'Mengelola seluruh data toko meliputi kategori, produk, stok, pengguna, verifikasi pembayaran, pesanan, pengiriman, dan laporan penjualan.'],
            ['role' => 'Operator Toko', 'icon' => 'bi-box-seam', 'color' => '#d97706', 'bg' => '#fef3c7', 'desc' => 'Menyiapkan barang pesanan yang telah terverifikasi, memperbarui status pemrosesan, serta mengisi data kurir dan nomor resi.'],
        ];

        $techStack = [
            ['name' => 'CodeIgniter 4', 'role' => 'Framework MVC', 'icon' => 'bi-fire', 'color' => '#ea580c'],
            ['name' => 'PHP 8+', 'role' => 'Bahasa Pemrograman', 'icon' => 'bi-filetype-php', 'color' => '#4f46e5'],
            ['name' => 'MySQL', 'role' => 'Database Relasional (10 Tabel)', 'icon' => 'bi-database', 'color' => '#0284c7'],
            ['name' => 'Bootstrap 5', 'role' => 'UI Framework Responsif', 'icon' => 'bi-bootstrap-fill', 'color' => '#7c3aed'],
            ['name' => 'JavaScript', 'role' => 'Interaksi Antarmuka', 'icon' => 'bi-filetype-js', 'color' => '#ca8a04'],
        ];

        return view('frontend/about', [
            'title'            => 'Tentang Kami — ShopEase Online Store',
            'activePage'       => 'about',
            'customerFeatures' => $customerFeatures,
            'adminFeatures'    => $adminFeatures,
            'actors'           => $actors,
            'techStack'        => $techStack,
        ]);
    }

    public function contact(): string
    {
        $faqs = [
            ['q' => 'Bagaimana cara berbelanja di ShopEase?', 'a' => 'Pilih produk dari katalog, tambahkan ke keranjang, lakukan checkout, lalu unggah bukti pembayaran agar dapat diverifikasi oleh admin toko.'],
            ['q' => 'Mata uang apa yang digunakan di ShopEase?', 'a' => 'Sesuai spesifikasi versi 1.0, seluruh harga produk dan transaksi di ShopEase menggunakan mata uang Rupiah (IDR).'],
            ['q' => 'Bagaimana saya mengetahui status pesanan saya?', 'a' => 'Status pembayaran dan status pesanan dipisahkan secara jelas (pending_payment, waiting_verification, processing, shipped, hingga completed) pada halaman Riwayat Pesanan.'],
        ];

        return view('frontend/contact', [
            'title'      => 'Hubungi Kami — ShopEase Online Store',
            'activePage' => 'contact',
            'faqs'       => $faqs,
        ]);
    }

    public function submitContact()
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'email'   => 'required|valid_email|max_length[120]',
            'subject' => 'required|min_length[4]|max_length[150]',
            'message' => 'required|min_length[10]|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $senderName = esc((string) $this->request->getPost('name'));

        return redirect()->to('/contact')
            ->with('success', "Terima kasih, {$senderName}! Pesan Anda telah kami terima.");
    }
}
