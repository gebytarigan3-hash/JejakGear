# JejakGear — Aplikasi Penjualan Perlengkapan Pendakian

Aplikasi web e-commerce sederhana untuk proyek UAS Pemrograman Berbasis Web.

## Teknologi
- PHP 8+
- MySQL / MariaDB
- HTML, CSS
- PDO untuk koneksi database

## Fitur yang tersedia
1. Registrasi, login, dan logout pengguna.
2. Daftar produk perlengkapan pendakian beserta kategori, harga, dan stok.
3. Pencarian dan filter kategori produk.
4. Keranjang belanja: tambah produk, ubah jumlah, dan hapus melalui jumlah 0.
5. Checkout dengan alamat dan pilihan metode pembayaran simulasi.
6. Riwayat transaksi beserta rincian item.
7. Pengurangan stok otomatis setelah pesanan berhasil dibuat.
8. Tampilan responsif untuk desktop dan ponsel.

## Cara menjalankan menggunakan XAMPP
1. Ekstrak folder `JejakGear` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database/jejakgear.sql`, lalu klik **Import**.
   File SQL membuat database `jejakgear` dan tabel-tabelnya sekaligus mengisi data contoh.
5. Pastikan pengaturan database pada `config.php` sesuai dengan MySQL lokal Anda (default XAMPP: user `root`, password kosong).
6. Buka `http://localhost/JejakGear/`.

## Akun demo
- Email: `admin@jejakgear.test`
- Password: `admin123`

Akun pelanggan dapat dibuat melalui menu **Daftar**. Akun admin demo dipakai untuk menguji login; halaman administrasi produk belum termasuk ruang lingkup versi ini.

## Struktur database
- `users`: data akun pengguna.
- `categories`: kategori perlengkapan.
- `products`: data produk, harga, dan stok.
- `orders`: transaksi/checkout.
- `order_items`: detail produk pada setiap transaksi.

## Catatan
- Checkout dan metode pembayaran merupakan simulasi akademik; tidak terhubung ke payment gateway atau layanan pengiriman sungguhan.
- Untuk presentasi, tunjukkan alur daftar/login → produk → keranjang → checkout → riwayat transaksi.
- Proyek ini belum memiliki panel CRUD admin. Data produk contoh dapat diubah melalui phpMyAdmin atau SQL.
