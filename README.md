# ShopEase — Aplikasi Toko Online Berbasis CodeIgniter 4

Repositori tugas mata kuliah **Pemrograman Berbasis Kerangka Kerja (PBKK) / Web Framework** yang mengimplementasikan studi kasus aplikasi toko online **ShopEase — Online Store** secara bertahap menggunakan **CodeIgniter 4**, **PHP 8+**, **MySQL**, dan **Bootstrap 5**.

---

## Struktur Repositori

| Folder | Pertemuan | Deskripsi Singkat |
|---|---|---|
| `Deskripsi Program/` | Referensi | Dokumen spesifikasi produk (`PRD_ShopEase_CodeIgniter4.docx.pdf`) dan infografis panduan praktikum. |
| `Pert10-LandingPage/` | Pertemuan 10 | Penerapan **MVC (Routing, Controller, View)** — Landing Page ShopEase (Home, About, Contact) dengan Bootstrap 5 responsif + laporan Gutenberg HTML & dokumentasi. |
| `Pert11-Authentication/` | Pertemuan 11 | Implementasi **Authentication & RBAC** — Registrasi, Login (`Bcrypt` + regenerasi session), Logout, CSRF global, `AuthFilter`, `RoleFilter`, `GuestFilter`, serta panel untuk 3 role (`admin`, `operator`, `customer`). |
| `Pert12-ShopEase-Full/` | Pertemuan 12 | **Sistem E-Commerce Lengkap sesuai PRD** — Database 10 tabel (`db_shopease`), CRUD Kategori & Produk (+ upload gambar), Katalog dengan pencarian/filter/sorting/pagination, Keranjang DB, Checkout transaksional (snapshot harga & pengurangan stok atomik), Upload & Verifikasi Bukti Pembayaran, Manajemen Pengiriman & Resi, serta Laporan Penjualan. |

---

## Fitur Utama (Versi Lengkap — `Pert12-ShopEase-Full`)

### Customer (Frontend)
- Registrasi, Login, Logout & manajemen session aman (`password_hash` Bcrypt + CSRF)
- Homepage dinamis & Katalog produk aktif dengan pencarian, filter kategori, sorting, dan pagination
- Detail produk lengkap (foto, kategori, deskripsi, harga IDR, stok)
- Keranjang belanja tersimpan di database (`carts` & `cart_items`) dengan validasi stok di server
- Checkout dengan pilih/tambah alamat pengiriman, perhitungan total di backend, snapshot nama & harga di `order_items`, dan pengurangan stok dalam **Database Transaction**
- Riwayat & detail pesanan dengan pemisahan status pembayaran & status pesanan, upload bukti pembayaran manual (JPG/PNG/PDF maks 2MB), dan konfirmasi pesanan selesai

### Admin & Operator (Backend + RBAC)
- **Dashboard Statistik**: total produk aktif, pelanggan, pesanan, pesanan menunggu verifikasi, dan akumulasi penjualan terverifikasi
- **CRUD Kategori** *(Admin)*: tambah, edit, dan hapus kategori dengan proteksi relasi produk
- **CRUD Produk** *(Admin)*: pencarian, filter kategori/status, pagination, upload gambar tervalidasi, dan proteksi produk bertransaksi
- **Manajemen Pesanan, Verifikasi & Pengiriman**:
  - Verifikasi bukti pembayaran (Terima / Tolak) *(khusus Admin)*
  - Input kurir, nomor resi, dan pembaruan status pengiriman/pesanan *(Admin & Operator)*
- **Laporan Penjualan** *(Admin)*: filter berdasarkan rentang tanggal dan status pesanan + fitur cetak
- **Manajemen Pengguna** *(Admin)*: melihat seluruh akun & mengaktifkan/menonaktifkan pengguna

---

## Teknologi yang Digunakan
- **Framework:** CodeIgniter 4 (v4.7.7)
- **Bahasa Pemrograman:** PHP 8.3+ (`intl`, `mbstring`, `mysqli`)
- **Database:** MySQL (`db_shopease` — 10 tabel relasional dengan Foreign Key & `DECIMAL(12,2)`)
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, JavaScript

---

## Cara Menjalankan Proyek

1. **Clone repositori** dan masuk ke folder pertemuan yang ingin dijalankan (misalnya versi lengkap `Pert12-ShopEase-Full`):
   ```bash
   git clone https://github.com/rafly-alpha/ShopEase.git
   cd ShopEase/Pert12-ShopEase-Full
   ```

2. **Install dependensi Composer:**
   ```bash
   composer install
   ```

3. **Konfigurasi environment (`.env`):**
   Salin file `env` menjadi `.env`, lalu sesuaikan konfigurasi berikut:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   app.indexPage = ''

   database.default.hostname = 127.0.0.1
   database.default.database = db_shopease
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Buat database MySQL `db_shopease`**, lalu jalankan **Migration & Seeder** *(untuk Pertemuan 11 & 12)*:
   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
   *(Untuk `Pert11-Authentication`, gunakan `php spark db:seed UserSeeder`).*

5. **Jalankan server pengembangan lokal:**
   ```bash
   php spark serve
   ```
   Buka di browser: `http://localhost:8080/`

---

## Akun Demo (Hasil Seeder)

| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@shopease.id` | `Admin123!` |
| **Operator Toko** | `operator@shopease.id` | `Operator123!` |
| **Customer** | `customer@shopease.id` | `Customer123!` |
