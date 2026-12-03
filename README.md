# DÉ JOUWÉ — Local Jacket & Denim E-Commerce

**DÉ JOUWÉ** adalah aplikasi web *e-commerce* berbasis Laravel yang dirancang untuk brand lokal spesialis *outerwear* jaket dan celana denim. Aplikasi ini memisahkan area publik bagi pelanggan (katalog, keranjang belanja, *guest checkout*, dan pelacakan pesanan otomatis) dengan portal privat administrator yang dilindungi autentikasi dan middleware untuk mengelola seluruh data operasional toko.

---

## Fitur Utama Aplikasi

### 1. Halaman Publik Toko (Customer Storefront)
- **Katalog & Filter Kategori:** Menampilkan koleksi produk jaket dan celana denim lengkap dengan detail ukuran, stok, dan deskripsi produk.
- **Multi-Currency (IDR & USD):** Fitur pemilihan wilayah dan konversi mata uang secara dinamis pada tampilan harga produk dan ringkasan belanja.
- **Session Shopping Cart & Guest Checkout:** Pembeli dapat menambahkan produk berdasarkan ukuran, mengatur jumlah item, dan menyelesaikan pemesanan tanpa wajib membuat akun pelanggan.
- **Live Order Tracking & Cetak Invoice:** Pelanggan dapat melacak status pesanan (`pending`, `paid`, `shipped`, `completed`, `cancelled`) serta informasi resi menggunakan kombinasi **Kode Pesanan** dan **Email** dengan pembaruan status otomatis tanpa *refresh* halaman manual.

### 2. Portal Privat Administrator (Protected Area)
- **Isolated Admin Authentication:** Halaman login khusus administrator (`/admin/login`) yang terpisah dari antarmuka toko publik, dilengkapi proteksi sesi dan `middleware('auth')` pada seluruh rute `/admin/*`.
- **Dashboard Ringkasan:** Menampilkan statistik total produk, kategori, pelanggan, pesanan masuk, dan total pendapatan.
- **CRUD Lengkap 4 Tabel Utama:**
  1. **Categories (`categories`):** Tambah, lihat, ubah, dan hapus kategori produk.
  2. **Products (`products`):** Kelola katalog produk, harga, stok, gambar, dan relasi kategori.
  3. **Customers (`customers`):** Kelola data pelanggan yang tercatat dari transaksi.
  4. **Orders (`orders`):** Pantau detail item pesanan serta perbarui status pembayaran/pengiriman dan catatan resi.

---

## Struktur Database & Relasi

Aplikasi menggunakan basis data relasional **MySQL** dengan struktur tabel utama sebagai berikut:
- `users`: Menyimpan kredensial akun administrator untuk akses dashboard.
- `categories` *(1)* $\rightarrow$ *(N)* `products`: Satu kategori memiliki banyak produk.
- `customers` *(1)* $\rightarrow$ *(N)* `orders`: Satu pelanggan dapat memiliki banyak riwayat pesanan.
- `orders` *(1)* $\rightarrow$ *(N)* `order_items` *(N)* $\leftarrow$ *(1)* `products`: Tabel detail transaksi yang menghubungkan pesanan dengan produk, ukuran, kuantitas, dan harga satuan saat transaksi.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel Framework
- **Frontend:** Blade Template Engine, Bootstrap 5.3, Custom CSS, JavaScript (Fetch API)
- **Database:** MySQL

---

## Cara Instalasi & Menjalankan Aplikasi

1. **Clone repositori ini**
   ```bash
   git clone [https://github.com/uwengjr/de-jouwe-ecommerce.git](https://github.com/uwengjr/de-jouwe-ecommerce.git)
   cd de-jouwe-ecommerce
   ```

2. **Install dependensi PHP menggunakan Composer**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env` dan buat *application key***
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di file `.env`**
   Buat database baru di MySQL (misalnya `dejouwe_db`), lalu sesuaikan bagian berikut di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=dejouwe_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi tabel dan seeder data awal**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat *storage link* (jika menggunakan unggahan gambar produk)**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server lokal Laravel**
   ```bash
   php artisan serve
   ```
- **Akses Halaman Toko Publik:** `http://127.0.0.1:8000`
- **Akses Halaman Login Admin:** `http://127.0.0.1:8000/admin/login`

### Akun Login Administrator (Default Seeder)
- **Email:** `admin@dejouwe.id`
- **Password:** `password123`

---

## Identitas Anggota Kelompok & Pembagian Tugas

- **Kelas:** IF-1

| Nama Lengkap | NIM | Pembagian Tugas |
| :--- | :--- | :--- |
| **Rafli Zeirofi Pohan** | `10124025` | Desain UI/UX storefront, halaman Home & Katalog, fitur Multi-Currency, Session Cart, Guest Checkout, Order Tracking otomatis, pengujian alur pembeli, dan laporan. |
| **Daffa Rizky Ramadhan** | `10124475` | Perancangan database & migrasi, relasi model & seeder, autentikasi admin (`/admin/login`) & `middleware('auth')`, CRUD 4 tabel utama (Categories, Products, Customers, Orders), dan repositori GitHub. |