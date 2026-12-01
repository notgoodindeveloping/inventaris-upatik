# Sistem Informasi Inventaris UPA TIK

Aplikasi web berbasis **Laravel** untuk mengelola data aset dan inventaris perangkat di lingkungan **UPA TIK**, dilengkapi dengan fitur pembuatan label **QR Code** otomatis, pencatatan riwayat perawatan perangkat, serta pemindaian QR Code berbasis kamera untuk pengecekan status barang secara cepat.

---

## Fitur Utama

### 1. Manajemen Hak Akses (`Superadmin` & `Admin`)
* **Superadmin**: Memiliki akses penuh untuk mengelola akun pengguna dengan role `admin` (tambah, edit, reset password, dan hapus akun) serta seluruh modul inventaris.
* **Admin**: Mengelola data inventaris barang, data master (kategori & supplier), pencatatan riwayat perawatan, pembuatan serta pencetakan label QR Code.

### 2. Inventaris Barang & Otomatisasi QR Code
* CRUD data perangkat lengkap dengan unggah foto barang, nomor seri, kondisi fisik (`Baik`, `Rusak Ringan`, `Rusak Berat`), dan status ketersediaan (`Tersedia`, `Dipinjam`, `Diperbaiki`, `Dihapuskan`).
* **Generate QR Code Otomatis**: Setiap barang yang ditambahkan otomatis menghasilkan QR Code dalam format SVG yang mengarah ke halaman detail barang tersebut.
* **Cetak Label Stiker QR**: Halaman cetak khusus siap print untuk ditempelkan pada fisik perangkat.

### 3. Pemindaian QR Code & Pengecekan Publik
* **Web QR Scanner (`/scan-qr`)**: Memindai label QR menggunakan kamera perangkat (PC/laptop/smartphone) maupun pencarian manual berdasarkan `kode_inventaris`.
* **Halaman Detail Publik (`/cek-barang/{kode}`)**: Dapat diakses tanpa login untuk melihat spesifikasi, foto, kondisi, status ketersediaan, dan riwayat pemeliharaan perangkat. Jika dibuka dalam keadaan login sebagai Admin/Superadmin, tombol pintasan pengelolaan barang akan otomatis ditampilkan.

### 4. Riwayat Perawatan & Data Master
* Pencatatan log servis/perbaikan perangkat beserta biaya dan petugas penanggung jawab.
* **Sinkronisasi Status Otomatis**: Status pengerjaan `Proses` otomatis mengubah status barang menjadi `Diperbaiki`, dan status `Selesai` mengembalikannya menjadi `Tersedia`.
* Pengelolaan data master **Kategori Barang** dan **Supplier**.

---

## Teknologi yang Digunakan

* **Backend**: PHP 8.x, Laravel Framework
* **Database**: MySQL (`db_inventaris_upatik`)
* **Frontend**: AdminLTE v4, Bootstrap 5, Bootstrap Icons
* **QR Code Generator**: `simplesoftwareio/simple-qrcode`
* **QR Code Scanner**: `html5-qrcode`
* **Local Server**: Laragon

---

## Struktur Database

Database `db_inventaris_upatik` terdiri dari 5 tabel utama:
1. `users` — Menyimpan data akun `superadmin` dan `admin`.
2. `kategori` — Menyimpan pengelompokan jenis perangkat inventaris.
3. `supplier` — Menyimpan data vendor atau penyedia barang.
4. `barang` — Menyimpan data utama aset, kode inventaris, payload QR Code, foto, kondisi, dan status.
5. `riwayat_perawatan` — Menyimpan histori pemeliharaan dan perbaikan tiap perangkat.

---

## Panduan Instalasi Lokal (Laragon)

1. **Clone Repositori**
   ```bash
   git clone [https://github.com/username-anda/inventaris-upatik.git](https://github.com/username-anda/inventaris-upatik.git)
   cd inventaris-upatik
   ```

2. **Instal Dependensi Composer**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**
   Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan database dan driver sesi pada file `.env`:
   ```env
   APP_NAME="Inventaris UPA TIK"
   APP_URL=[http://inventaris-upatik.test](http://inventaris-upatik.test)

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_inventaris_upatik
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   FILESYSTEM_DISK=public
   ```

4. **Jalankan Migrasi Database & Seeder**
   Pastikan layanan **MySQL** di Laragon berjalan dan database `db_inventaris_upatik` sudah dibuat, lalu jalankan:
   ```bash
   php artisan migrate --seed
   php artisan storage:link

5. **Aktifkan Storage Link & Isi Data Awal (Seeder)**
   ```bash
   php artisan storage:link
   php artisan db:seed
   ```

6. **Jalankan Aplikasi**
   * Muat ulang (*Reload*) Apache di Laragon dan akses melalui **`http://inventaris-upatik.test`**, atau jalankan server lokal Artisan:
     ```bash
     php artisan serve
     ```

---

## Akun Bawaan (Hasil Seeder)

| Role | Username | Email | Password |
| :--- | :--- | :--- | :--- |
| **Superadmin** | `superadmin` | `superadmin@upatik.test` | `password123` |
| **Admin** | `admin` | `admin@upatik.test` | `password123` |

---

## Catatan Pengujian Kamera Scanner

Browser modern mewajibkan koneksi aman (**HTTPS**) atau `localhost` (`127.0.0.1`) untuk memberikan izin akses kamera pada halaman `/scan-qr`. Jika menguji pemindaian lewat domain lokal `.test` atau perangkat smartphone dalam satu jaringan, aktifkan fitur **SSL** di Laragon atau gunakan layanan *tunneling* HTTPS seperti Ngrok / Laragon Quick-Share.
