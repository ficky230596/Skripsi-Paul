# Aplikasi Inventaris SPNF/SKB Tondano — Laravel 12

Project source aplikasi inventaris berdasarkan proposal penelitian implementasi algoritma Linear Search.

## Status paket
Ini adalah **source project Laravel lengkap untuk dipasang**. Folder `vendor` tidak disertakan karena berisi dependensi hasil Composer dan harus dipasang di komputer pengguna. Folder `node_modules` juga tidak disertakan karena dapat dibuat ulang dengan npm.

## Fitur
- Login/logout.
- Empat role: Admin, Petugas Inventaris, Pimpinan, Pegawai Biasa.
- Dashboard ringkasan.
- CRUD data inventaris.\n- Manajemen kategori dan lokasi barang.
- Pencarian Linear Search eksplisit.
- Pencatatan barang masuk/keluar dengan pembaruan stok.
- Pengajuan, persetujuan, penyerahan, penolakan, dan pengembalian barang.
- Laporan aset dan riwayat peminjaman.
- Manajemen pengguna oleh admin.
- Validasi server-side Laravel.
- Tailwind CSS, SweetAlert2, Font Awesome, sidebar responsif dengan hamburger.

## Kebutuhan
- PHP 8.2 atau lebih baru.
- Composer 2.
- MySQL/MariaDB (XAMPP dapat digunakan).
- Ekstensi PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo.
- Node.js/npm hanya diperlukan jika Anda ingin membangun asset Vite; halaman UI saat ini menggunakan Tailwind CDN, SweetAlert2 CDN, dan Font Awesome CDN.

## Instalasi Windows/XAMPP
1. Ekstrak ZIP ke folder kerja, misalnya `D:\Skripsi\Inventaris_SKB`.
2. Buka terminal di folder project.
3. Jalankan:
   ```bash
   composer install
   ```
4. Buat file `.env`:
   ```bash
   copy .env.example .env
   ```
5. Buat database `inventaris_skb` di phpMyAdmin.
6. Pastikan pengaturan database `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=inventaris_skb
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
8. Buka `http://127.0.0.1:8000`.

## Akun awal
| Peran | Email | Password |
|---|---|---|
| Admin | admin@skb.local | password |
| Petugas Inventaris | petugas@skb.local | password |
| Pimpinan | pimpinan@skb.local | password |
| Pegawai Biasa | pegawai@skb.local | password |

Segera ubah password setelah login pertama.

## Implementasi Linear Search
Service `app/Services/AssetLinearSearchService.php` melakukan iterasi satu per satu terhadap koleksi aset. Pencarian membandingkan kode barang, nama barang, kategori, lokasi, dan kondisi. Data tidak diwajibkan terurut.

## Catatan rancangan
Proposal menjelaskan masalah pencatatan aset, pelacakan pemakaian, peminjaman/pengembalian, lokasi, dan laporan, tetapi tidak menetapkan secara rinci seluruh field, kategori, SOP, atau matriks hak akses. Empat role dan alur transaksi di project ini adalah rancangan implementasi yang diberikan berdasarkan arahan pengguna, dan perlu divalidasi dengan prosedur nyata di SPNF/SKB Tondano.
