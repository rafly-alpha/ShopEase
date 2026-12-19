<!-- ============================================================
     PANDUAN SINGKAT POSTING KE WORDPRESS:
     1. Buat Post baru di WordPress (Posts -> Add New).
     2. Salin judul di bawah ke kolom Title WordPress.
     3. Salin isi artikel (mulai dari bagian "## 1. Pendahuluan")
        lalu tempel (Ctrl+V) langsung ke Block Editor (Gutenberg) —
        heading, daftar, tabel, dan blok kode akan otomatis terformat.
     4. Ganti bagian [Sisipkan Screenshot ...] dengan hasil tangkapan
        layar aplikasi ShopEase dari browser Anda.
     ============================================================ -->

# Implementasi Arsitektur MVC pada CodeIgniter 4: Membangun Landing Page Aplikasi Toko Online ShopEase (Pertemuan 10)

**Saran Kategori WordPress:** `Web Framework`, `CodeIgniter 4`, `Praktikum PBKK`  
**Saran Tag WordPress:** `CodeIgniter 4`, `MVC`, `Routing`, `Controller`, `View`, `Bootstrap 5`, `ShopEase`, `PHP`

---

## 1. Pendahuluan

Dalam pengembangan aplikasi web modern, memisahkan logika bisnis, pengelolaan data, dan tampilan antarmuka merupakan praktik terbaik agar kode lebih terstruktur, mudah dipelihara (*maintainable*), dan mudah dikembangkan secara tim. Salah satu pola arsitektur yang paling populer untuk mencapai tujuan tersebut adalah **MVC (Model–View–Controller)**.

Pada praktikum **Pertemuan 10** mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) / Web Framework**, saya membangun halaman awal (*Landing Page*) untuk studi kasus aplikasi toko online **ShopEase — Online Store** menggunakan framework **CodeIgniter 4 (v4.7.7)** dan **Bootstrap 5**. Aplikasi ShopEase dirancang untuk mendigitalisasi proses penjualan toko online, mulai dari katalog produk terpusat, pencarian, keranjang belanja, hingga pengelolaan pesanan.

### Tujuan Praktikum
1. Memahami konsep dan alur kerja arsitektur **MVC** pada framework CodeIgniter 4.
2. Mengonfigurasi **Routing** URL untuk memetakan alamat web ke controller yang tepat.
3. Membangun **Controller** untuk mengelola logika halaman, penyediaan data, serta validasi formulir.
4. Membangun **View** dan **View Layout** menggunakan Bootstrap 5 agar antarmuka rapi dan responsif.
5. Menghasilkan minimal tiga halaman fungsional: **Home (Landing Page)**, **About**, dan **Contact**.

---

## 2. Landasan Teori: Arsitektur MVC pada CodeIgniter 4

**MVC (Model–View–Controller)** adalah pola desain perangkat lunak yang membagi aplikasi menjadi tiga komponen utama dengan tanggung jawab berbeda:

1. **Model**  
   Bertanggung jawab atas pengelolaan data dan aturan bisnis yang berhubungan langsung dengan database (seperti query, relasi tabel, dan transaksi). Pada tahap lengkap ShopEase nantinya, lapisan Model akan mengelola tabel `users`, `categories`, `products`, `orders`, dan `payments` pada database `db_shopease`.
2. **View**  
   Bertanggung jawab menyajikan data kepada pengguna dalam bentuk antarmuka HTML, CSS, dan JavaScript. View tidak boleh berisi logika bisnis yang kompleks; tugas utamanya hanya merender data yang dikirimkan oleh Controller.
3. **Controller**  
   Berperan sebagai penghubung (*koordinator*) antara permintaan pengguna (*request*), Model, dan View. Controller menerima input dari URL/formulir, memproses logika atau mengambil data, lalu meneruskan data tersebut ke View untuk ditampilkan.

Selain ketiga komponen tersebut, CodeIgniter 4 memiliki komponen **Routing** (`app/Config/Routes.php`) yang bertindak sebagai pintu masuk pertama untuk mencocokkan URL yang diakses pengguna dengan metode Controller tertentu.

### Alur Request – Response di CodeIgniter 4

```text
User (Browser)
   │  1. Mengakses URL (misal: http://localhost:8080/about)
   ▼
Routing (app/Config/Routes.php)
   │  2. Mencocokkan URI '/about' -> HomeController::about
   ▼
Controller (app/Controllers/HomeController.php)
   │  3. Menyiapkan data halaman (judul, daftar fitur, aktor, teknologi)
   │     [Pada tahap lanjut, data diambil melalui Model dari MySQL]
   ▼
View (app/Views/frontend/about.php + layouts/main.php)
   │  4. Merender template HTML + Bootstrap 5 dengan data dari Controller
   ▼
User (Browser)
      5. Menerima response berupa halaman web yang responsif
```

> **Catatan Kaitan dengan MVC:** Pada Pertemuan 10 ini, fokus utama adalah membangun fondasi **Routing → Controller → View** tanpa ketergantungan database terlebih dahulu. Data katalog produk unggulan, kategori, dan langkah transaksi disiapkan secara terstruktur di dalam `HomeController`, sehingga ketika lapisan **Model** dan database MySQL ditambahkan pada pertemuan berikutnya, struktur View dan Routing tetap dapat digunakan tanpa perombakan besar.

---

## 3. Struktur Folder Proyek

Proyek dibuat menggunakan Composer (`composer create-project codeigniter4/appstarter Pert10-LandingPage`) dengan struktur folder MVC yang relevan sebagai berikut:

```text
Pert10-LandingPage/
├── app/
│   ├── Config/
│   │   ├── App.php                 # Pengaturan baseURL dan clean URL (indexPage = '')
│   │   └── Routes.php              # Definisi routing URL aplikasi
│   ├── Controllers/
│   │   └── HomeController.php      # Controller utama (index, about, contact, submitContact)
│   └── Views/
│       ├── layouts/
│       │   └── main.php            # Template layout utama (Navbar, Offcanvas Cart, Footer)
│       └── frontend/
│           ├── home.php            # View Landing Page (Hero, Kategori, Produk, Alur Belanja)
│           ├── about.php           # View halaman About (Deskripsi, Fitur, Aktor, Teknologi)
│           └── contact.php         # View halaman Contact (Info Toko, FAQ, Form Kontak)
├── public/
│   └── assets/
│       ├── css/shopease.css        # Styling kustom identitas brand ShopEase
│       └── js/shopease.js          # Interaksi filter kategori, pencarian, modal, demo cart
└── .env                            # Konfigurasi environment development
```

---

## 4. Implementasi Praktikum

### 4.1 Konfigurasi Routing (`app/Config/Routes.php`)
Routing memetakan setiap endpoint URL ke method yang sesuai pada `HomeController`. Selain tiga route `GET` untuk halaman utama, ditambahkan pula route `POST /contact` untuk menangani pengiriman formulir kontak secara aman.

```php
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');
$routes->post('contact', 'HomeController::submitContact');
```

### 4.2 Implementasi Controller (`app/Controllers/HomeController.php`)
`HomeController` mewarisi `BaseController` dan memiliki empat method utama:
- `index()`: Menyiapkan data 5 kategori pilihan (Elektronik, Fashion, Aksesoris, Rumah Tangga, Kecantikan), 8 produk unggulan dengan harga Rupiah (IDR) dan stok, serta 6 langkah alur transaksi, lalu memanggil view `frontend/home`.
- `about()`: Menyiapkan data ringkasan produk, daftar fitur Customer & Admin, pembagian aktor (Customer, Administrator, Operator Toko), serta teknologi yang digunakan, lalu memanggil view `frontend/about`.
- `contact()`: Menyiapkan data FAQ singkat dan memanggil view `frontend/contact`.
- `submitContact()`: Menerapkan **validasi server-side** CodeIgniter 4 untuk field nama, email, subjek, dan pesan, serta mengembalikan *flashdata* hasil pengiriman.

```php
<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'      => 'ShopEase — Belanja Online Mudah & Aman',
            'activePage' => 'home',
            'categories' => $categories, // 5 kategori utama ShopEase
            'products'   => $products,   // 8 produk unggulan berformat IDR
            'steps'      => $steps,      // 6 langkah alur transaksi
        ];

        return view('frontend/home', $data);
    }

    public function about(): string
    {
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
        return view('frontend/contact', [
            'title'      => 'Hubungi Kami — ShopEase Online Store',
            'activePage' => 'contact',
            'faqs'       => $faqs,
        ]);
    }
}
```

### 4.3 Penerapan View Layout (`app/Views/layouts/main.php`)
Untuk menghindari duplikasi kode HTML (seperti `<head>`, Navbar, Offcanvas Keranjang, dan Footer) di setiap halaman, CodeIgniter 4 menyediakan fitur **View Layouts**. File `app/Views/layouts/main.php` bertindak sebagai kerangka utama, sedangkan setiap halaman hanya mengisi bagian konten menggunakan `$this->extend('layouts/main')` dan `$this->section('content')`.

```php
<!-- Cuplikan app/Views/layouts/main.php -->
<main class="flex-grow-1">
    <?= $this->renderSection('content') ?>
</main>
```

Keuntungan pendekatan ini sangat sejalan dengan prinsip *Maintainability* (NFR-007) pada PRD ShopEase: perubahan pada navigasi atau footer cukup dilakukan di satu file saja.

### 4.4 Implementasi Halaman Frontend
1. **Halaman Home (`app/Views/frontend/home.php`)**  
   Menampilkan *Hero Banner* bertema biru modern khas ShopEase lengkap dengan kolom pencarian, strip keunggulan, bagian **Kategori Pilihan** yang dapat diklik untuk memfilter produk, katalog **Produk Unggulan** dengan tombol detail (modal) dan pratinjau keranjang, serta bagian **6 Langkah Mudah Berbelanja**.
2. **Halaman About (`app/Views/frontend/about.php`)**  
   Menjelaskan latar belakang dan tujuan aplikasi ShopEase, perbandingan fitur **Customer (Frontend)** vs **Admin & Operator (Backend)**, peran masing-masing aktor (*Role-Based Access Control*), serta teknologi yang digunakan (CodeIgniter 4, PHP 8+, MySQL, Bootstrap 5, JavaScript).
3. **Halaman Contact (`app/Views/frontend/contact.php`)**  
   Menyajikan informasi kontak toko, jam operasional, FAQ berbasis *Accordion* Bootstrap 5, dan formulir kontak yang dilengkapi `<?= csrf_field() ?>` untuk mencegah serangan CSRF serta menampilkan pesan error validasi per kolom.

---

## 5. Pengujian dan Hasil

Server lokal dijalankan menggunakan perintah `php spark serve` pada `http://localhost:8080/`, dan daftar route diverifikasi melalui `php spark routes`.

### 5.1 Tabel Hasil Verifikasi Route & Halaman

| No | Endpoint URL | Method | Controller & Method | Status HTTP | Hasil Pengujian |
|----|--------------|--------|---------------------|-------------|-----------------|
| 1 | `/` | `GET` | `HomeController::index` | `200 OK` | Halaman Landing Page ShopEase tampil responsif, filter kategori & modal produk berjalan baik. |
| 2 | `/about` | `GET` | `HomeController::about` | `200 OK` | Deskripsi toko, fitur utama, aktor, dan teknologi tampil rapi. |
| 3 | `/contact` | `GET` | `HomeController::contact` | `200 OK` | Info kontak, FAQ, dan formulir tampil lengkap. |
| 4 | `/contact` | `POST` | `HomeController::submitContact` | `302 -> 200` | Validasi input bekerja; pesan sukses tampil melalui flashdata. |

### 5.2 Dokumentasi Tampilan (Screenshot)

> *[Sisipkan Screenshot 1: Halaman Home / Landing Page ShopEase (`http://localhost:8080/`) di sini]*

> *[Sisipkan Screenshot 2: Halaman About ShopEase (`http://localhost:8080/about`) di sini]*

> *[Sisipkan Screenshot 3: Halaman Contact ShopEase (`http://localhost:8080/contact`) di sini]*

> *[Sisipkan Screenshot 4: Output terminal `php spark routes` di sini]*

---

## 6. Kesimpulan

Melalui praktikum Pertemuan 10 ini, halaman awal (*Landing Page*) aplikasi **ShopEase — Online Store** berhasil dibangun menggunakan **CodeIgniter 4** dan **Bootstrap 5** dengan menerapkan konsep arsitektur **MVC**:

1. **Routing** di `app/Config/Routes.php` memisahkan struktur URL bersih (`/`, `/about`, `/contact`) dari struktur file fisik.
2. **Controller** (`HomeController.php`) mengelola seluruh data halaman dan validasi formulir secara terpusat.
3. **View** (`layouts/main.php` dan `frontend/*.php`) memisahkan tampilan antarmuka secara modular sehingga konsisten, rapi, dan responsif di berbagai ukuran layar.
4. Pemisahan tanggung jawab ini membuat proyek siap dikembangkan ke tahap selanjutnya, yakni integrasi **Model** dan database MySQL (`db_shopease`) untuk fitur katalog dinamis, autentikasi, keranjang, dan transaksi.

---

## 7. Referensi
- CodeIgniter 4 Official User Guide — *Routing, Controllers, Views & View Layouts*: https://codeigniter.com/user_guide/
- Bootstrap 5.3 Documentation: https://getbootstrap.com/docs/5.3/
- Product Requirement Document (PRD) ShopEase — Aplikasi Toko Online Berbasis CodeIgniter 4 (Versi 1.0).
