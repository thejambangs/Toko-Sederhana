# Sistem Pengelolaan Toko Sederhana

Aplikasi web berbasis **Laravel 12** yang dirancang untuk membantu pengelolaan operasional toko sederhana secara terkomputerisasi, mulai dari pendataan kategori dan stok produk hingga pencatatan data pelanggan dan transaksi pesanan.

---

## Fitur Utama

* **Autentikasi Pengguna:** Fitur Login, Register, dan Logout untuk membatasi akses halaman pengelolaan toko hanya bagi pengguna yang telah terautentikasi.
* **Manajemen Kategori (`categories`):** Tambah, lihat, ubah, dan hapus (CRUD) data kategori produk.
* **Manajemen Produk (`products`):** Pengelolaan katalog barang beserta harga, jumlah stok, dan relasi ke kategori produk.
* **Manajemen Pelanggan (`customers`):** Pencatatan data pelanggan meliputi nama, email unik, nomor HP, dan alamat.
* **Manajemen Pesanan (`orders`):** Pencatatan transaksi pesanan yang terhubung dengan data pelanggan dan produk, dilengkapi validasi input serta perlindungan CSRF pada setiap form.

---

## Teknologi yang Digunakan

* **Backend:** PHP 8.2+, Laravel 12 (Eloquent ORM, Blade Template)
* **Frontend:** HTML5, CSS3, Bootstrap 5
* **Database:** MySQL
* **Version Control:** Git & GitHub

---

## Cara Menjalankan Aplikasi

1. **Clone repositori ini:**
   ```bash
   git clone [https://github.com/thejambangs/Toko-Sederhana.git](https://github.com/thejambangs/Toko-Sederhana.git)
   cd Toko-Sederhana
   ```

2. **Instal dependensi PHP menggunakan Composer:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env` dan buat *application key*:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database:**
   Buat database baru di MySQL/phpMyAdmin (misalnya `db_toko_sederhana`), lalu sesuaikan pengaturan koneksi di dalam file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_toko_sederhana
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan *migration* (dan *seeder* jika tersedia):**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Anggota Kelompok

| Peran | Nama | NIM | Kelas | Pembagian Tugas |
| :--- | :--- | :--- | :--- | :--- |
| **Anggota 1** | [Nama Anggota 1] | [NIM Anggota 1] | [Kelas] | Autentikasi (Login/Register/Logout), CRUD Kategori & Produk, penyusunan draf teknis laporan |
| **Anggota 2** | [Nama Anggota 2] | [NIM Anggota 2] | [Kelas] | Setup proyek & repositori GitHub, *master layout* Bootstrap & Dashboard, CRUD Pelanggan & Pesanan, finalisasi laporan |